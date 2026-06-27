<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\SitemapGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index() {
        return view('admin.services.index', ['services' => Service::orderBy('display_order')->paginate(15)]);
    }
    public function create() { return view('admin.services.form'); }
    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'description' => 'required|string',
            'image' => 'nullable|image|max:4096',
            'card_bg_color' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['card_bg_color'] = $request->input('card_bg_color', '#8f1d57');
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services', 'public');
            $data['icon_path'] = $path;
            $data['cover_image_path'] = $path;
        }
        Service::create($data);
        SitemapGenerator::generate();
        return redirect()->route('admin.services.index')->with('success', 'Service created.');
    }
    public function edit(Service $service) { return view('admin.services.form', compact('service')); }
    public function update(Request $request, Service $service) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'description' => 'required|string',
            'image' => 'nullable|image|max:4096',
            'card_bg_color' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        $data['card_bg_color'] = $request->input('card_bg_color', '#8f1d57');
        if ($request->hasFile('image')) {
            if ($service->icon_path) Storage::disk('public')->delete($service->icon_path);
            if ($service->cover_image_path && $service->cover_image_path !== $service->icon_path) {
                Storage::disk('public')->delete($service->cover_image_path);
            }
            $path = $request->file('image')->store('services', 'public');
            $data['icon_path'] = $path;
            $data['cover_image_path'] = $path;
        }

        $service->update($data);
        SitemapGenerator::generate();
        return redirect()->route('admin.services.index')->with('success', 'Service updated.');
    }
    public function destroy(Service $service) {
        if ($service->icon_path) Storage::disk('public')->delete($service->icon_path);
        if ($service->cover_image_path) Storage::disk('public')->delete($service->cover_image_path);
        $service->delete();
        SitemapGenerator::generate();
        return back()->with('success', 'Service deleted.');
    }
}
