@extends('admin.layouts.app')
@section('title','Careers') @section('page-title','Job Listings')
@section('header-actions')
<a href="{{ route('admin.careers.create') }}" class="btn-primary">+ Add Job</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Job Title</th><th>Location</th><th>Experience</th><th>Applications</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($jobs as $job)
                <tr>
                    <td style="font-weight:600; color:var(--ink);">{{ $job->title }}</td>
                    <td>{{ $job->location }}</td>
                    <td>{{ $job->experience_required }}</td>
                    <td>
                        <a href="{{ route('admin.careers.applications', $job) }}" style="color:var(--accent); font-size:.82rem; font-weight:600; text-decoration:none;">
                            {{ $job->applications_count }} applicants →
                        </a>
                    </td>
                    <td><span class="badge {{ $job->is_active ? 'badge-green' : 'badge-gray' }}">{{ $job->is_active ? 'Active' : 'Closed' }}</span></td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.careers.edit', $job) }}" class="table-action" style="margin-right:.75rem;">Edit</a>
                        <form method="POST" action="{{ route('admin.careers.destroy', $job) }}" style="display:inline;" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE') <button class="table-action-del">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:var(--ink3); padding:2.5rem;">No job listings yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $jobs->links() }}</div>
</div>
@endsection