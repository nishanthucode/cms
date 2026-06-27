@extends('admin.layouts.app')
@section('title', isset($gallery) ? 'Edit Album' : 'New Album')
@section('page-title', isset($gallery) ? 'Edit Album' : 'Create Gallery Album')

@section('content')
<form method="POST"
      action="{{ isset($gallery) ? route('admin.gallery.update', $gallery) : route('admin.gallery.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if(isset($gallery)) @method('PUT') @endif

    <div style="display:grid; grid-template-columns:1fr; gap:1.5rem; max-width:900px;">
        
        <div class="card" style="padding:2rem; display:flex; flex-direction:column; gap:1.75rem;">
            <div>
                <label style="display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:.4rem;">Album Name *</label>
                <input type="text" name="name" value="{{ old('name', $gallery->name ?? '') }}"
                       style="width:100%; padding:.6rem .9rem; border-radius:6px; border:1px solid var(--border);" required>
                @error('name')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:.4rem;">
                    Upload Images
                </label>
                <input type="file" name="images[]" accept="image/*" multiple
                       style="width:100%; padding:.5rem; border:1px dashed var(--border); border-radius:6px; font-size:.85rem;">
                <p style="font-size:.75rem; color:var(--ink3); margin-top:.4rem;">You can select multiple images at once.</p>
                @error('images')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                @error('images.*')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
            </div>

            {{-- Existing images if editing --}}
            @if(isset($gallery) && $gallery->images->count())
            <div style="margin-top:1rem;">
                <label style="display:block; font-size:.85rem; font-weight:600; color:var(--ink); margin-bottom:.75rem;">
                    Existing Images
                </label>
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(130px, 1fr)); gap:1rem;">
                    @foreach($gallery->images as $img)
                    <div style="position:relative; aspect-ratio:1; border-radius:8px; overflow:hidden; border:1px solid var(--border);">
                        <img src="{{ Storage::url($img->image_path) }}"
                             style="width:100%; height:100%; object-fit:cover;">
                        <div style="position:absolute; bottom:0; left:0; right:0; background:rgba(0,0,0,0.6); padding:.4rem; text-align:center;">
                            <form method="POST" action="{{ route('admin.gallery.images.destroy', $img) }}" style="margin:0;">
                                @csrf @method('DELETE')
                                <button style="color:#ff6b6b; font-size:.7rem; font-weight:600; background:none; border:none; cursor:pointer;"
                                        onclick="return confirm('Delete this image?')">✕ Remove</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div style="padding-top:1rem; border-top:1px solid var(--border); display:flex; gap:1rem; margin-top:1rem;">
                <button type="submit" class="btn-primary" style="padding:.65rem 1.5rem;">
                    {{ isset($gallery) ? 'Update Album' : 'Create Album' }}
                </button>
                <a href="{{ route('admin.gallery.index') }}" class="btn-ghost" style="padding:.65rem 1.5rem;">
                    Cancel
                </a>
            </div>
        </div>

    </div>
</form>
@endsection