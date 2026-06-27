<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroNavItem;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class HeroNavItemController extends Controller
{
    private function ensureTableExists(): ?RedirectResponse
    {
        if (! Schema::hasTable('hero_nav_items')) {
            return redirect()->route('admin.dashboard')->with('error', 'Hero Banner Links table is missing. Please run php artisan migrate.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        $items = HeroNavItem::orderBy('display_order')->get();

        return view('admin.hero_nav_items.index', [
            'items' => $items,
            'iconSvgs' => HeroNavItem::iconSvgs(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        return view('admin.hero_nav_items.form');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        $data = $this->validateData($request);

        if ($request->hasFile('icon')) {
            $path = $request->file('icon')->store('hero_nav_icons', 'public');
            $data['icon_path'] = $path;
        }

        HeroNavItem::create($data);

        return redirect()->route('admin.hero-nav-items.index')->with('success', 'Hero banner link created.');
    }

    public function edit(HeroNavItem $heroNavItem)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        return view('admin.hero_nav_items.form', [
            'item' => $heroNavItem,
        ]);
    }

    public function update(Request $request, HeroNavItem $heroNavItem)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        $data = $this->validateData($request);

        if ($request->hasFile('icon')) {
            if ($heroNavItem->icon_path) {
                Storage::disk('public')->delete($heroNavItem->icon_path);
            }
            $path = $request->file('icon')->store('hero_nav_icons', 'public');
            $data['icon_path'] = $path;
        }

        $heroNavItem->update($data);

        return redirect()->route('admin.hero-nav-items.index')->with('success', 'Hero banner link updated.');
    }

    public function destroy(HeroNavItem $heroNavItem)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        $heroNavItem->delete();

        return redirect()->route('admin.hero-nav-items.index')->with('success', 'Hero banner link deleted.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'label' => 'required|string|max:80',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|mimes:svg,png,jpg,jpeg,gif,webp|max:2048',
            'display_order' => 'nullable|integer|min:1|max:999',
            'is_active' => 'nullable|boolean',
            'open_in_new_tab' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['open_in_new_tab'] = $request->boolean('open_in_new_tab');

        return $data;
    }
}
