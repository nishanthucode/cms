@extends('admin.layouts.app')
@section('title','Hero Sliders') @section('page-title','Hero Sliders')
@section('header-actions')
<a href="{{ route('admin.sliders.create') }}" class="btn-primary">+ Add Slider</a>
@endsection
@section('content')
<div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1.25rem;">
    @forelse($sliders as $slider)
    <div class="card card-hover" style="overflow:hidden;">
        <div style="position:relative; height:160px; overflow:hidden;">
            <img src="{{ url(Storage::url($slider->image_path)) }}" style="width:100%; height:100%; object-fit:cover; transition:transform .3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            <div style="position:absolute; inset:0; background:linear-gradient(to top,rgba(0,0,0,.65),transparent); display:flex; align-items:flex-end; padding:1rem;">
                <div>
                    <p style="color:#fff; font-weight:600; font-size:.9rem;">{{ $slider->title }}</p>
                    @if($slider->subtitle)<p style="color:rgba(255,255,255,.7); font-size:.75rem; margin-top:2px;">{{ Str::limit($slider->subtitle,50) }}</p>@endif
                </div>
            </div>
            <div style="position:absolute; top:.75rem; right:.75rem;">
                <span class="badge {{ $slider->is_active ? 'badge-green' : 'badge-gray' }}">{{ $slider->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
        </div>
        <div style="padding:.875rem 1.1rem; display:flex; align-items:center; justify-content:space-between; border-top:1px solid var(--border);">
            <span style="font-size:.75rem; color:var(--ink3);">Order: {{ $slider->display_order }}</span>
            <div style="display:flex; gap:.75rem; align-items:center;">
                <form method="POST" action="{{ route('admin.sliders.toggle', $slider) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn-ghost" style="padding:.28rem .65rem; font-size:.74rem;">
                        {{ $slider->is_active ? 'Disable' : 'Enable' }}
                    </button>
                </form>
                <a href="{{ route('admin.sliders.edit', $slider) }}" class="table-action">Edit</a>
                <form method="POST" action="{{ route('admin.sliders.destroy', $slider) }}" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="table-action-del">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card" style="padding:3rem; text-align:center; color:var(--ink3); grid-column:1/-1;">No sliders yet.</div>
    @endforelse
</div>
@endsection