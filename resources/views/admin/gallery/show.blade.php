@extends('admin.layouts.app')
@section('title', $album->name)
@section('page-title', $album->name)

@section('header-actions')
<a href="{{ route('admin.gallery.index') }}" class="btn-ghost">← Back to Albums</a>
@endsection

@section('content')

{{-- Upload Card --}}
<div class="card" style="padding:1.5rem; margin-bottom:1.25rem;">
    <p class="section-label" style="margin-bottom:.875rem;">Upload Images</p>
    <form method="POST" action="{{ route('admin.gallery.store') }}"
          enctype="multipart/form-data"
          style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
        @csrf
        <input type="hidden" name="album_id" value="{{ $album->id }}">
        <input type="file" name="images[]" multiple accept="image/*"
               style="flex:1; min-width:220px; padding:.6rem .9rem;">
        <button type="submit" class="btn-primary" style="padding:.65rem 1.5rem; flex-shrink:0;">
            ↑ Upload
        </button>
    </form>
    <p style="font-size:.72rem; color:var(--ink3); margin-top:.6rem;">
        Hold Ctrl / Cmd to select multiple images at once. JPG, PNG, WebP supported.
    </p>
</div>

{{-- Image Grid --}}
@if($images->isEmpty())
<div class="card" style="padding:3rem; text-align:center; color:var(--ink3);">
    <div style="font-size:2.5rem; margin-bottom:.75rem;">🖼</div>
    <p style="font-weight:600; color:var(--ink2); margin-bottom:.35rem;">No images yet</p>
    <p style="font-size:.83rem;">Upload some images using the form above.</p>
</div>
@else
<div id="image-grid"
     style="display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:1rem;">
    @foreach($images as $img)
    <div class="card" data-id="{{ $img->id }}"
         style="overflow:hidden; cursor:grab;">

        {{-- Thumbnail --}}
        <div style="position:relative; padding-top:75%; overflow:hidden;">
            <img src="{{ Storage::url($img->image_path) }}"
                 style="position:absolute; inset:0; width:100%; height:100%;
                        object-fit:cover; transition:transform .3s;"
                 onmouseover="this.style.transform='scale(1.06)'"
                 onmouseout="this.style.transform='scale(1)'">

            {{-- Delete button --}}
            <form method="POST" action="{{ route('admin.gallery.images.destroy', $img) }}"
                  class="del-overlay"
                  style="position:absolute; top:.5rem; right:.5rem; opacity:0; transition:opacity .2s;"
                  onsubmit="return confirm('Delete this image?')">
                @csrf @method('DELETE')
                <button style="width:28px; height:28px; border-radius:50%;
                               background:rgba(239,68,68,.9); border:none;
                               color:#fff; font-size:.75rem; font-weight:700;
                               cursor:pointer; display:flex; align-items:center;
                               justify-content:center;">✕</button>
            </form>
        </div>

        {{-- Caption --}}
        <div style="padding:.6rem .75rem; border-top:1px solid var(--border);">
            <p style="font-size:.75rem; color:var(--ink3);">{{ $img->caption ?? 'No caption' }}</p>
        </div>

    </div>
    @endforeach
</div>
@endif

@endsection

@push('scripts')
<script>
document.querySelectorAll('#image-grid > .card').forEach(card => {
    const del = card.querySelector('.del-overlay');
    card.addEventListener('mouseenter', () => { if (del) del.style.opacity = '1'; });
    card.addEventListener('mouseleave', () => { if (del) del.style.opacity = '0'; });
});
</script>
@endpush