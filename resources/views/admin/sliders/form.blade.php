@extends('admin.layouts.app')
@section('title', isset($slider) ? 'Edit Slider' : 'New Hero Slider')
@section('page-title', isset($slider) ? 'Edit Slider' : 'New Hero Slider')

@push('styles')
<style>
    .form-grid { display: grid; grid-template-columns: 1fr 300px; gap: 1.25rem; align-items: start; }
    @media (max-width: 1024px) {
        .form-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<form method="POST" action="{{ isset($slider) ? route('admin.sliders.update',$slider) : route('admin.sliders.store') }}" enctype="multipart/form-data">
    @csrf @if(isset($slider)) @method('PUT') @endif

    <div class="form-grid">

        {{-- ── Left ──────────────────────────────── --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            {{-- Slider Content --}}
            <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Slider Content</p>

                <div>
                    <label>Title</label>
                    <input type="text" name="title"
                           value="{{ old('title', $slider->title ?? '') }}"
                           placeholder="Enter hero heading…">
                </div>

                <div>
                    <label>Subtitle</label>
                    <input type="text" name="subtitle"
                           value="{{ old('subtitle', $slider->subtitle ?? '') }}"
                           placeholder="Supporting tagline or description…">
                </div>

                <div>
                    <label>Button Text</label>
                    <input type="text" name="button_text"
                           value="{{ old('button_text', $slider->button_text ?? '') }}"
                           placeholder="e.g. Get Started, Learn More…">
                </div>

                <div>
                    <label>Button Link</label>
                    <input type="text" name="button_link"
                           value="{{ old('button_link', $slider->button_link ?? '') }}"
                           placeholder="e.g. /services, /contact, or https://example.com">
                    <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">
                        Use internal links like /services or /contact, or full external URLs.
                    </p>
                </div>

                <div>
                    <label>Hero Image {{ isset($slider) ? '' : '*' }}</label>
                    @if(isset($slider) && $slider->image_path)
                    <div style="margin:.5rem 0;">
                        <img src="{{ Storage::url($slider->image_path) }}"
                             style="width:100%; height:220px; object-fit:cover; border-radius:10px; border:1px solid var(--border);">
                    </div>
                    @endif
                    <input type="file" name="image" accept="image/*"
                           style="margin-top:.35rem;" {{ isset($slider) ? '' : 'required' }}>
                    <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">
                        Recommended: 1904×600px. JPG or PNG.
                    </p>
                </div>
            </div>
        </div>

        {{-- ── Right Sidebar ───────────────────────── --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Options</p>

                <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer;
                               text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $slider->is_active ?? true) ? 'checked' : '' }}
                           style="width:16px; height:16px; flex-shrink:0;">
                    Active / Visible
                </label>

                <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer;
                               text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                    <input type="checkbox" name="show_services" value="1"
                           {{ old('show_services', $slider->show_services ?? false) ? 'checked' : '' }}
                           style="width:16px; height:16px; flex-shrink:0;">
                    Show Services Section
                </label>

                <div>
                    <label>Display Order</label>
                    <input type="number" name="display_order" min="1"
                           value="{{ old('display_order', $slider->display_order ?? 1) }}"
                           style="margin-top:.35rem;">
                </div>

                <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                    {{ isset($slider) ? '✓ Update Slider' : '+ Create Slider' }}
                </button>
                <a href="{{ route('admin.sliders.index') }}" class="btn-ghost"
                   style="width:100%; text-align:center; padding:.6rem;">
                    Cancel
                </a>
            </div>

        </div>
    </div>
</form>
@endsection
