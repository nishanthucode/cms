<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class LogoController extends Controller
{
    private function ensureTableExists(): ?RedirectResponse
    {
        if (! Schema::hasTable('logos')) {
            return redirect()->route('admin.dashboard')->with('error', 'Logos table is missing. Please run php artisan migrate.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        return view('admin.logos.index', [
            'logos' => Logo::orderBy('display_order')->latest('id')->get(),
        ]);
    }

    public function create()
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        return view('admin.logos.form');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        $data = $request->validate([
            'logo' => 'required|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        $data['name'] = 'Logo';
        $data['display_order'] = 0;
        $data['alt_text'] = null;
        $data['is_active'] = $request->boolean('is_active');

        if ($data['is_active']) {
            Logo::query()->update(['is_active' => false]);
        }

        unset($data['logo']);

        Logo::create($data);

        return redirect()->route('admin.logos.index')->with('success', 'Logo created successfully.');
    }

    public function edit(Logo $logo)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        return view('admin.logos.form', [
            'logo' => $logo,
        ]);
    }

    public function show(Logo $logo)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        return redirect()->route('admin.logos.edit', $logo);
    }

    public function update(Request $request, Logo $logo)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        $data = $request->validate([
            'logo' => 'nullable|image|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo')) {
            if ($logo->logo_path) {
                Storage::disk('public')->delete($logo->logo_path);
            }

            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $data['name'] = $logo->name ?: 'Logo';
        $data['display_order'] = $logo->display_order ?? 0;
        $data['alt_text'] = $logo->alt_text;
        $data['is_active'] = $request->boolean('is_active');

        if ($data['is_active']) {
            Logo::where('id', '!=', $logo->id)->update(['is_active' => false]);
        }

        unset($data['logo']);

        $logo->update($data);

        return redirect()->route('admin.logos.index')->with('success', 'Logo updated successfully.');
    }

    public function destroy(Logo $logo)
    {
        if ($redirect = $this->ensureTableExists()) {
            return $redirect;
        }

        if ($logo->logo_path) {
            Storage::disk('public')->delete($logo->logo_path);
        }

        $logo->delete();

        return redirect()->route('admin.logos.index')->with('success', 'Logo deleted successfully.');
    }
}
