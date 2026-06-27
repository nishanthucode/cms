@extends('admin.layouts.app')
@section('title', isset($service) ? 'Edit Service' : 'New Service')
@section('page-title', isset($service) ? 'Edit Service' : 'New Service')

@section('content')
<form method="POST" action="{{ isset($service) ? route('admin.services.update',$service) : route('admin.services.store') }}" enctype="multipart/form-data">
    @csrf @if(isset($service)) @method('PUT') @endif

    <div style="display:grid; grid-template-columns:1fr 300px; gap:1.25rem; align-items:start;">

        {{-- Main --}}
        <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
            <p class="section-label">Service Details</p>

            <div>
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $service->title ?? '') }}" required>
            </div>

            <div>
                <label>Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $service->slug ?? '') }}" placeholder="service-slug">
            </div>

            <div>
                <label>Description *</label>
                <textarea name="description" rows="8" required
                    style="resize:vertical;">{{ old('description', $service->description ?? '') }}</textarea>
            </div>

            <div style="padding-top:.5rem; border-top:1px solid var(--border);">
                <p class="section-label" style="margin-bottom:1rem;">SEO</p>
                <div style="display:flex; flex-direction:column; gap:1rem;">
                    <div>
                        <label>Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $service->meta_title ?? '') }}">
                    </div>
                    <div>
                        <label>Meta Description</label>
                        <textarea name="meta_description" rows="3"
                            style="resize:vertical;">{{ old('meta_description', $service->meta_description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">
            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Options</p>

                <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}
                           style="width:16px; height:16px; flex-shrink:0;">
                    Active / Visible
                </label>

                <div>
                    <label>Display Order</label>
                    <input type="number" name="display_order" min="1" value="{{ old('display_order', $service->display_order ?? 1) }}">
                </div>

                <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                    {{ isset($service) ? 'Update Service' : 'Create Service' }}
                </button>
            </div>

            <!-- <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                <p class="section-label">Service Image</p>

                <div style="display:flex; flex-direction:column; gap:.6rem;">
                    <label style="margin:0;">Image <small style="color:var(--ink3);">(571 x 357 Recommended)</small></label>
                    @if(isset($service) && ($service->cover_image_path || $service->icon_path))
                    <img src="{{ Storage::url($service->cover_image_path ?: $service->icon_path) }}"
                        style="width:100%; max-width:240px; aspect-ratio: 16/9; object-fit:cover; background:#f5f6f8; border-radius:8px; border:1px solid var(--border);">
                    @endif
                    <input type="file" name="image" accept="image/*">
                    <small style="color:var(--ink3);">Recommended: landscape image for cards. Will be used in all places.</small>
                </div>

                <div style="display:flex; flex-direction:column; gap:.5rem;">
                    <label style="margin:0;">Card Bottom Background Color</label>
                    <input type="color" name="card_bg_color"
                           value="{{ old('card_bg_color', $service->card_bg_color ?? '#8f1d57') }}"
                           style="width:56px; height:38px; padding:2px; border-radius:8px; border:1.5px solid var(--border) !important; cursor:pointer; background:var(--bg) !important;">
                    <small style="color:var(--ink3);">This controls the color of the lower part in each Popular Service card.</small>
                </div>
            </div> -->
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.querySelector('input[name="title"]');
        const slugInput = document.querySelector('input[name="slug"]');

        if (!titleInput || !slugInput) {
            return;
        }

        let hasManualSlug = (slugInput.value || '').trim().length > 0;

        const slugify = function (value) {
            return value
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')
                .replace(/[^a-z0-9-]/g, '')
                .replace(/-+/g, '-');
        };

        titleInput.addEventListener('input', function () {
            if (!hasManualSlug) {
                slugInput.value = slugify(titleInput.value);
            }
        });

        slugInput.addEventListener('input', function () {
            hasManualSlug = (slugInput.value || '').trim().length > 0;
        });
    });
</script>
@endpush
