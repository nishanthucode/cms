@extends('admin.layouts.app')
@section('title','Services') @section('page-title','Services')
@section('header-actions')
<a href="{{ route('admin.services.create') }}" class="btn-primary">+ Add Service</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Title</th><th>Order</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($services as $s)
                <tr>
                    <td style="font-weight:600; color:var(--ink);">{{ $s->title }}</td>
                    <td>{{ $s->display_order }}</td>
                    <td><span class="badge {{ $s->is_active ? 'badge-green' : 'badge-gray' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.services.edit', $s) }}" class="table-action" style="margin-right:.75rem;">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $s) }}" style="display:inline;" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="table-action-del">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center; color:var(--ink3); padding:2.5rem;">No services yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $services->links() }}</div>
</div>
@endsection