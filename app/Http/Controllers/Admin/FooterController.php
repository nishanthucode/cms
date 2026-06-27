<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\FooterCategory;
use App\Models\FooterLink;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        $categories = FooterCategory::with('links')->orderBy('display_order')->get();
        $about = AboutUs::first();
        return view('admin.footer.index', compact('categories', 'about'));
    }

    public function updateDescription(Request $request)
    {
        $data = $request->validate([
            'footer_description' => 'nullable|string|max:500',
        ]);

        $about = AboutUs::firstOrCreate(['user_id' => auth()->id()]);
        $about->update($data);

        return back()->with('success', 'Footer tagline updated.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'display_order' => 'nullable|integer|min:1',
            'is_active'     => 'nullable|boolean',
        ]);

        FooterCategory::create($data);
        return back()->with('success', 'Footer category added successfully.');
    }

    public function updateCategory(Request $request, FooterCategory $category)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'display_order' => 'nullable|integer|min:1',
            'is_active'      => 'nullable|boolean',
        ]);

        $category->update($data);
        return back()->with('success', 'Footer category updated.');
    }

    public function destroyCategory(FooterCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Footer category deleted.');
    }

    /* ── LINKS ── */
    public function storeLink(Request $request)
    {
        $data = $request->validate([
            'footer_category_id' => 'required|exists:footer_categories,id',
            'label'              => 'required|string|max:255',
            'url'                => 'required|string',
            'display_order'      => 'nullable|integer|min:1',
            'open_in_new_tab'    => 'nullable|boolean',
        ]);

        FooterLink::create($data);
        return back()->with('success', 'Link added successfully.');
    }

    public function updateLink(Request $request, FooterLink $link)
    {
        $data = $request->validate([
            'label'           => 'required|string|max:255',
            'url'             => 'required|string',
            'display_order'   => 'nullable|integer|min:1',
            'open_in_new_tab' => 'nullable|boolean',
        ]);

        $link->update($data);
        return back()->with('success', 'Link updated.');
    }

    public function destroyLink(FooterLink $link)
    {
        $link->delete();
        return back()->with('success', 'Link removed.');
    }
}
