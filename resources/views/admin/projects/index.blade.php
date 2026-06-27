@extends('admin.layouts.app')
@section('title','Projects') @section('page-title','Projects')
@section('header-actions')
<a href="{{ route('admin.projects.create') }}" class="btn-primary">+ Add Project</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Title</th><th>Category</th><th>Location</th><th>Completed</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td style="font-weight:600; color:var(--ink);">{{ $project->title }}</td>
                    <td>{{ $project->category->name ?? '—' }}</td>
                    <td>{{ $project->location ?? '—' }}</td>
                    <td style="font-size:.78rem;">{{ $project->completion_date?->format('M Y') ?? '—' }}</td>
                    <td><span class="badge {{ $project->is_active ? 'badge-green' : 'badge-gray' }}">{{ $project->is_active ? 'Active' : 'Hidden' }}</span></td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="table-action" style="margin-right:.75rem;">Edit</a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" style="display:inline;" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE') <button class="table-action-del">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:var(--ink3); padding:2.5rem;">No projects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $projects->links() }}</div>
</div>
@endsection