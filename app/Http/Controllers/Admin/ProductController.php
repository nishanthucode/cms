<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Support\SitemapGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index() {
        return view('admin.products.index', ['products' => Product::with('category')->paginate(15)]);
    }
    public function create() {
        return view('admin.products.form', ['categories' => ProductCategory::all()]);
    }
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:product_categories,id',
            'specifications' => 'nullable|string',
            'brochure' => 'nullable|mimes:pdf|max:5120',
            'images.*' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['description'] = $data['description'] ?? '';
        if (!empty($data['specifications'])) $data['specifications'] = json_decode($data['specifications'], true);
        if ($request->hasFile('brochure')) $data['brochure_path'] = $request->file('brochure')->store('brochures', 'public');
        $product = Product::create($data);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $product->images()->create(['image_path' => $img->store('products', 'public'), 'display_order' => $i]);
            }
        }
        SitemapGenerator::generate();
        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }
    public function edit(Product $product) {
        return view('admin.products.form', ['product' => $product, 'categories' => ProductCategory::all()]);
    }
    public function update(Request $request, Product $product) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:product_categories,id',
            'specifications' => 'nullable|string',
            'brochure' => 'nullable|mimes:pdf|max:5120',
            'images.*' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['description'] = $data['description'] ?? '';
        if (!empty($data['specifications'])) $data['specifications'] = json_decode($data['specifications'], true);

        if ($request->hasFile('brochure')) {
            if ($product->brochure_path) Storage::disk('public')->delete($product->brochure_path);
            $data['brochure_path'] = $request->file('brochure')->store('brochures', 'public');
        }
        if ($request->hasFile('images')) {
            foreach ($product->images as $old) {
                Storage::disk('public')->delete($old->image_path);
                $old->delete();
            }
            foreach ($request->file('images') as $i => $img) {
                $product->images()->create(['image_path' => $img->store('products', 'public'), 'display_order' => $i]);
            }
        }
        $product->update($data);
        SitemapGenerator::generate();
        return redirect()->route('admin.products.index', ['page' => $request->redirect_page])->with('success', 'Product updated.');
    }
    public function destroy(Product $product) {
        $product->delete();
        SitemapGenerator::generate();
        return back()->with('success', 'Product deleted.');
    }

    /**
     * Store a new product category
     */
    public function storeCategory(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $category = ProductCategory::create($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'category' => $category]);
        }

        return back()->with('success', 'Category created successfully.');
    }

    /**
     * Update a product category
     */
    public function updateCategory(Request $request, ProductCategory $category) {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name,' . $category->id,
        ]);

        $data['slug'] = Str::slug($data['name']);
        $category->update($data);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'category' => $category]);
        }

        return back()->with('success', 'Category updated successfully.');
    }

    /**
     * Delete a product category
     */
    public function destroyCategory(Request $request, ProductCategory $category) {
        if ($category->products()->count() > 0) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Cannot delete category with associated products.'], 422);
            }
            return back()->with('error', 'Cannot delete category with associated products.');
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
        $categories = ProductCategory::all(['id', 'name'])->toArray();
        return response()->json(['categories' => $categories]);
    }
}
