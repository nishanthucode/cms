<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Support\SitemapGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index() {
        return view('admin.projects.index', ['projects' => Project::with('category')->latest()->paginate(15)]);
    }
    public function create() {
        return view('admin.projects.form', ['categories' => ProjectCategory::all()]);
    }
    public function store(Request $request) {
        $data = $request->validate([
            'title'           => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:project_categories,id',
            'location'        => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'is_active'       => 'nullable|boolean',
            'images.*'        => 'nullable|image|max:3072',
        ]);
        $data['slug']      = Str::slug($data['title'] ?? 'untitled-' . time());
        $data['is_active'] = $request->boolean('is_active');
        $project = Project::create($data);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $project->images()->create(['image_path' => $img->store('projects', 'public'), 'display_order' => $i]);
            }
        }
        SitemapGenerator::generate();
        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }
    public function edit(Project $project) {
        return view('admin.projects.form', ['project' => $project, 'categories' => ProjectCategory::all()]);
    }
    public function update(Request $request, Project $project) {
        $data = $request->validate([
            'title'           => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:project_categories,id',
            'location'        => 'nullable|string|max:255',
            'completion_date' => 'nullable|date',
            'is_active'       => 'nullable|boolean',
            'images.*'        => 'nullable|image|max:3072',
        ]);
        $data['slug']      = Str::slug($data['title'] ?? $project->slug);
        $data['is_active'] = $request->boolean('is_active');
        $project->update($data);

        if ($request->hasFile('images')) {
            $startingOrder = $project->images()->max('display_order') ?? 0;
            if ($startingOrder > 0) $startingOrder++;

            foreach ($request->file('images') as $i => $img) {
                $project->images()->create([
                    'image_path' => $img->store('projects', 'public'),
                    'display_order' => $startingOrder + $i,
                ]);
            }
        }

        SitemapGenerator::generate();

        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project) {
        $this->removeProjectImages($project);
        $project->delete();
        SitemapGenerator::generate();
        return back()->with('success', 'Project deleted.');
    }

    public function destroyImage(ProjectImage $image) {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return back()->with('success', 'Image removed.');
    }

    private function removeProjectImages(Project $project): void
    {
        foreach ($project->images as $oldImage) {
            if ($oldImage->image_path) {
                Storage::disk('public')->delete($oldImage->image_path);
            }

            $oldImage->delete();
        }
    }

    /**
     * Store a new project category
     */
    public function storeCategory(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:project_categories,name',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $category = ProjectCategory::create($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'category' => $category]);
        }
        return back()->with('success', 'Category created successfully.');
    }

    /**
     * Update a project category
     */
    public function updateCategory(Request $request, ProjectCategory $category) {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:project_categories,name,' . $category->id,
        ]);

        $data['slug'] = Str::slug($data['name']);
        $category->update($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'category' => $category]);
        }
        return back()->with('success', 'Category updated successfully.');
    }

    /**
     * Delete a project category
     */
    public function destroyCategory(Request $request, ProjectCategory $category) {
        if ($category->projects()->count() > 0) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Cannot delete category with associated projects.'], 422);
            }
            return back()->with('error', 'Cannot delete category with associated projects.');
        }

        $category->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Category deleted successfully.');
    }

    /**
     * Get all categories for AJAX refresh
     */
    public function getCategories() {
        $categories = ProjectCategory::all(['id', 'name'])->toArray();
        return response()->json(['categories' => $categories]);
    }
}
