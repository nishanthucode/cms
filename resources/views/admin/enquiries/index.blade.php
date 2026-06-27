@extends('admin.layouts.app')
@section('title','Enquiries') @section('page-title','Enquiries')
@section('header-actions')
<a href="{{ route('admin.enquiries.export') }}" class="btn-primary">↓ Export CSV</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div class="table-responsive">
        <table>
            <thead><tr><th>Name</th><th>Email / Phone</th><th>Service</th><th>Date & Time</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($enquiries as $e)
                <tr>
                    <td style="font-weight:600; color:var(--ink);">{{ $e->name }}</td>
                    <td>
                        <div>{{ $e->email }}</div>
                        <div style="font-size:.75rem; color:var(--ink3);">{{ $e->phone }}</div>
                    </td>
                    <td>{{ $e->service_interest ?? '—' }}</td>
                    <td style="font-size:.78rem;">{{ $e->created_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.enquiries.status', $e) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" style="padding:.3rem .6rem; font-size:.78rem; border-radius:20px; background:var(--bg2); border-color:var(--border2);">
                                @foreach(['new','read','replied','closed'] as $s)
                                <option value="{{ $s }}" {{ $e->status===$s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.enquiries.show', $e) }}" class="table-action">View →</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:var(--ink3); padding:2.5rem;">No enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $enquiries->links() }}</div>
</div>
@endsection