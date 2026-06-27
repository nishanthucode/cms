@extends('admin.layouts.app')
@section('title', isset($logo) ? 'Edit Logo' : 'New Logo')
@section('page-title', isset($logo) ? 'Edit Logo' : 'New Logo')

@section('content')
<div class="card" style="max-width:760px; padding:1.5rem;">
    <form method="POST" action="{{ isset($logo) ? route('admin.logos.update', $logo) : route('admin.logos.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($logo))
        @method('PUT')
        @endif

        <div style="display:grid; grid-template-columns:1fr; gap:1rem;">
            <div style="grid-column:1 / -1;">
                <label>Logo Image {{ isset($logo) ? '' : '*' }}</label>
                @if(isset($logo) && $logo->logo_path)
                <div style="margin-bottom:.65rem;">
                    <img src="{{ Storage::url($logo->logo_path) }}" alt="{{ config('app.name') }} logo" style="height:62px; width:auto; max-width:280px; object-fit:contain; background:#fff; border:1px solid var(--border); border-radius:8px; padding:6px;">
                </div>
                @endif
                <input type="file" name="logo" accept="image/*" {{ isset($logo) ? '' : 'required' }}>
                <p style="font-size:.73rem; color:var(--ink3); margin-top:.35rem;">Recommended transparent PNG or SVG-style image with clear background.</p>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:1.25rem; margin-top:1.1rem;">
            <label style="display:flex; align-items:center; gap:.55rem; margin:0; text-transform:none; letter-spacing:0; font-size:.82rem; font-weight:500; color:var(--ink2);">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $logo->is_active ?? true) ? 'checked' : '' }} style="width:16px; height:16px;">
                Active / Visible
            </label>
        </div>

        <div style="display:flex; gap:.75rem; margin-top:1.25rem;">
            <button type="submit" class="btn-primary">{{ isset($logo) ? 'Update Logo' : 'Create Logo' }}</button>
            <a href="{{ route('admin.logos.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>
@endsection
