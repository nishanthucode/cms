@extends('admin.layouts.app')
@section('title','Gallery') @section('page-title','Gallery Albums')
@section('header-actions')
<a href="{{ route('admin.gallery.create') }}" class="btn-primary">+ New Album</a>
@endsection
@section('content')
@if($albums->isEmpty())
<div class="card" style="padding:3rem; text-align:center; color:var(--ink3);">No albums yet. Create one to get started.</div>
@else
<div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:1.1rem;">
    @foreach($albums as $album)
    <div class="card card-hover" style="overflow:hidden;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:2px; height:120px; background:var(--bg2);">
            @forelse($album->images->take(4) as $img)
            <div style="overflow:hidden;">
                <img src="{{ Storage::url($img->image_path) }}" style="width:100%; height:60px; object-fit:cover;">
            </div>
            @empty
            <div style="grid-column:1/-1; display:flex; align-items:center; justify-content:center; color:var(--ink3); font-size:2rem;">🖼</div>
            @endforelse
        </div>
        <div style="padding:.875rem 1rem; display:flex; align-items:center; justify-content:space-between; border-top:1px solid var(--border);">
            <div>
                <p style="font-weight:600; font-size:.875rem; color:var(--ink);">{{ $album->name }}</p>
                <p style="font-size:.72rem; color:var(--ink3); margin-top:2px;">{{ $album->images_count }} image{{ $album->images_count !== 1 ? 's' : '' }}</p>
            </div>
            <div style="display:flex; gap:.6rem; align-items:center;">
                <a href="{{ route('admin.gallery.show', $album) }}" class="table-action">Open</a>
                <form method="POST" action="{{ route('admin.gallery.destroy', $album) }}" onsubmit="return confirm('Delete album and all images?')">
                    @csrf @method('DELETE') <button class="table-action-del">Del</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection