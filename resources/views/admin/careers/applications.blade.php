@extends('admin.layouts.app')
@section('title','Applications') @section('page-title','Applications — ' . $career->title)
@section('header-actions')
<a href="{{ route('admin.careers.index') }}" class="btn-ghost">← Back to Jobs</a>
@endsection
@section('content')
<div class="card" style="overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>Applicant</th><th>Contact</th><th>Resume</th><th>Applied</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td>
                        <p style="font-weight:600; color:var(--ink);">{{ $app->applicant_name }}</p>
                        @if($app->cover_letter)<p style="font-size:.73rem; color:var(--ink3); max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $app->cover_letter }}</p>@endif
                    </td>
                    <td>
                        <div>{{ $app->email }}</div>
                        <div style="font-size:.75rem; color:var(--ink3);">{{ $app->phone }}</div>
                    </td>
                    <td><a href="{{ Storage::url($app->resume_path) }}" target="_blank" class="table-action">↓ Download</a></td>
                    <td style="font-size:.78rem;">{{ $app->created_at->format('d M Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.applications.status', $app) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" style="padding:.35rem .6rem; font-size:.78rem; border-radius:20px; background:var(--bg2); border-color:var(--border2);">
                                @foreach(['new','reviewed','shortlisted','rejected'] as $s)
                                <option value="{{ $s }}" {{ $app->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td style="text-align:right;">
                        <form method="POST" action="{{ route('admin.careers.destroy', $app) }}" style="display:inline;" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE') <button class="table-action-del">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; color:var(--ink3); padding:2.5rem;">No applications yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:.75rem 1.25rem; border-top:1px solid var(--border);">{{ $applications->links() }}</div>
</div>
@endsection