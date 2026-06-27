@extends('admin.layouts.app')
@section('title', 'Navbar Management')
@section('page-title', 'Navbar Management')

@section('header-actions')
<a href="{{ route('admin.hero-nav-items.create') }}" class="btn-primary">+ Add Link</a>
@endsection

@section('content')
<div class="card" style="overflow:hidden;">
    <div style="padding:1rem 1.25rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; gap:1rem;">
        <div>
            <p style="font-weight:700; color:var(--ink);">Cards After Hero Navbar</p>
            <p style="font-size:.75rem; color:var(--ink3); margin-top:2px;">Manage links shown right below the Navbar.</p>
        </div>
        <a href="{{ route('admin.hero-nav-items.create') }}" class="btn-outline">Add New</a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Card</th>
                    <th>Link</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:.65rem;">
                            @if($item->icon_path)
                            <img src="{{ Storage::url($item->icon_path) }}" alt="{{ $item->label }}" style="width:26px; height:26px; border-radius:8px; border:1px solid var(--border); object-fit:contain; padding:2px;">
                            @else
                            <span style="width:26px; height:26px; border-radius:8px; border:1px solid var(--border); display:flex; align-items:center; justify-content:center; color:var(--ink2);">
                                {!! $iconSvgs[$item->icon_key] ?? '' !!}
                            </span>
                            @endif
                            <strong style="color:var(--ink);">{{ $item->label }}</strong>
                        </div>
                    </td>
                    <td style="max-width:340px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $item->url }}</td>
                    <td>{{ $item->display_order }}</td>
                    <td>
                        <span class="badge {{ $item->is_active ? 'badge-green' : 'badge-gray' }}">
                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; gap:.65rem;">
                            <a href="{{ route('admin.hero-nav-items.edit', $item) }}" class="table-action">Edit</a>
                            <form method="POST" action="{{ route('admin.hero-nav-items.destroy', $item) }}" onsubmit="return confirm('Delete this Navbar link?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="table-action-del">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:var(--ink3); padding:2.2rem;">No Navbar links yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
