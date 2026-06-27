@extends('admin.layouts.app')
@section('title','Testimonials') @section('page-title','Testimonials')
@section('header-actions')
<a href="{{ route('admin.testimonials.create') }}" class="btn-primary">+ Add Testimonial</a>
@endsection
@section('content')
<div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:1.1rem;">
    @forelse($testimonials as $t)
    <div class="card" style="padding:1.25rem; display:flex; flex-direction:column; gap:.875rem;">
        <div style="display:flex; align-items:center; gap:.75rem;">
            @if($t->photo_path)
            <img src="{{ Storage::url($t->photo_path) }}" style="width:44px; height:44px; border-radius:50%; object-fit:cover; border:2px solid var(--border2); flex-shrink:0;">
            @else
            <div style="width:44px; height:44px; border-radius:50%; background:var(--accent); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:.9rem; flex-shrink:0;">{{ strtoupper(substr($t->client_name,0,1)) }}</div>
            @endif
            <div style="flex:1; min-width:0;">
                <p style="font-weight:600; font-size:.875rem; color:var(--ink);">{{ $t->client_name }}</p>
                <p style="font-size:.73rem; color:var(--ink3);">{{ $t->company_name ?? '—' }}</p>
            </div>
            <div style="display:flex; gap:1px;">
                @for($i=1;$i<=5;$i++)<span style="color:{{ $i<=$t->rating ? '#f59e0b' : 'var(--border2)' }}; font-size:.9rem;">★</span>@endfor
            </div>
        </div>
        <p style="font-size:.83rem; color:var(--ink2); line-height:1.6; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">{{ $t->review }}</p>
        <div style="display:flex; align-items:center; justify-content:space-between; padding-top:.75rem; border-top:1px solid var(--border); margin-top:auto;">
            <form method="POST" action="{{ route('admin.testimonials.toggle', $t) }}">
                @csrf @method('PATCH')
                <button type="submit" class="badge {{ $t->is_approved ? 'badge-green' : 'badge-yellow' }}" style="border:none; cursor:pointer;">
                    {{ $t->is_approved ? '✓ Approved' : '⏳ Pending' }}
                </button>
            </form>
            <div style="display:flex; gap:.75rem;">
                <a href="{{ route('admin.testimonials.edit', $t) }}" class="table-action">Edit</a>
                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" style="display:inline;" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE') <button class="table-action-del">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card" style="padding:3rem; text-align:center; color:var(--ink3); grid-column:1/-1;">No testimonials yet.</div>
    @endforelse
</div>
<div style="margin-top:1rem;">{{ $testimonials->links() }}</div>
@endsection