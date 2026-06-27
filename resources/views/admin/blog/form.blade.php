@extends('admin.layouts.app')
@section('title', isset($post) ? 'Edit Post' : 'New Blog Post')
@section('page-title', isset($post) ? 'Edit Post' : 'New Blog Post')

@push('styles')
<style>
    .form-grid { display: grid; grid-template-columns: 1fr 300px; gap: 1.25rem; align-items: start; }
    @media (max-width: 1024px) {
        .form-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<form method="POST" action="{{ isset($post) ? route('admin.blog.update', $post) : route('admin.blog.store') }}" enctype="multipart/form-data">
    @csrf @if(isset($post)) @method('PUT') @endif

    <div class="form-grid">

        {{-- Main --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Post Content</p>

                <div>
                    <label>Title *</label>
                    <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required>
                    @error('title')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label>Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug ?? '') }}">
                    @error('slug')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label>Body *</label>
                    <textarea name="body" rows="16" required
                        style="resize:vertical; font-family:monospace; font-size:.83rem; line-height:1.6;">{{ old('body', $post->body ?? '') }}</textarea>
                    @error('body')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">SEO Settings</p>
                <div>
                    <label>Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title ?? '') }}">
                    @error('meta_title')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label>Meta Description</label>
                    <textarea name="meta_description" rows="3"
                        style="resize:vertical;">{{ old('meta_description', $post->meta_description ?? '') }}</textarea>
                    @error('meta_description')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            {{-- Publish --}}
            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Publish</p>

                <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                    <input type="checkbox" name="is_published" value="1"
                           {{ old('is_published', $post->is_published ?? false) ? 'checked' : '' }}
                           style="width:16px; height:16px; flex-shrink:0;">
                    Published
                </label>

                <div>
                    <label>Publish Date</label>
                    <input type="datetime-local" name="published_at"
                           value="{{ old('published_at', isset($post->published_at) ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                           style="margin-top:.35rem;">
                    @error('published_at')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                    {{ isset($post) ? 'Update Post' : 'Create Post' }}
                </button>
            </div>

            {{-- Category & Tags --}}
            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Category & Tags</p>

                <div>
                    <label>Category</label>
                    <select name="category_id" style="margin-top:.35rem;">
                        <option value="">— None —</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label>Tags <span style="font-weight:400; text-transform:none; letter-spacing:0; color:var(--ink3);">(hold Ctrl to multi-select)</span></label>
                    <select name="tags[]" multiple style="margin-top:.35rem; min-height:110px;">
                        @foreach($tags as $tag)
                        <option value="{{ $tag->id }}"
                            {{ in_array($tag->id, old('tags', isset($post) ? $post->tags->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Featured Image --}}
            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                <p class="section-label">Featured Image</p>
                @if(isset($post) && $post->featured_image)
                <img src="{{ Storage::url($post->featured_image) }}"
                     style="width:100%; height:130px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
                @endif
                <input type="file" name="featured_image" accept="image/*">
                @error('featured_image')<p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>@enderror
            </div>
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
