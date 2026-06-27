@extends('admin.layouts.app')
@section('title', 'Logos')
@section('page-title', 'Logos')

@section('header-actions')
<a href="{{ route('admin.logos.create') }}" class="btn-primary">+ Add Logo</a>
@endsection

@section('content')
<div class="card" style="overflow:hidden;">
    <div style="padding:1rem 1.25rem; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; gap:1rem;">
        <div>
            <p style="font-weight:700; color:var(--ink);">Frontend Navbar Logo</p>
            <p style="font-size:.75rem; color:var(--ink3); margin-top:2px;">Manage logo images used in the website header.</p>
        </div>
        <a href="{{ route('admin.logos.create') }}" class="btn-outline">Add New</a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logos as $logo)
                <tr>
                    <td>
                        <img src="{{ Storage::url($logo->logo_path) }}" alt="{{ config('app.name') }} logo" style="height:40px; width:auto; max-width:180px; object-fit:contain; background:#fff; border:1px solid var(--border); border-radius:8px; padding:4px;">
                    </td>
                    <td>
                        <span class="badge {{ $logo->is_active ? 'badge-green' : 'badge-gray' }}">{{ $logo->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; gap:.65rem;">
                            <a href="{{ route('admin.logos.edit', $logo) }}" class="table-action">Edit</a>
                            <form method="POST" action="{{ route('admin.logos.destroy', $logo) }}" onsubmit="return confirm('Delete this logo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="table-action-del">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align:center; color:var(--ink3); padding:2.2rem;">No logos found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
