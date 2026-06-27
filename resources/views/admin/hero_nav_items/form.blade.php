@extends('admin.layouts.app')
@section('title', isset($item) ? 'Edit Navbar Link' : 'New Navbar Link')
@section('page-title', isset($item) ? 'Edit Navbar Link' : 'New Navbar Link')

@section('content')
<div class="card" style="max-width:760px; padding:1.5rem;">
    <form method="POST" action="{{ isset($item) ? route('admin.hero-nav-items.update', $item) : route('admin.hero-nav-items.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($item))
        @method('PUT')
        @endif

        <div style="display:grid; grid-template-columns:1fr; gap:1rem;">
            <div>
                <label>Card Label *</label>
                <input type="text" name="label" value="{{ old('label', $item->label ?? '') }}" placeholder="e.g. Services" required>
            </div>

            <div>
                <label>Icon Upload</label>
                <input type="file" name="icon" accept="image/*,.svg" style="margin-top:.35rem;">
                <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">Upload an SVG, PNG, or icon file for this link.</p>
                @if(isset($item) && $item->icon_path)
                <div style="margin-top:.75rem; padding:.75rem; background:#f6f6f6; border-radius:8px; display:flex; align-items:center; gap:.75rem;">
                    <img src="{{ Storage::url($item->icon_path) }}" alt="{{ $item->label }}" style="width:40px; height:40px; object-fit:contain;">
                    <div>
                        <p style="font-size:.75rem; color:var(--ink3);">Current icon</p>
                        <p style="font-size:.8rem; font-weight:600; color:var(--ink2);">{{ basename($item->icon_path) }}</p>
                    </div>
                </div>
                @endif
            </div>

            <div>
                <label>Link URL *</label>
                <input type="text" name="url" value="{{ old('url', $item->url ?? '') }}" placeholder="/services or https://example.com" required>
                <p style="font-size:.73rem; color:var(--ink3); margin-top:.35rem;">Use internal links like /services, /products, /#clients-strip, or full external URLs.</p>
            </div>

            <div>
                <label>Display Order</label>
                <input type="number" name="display_order" value="{{ old('display_order', $item->display_order ?? 1) }}" min="1" max="999">
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:1.25rem; margin-top:1.1rem;">
            <label style="display:flex; align-items:center; gap:.55rem; margin:0; text-transform:none; letter-spacing:0; font-size:.82rem; font-weight:500; color:var(--ink2);">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }} style="width:16px; height:16px;">
                Active / Visible
            </label>

            <label style="display:flex; align-items:center; gap:.55rem; margin:0; text-transform:none; letter-spacing:0; font-size:.82rem; font-weight:500; color:var(--ink2);">
                <input type="checkbox" name="open_in_new_tab" value="1" {{ old('open_in_new_tab', $item->open_in_new_tab ?? false) ? 'checked' : '' }} style="width:16px; height:16px;">
                Open in new tab
            </label>
        </div>

        <div style="display:flex; gap:.75rem; margin-top:1.25rem;">
            <button type="submit" class="btn-primary">{{ isset($item) ? 'Update Link' : 'Create Link' }}</button>
            <a href="{{ route('admin.hero-nav-items.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
