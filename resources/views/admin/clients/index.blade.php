@extends('admin.layouts.app')
@section('title','Clients') @section('page-title','Our Clients')
@section('header-actions')
<a href="{{ route('admin.clients.create') }}" class="btn-primary">+ Add Client</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Logo</th><th>Name</th><th>Website</th><th>Order</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td><img src="{{ Storage::url($client->logo_path) }}" style="height:36px; max-width:80px; object-fit:contain; border:1px solid var(--border); border-radius:4px; padding:4px; background:#fff;"></td>
                    <td style="font-weight:600; color:var(--ink);">{{ $client->name }}</td>
                    <td>
                        @if($client->website_url)
                        <a href="{{ $client->website_url }}" target="_blank" class="table-action" style="font-size:.78rem;">{{ $client->website_url }}</a>
                        @else —
                        @endif
                    </td>
                    <td>{{ $client->display_order }}</td>
                    <td><span class="badge {{ $client->is_active ? 'badge-green' : 'badge-gray' }}">{{ $client->is_active ? 'Visible' : 'Hidden' }}</span></td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.clients.edit', $client) }}" class="table-action" style="margin-right:.75rem;">Edit</a>
                        <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" style="display:inline;" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE') <button class="table-action-del">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:var(--ink3); padding:2.5rem;">No clients yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $clients->links() }}</div>
</div>
@endsection