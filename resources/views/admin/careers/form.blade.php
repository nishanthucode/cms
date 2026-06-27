@extends('admin.layouts.app')
@section('title', isset($job) ? 'Edit Job' : 'New Job Listing')
@section('page-title', isset($job) ? 'Edit Job Listing' : 'New Job Listing')

@section('content')
<form method="POST" action="{{ isset($job) ? route('admin.careers.update', $job) : route('admin.careers.store') }}">
    @csrf @if(isset($job)) @method('PUT') @endif

    <div style="display:grid; grid-template-columns:1fr 300px; gap:1.25rem; align-items:start;">

        {{-- Main --}}
        <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
            <p class="section-label">Job Details</p>

            <div>
                <label>Job Title *</label>
                <input type="text" name="title" value="{{ old('title', $job->title ?? '') }}"
                       placeholder="e.g. Senior Developer" required>
                @error('title')
                <p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                <div>
                    <label>Location *</label>
                    <input type="text" name="location"
                           value="{{ old('location', $job->location ?? '') }}"
                           placeholder="e.g. Mumbai, Remote" required>
                </div>
                <div>
                    <label>Experience Required *</label>
                    <input type="text" name="experience_required"
                           value="{{ old('experience_required', $job->experience_required ?? '') }}"
                           placeholder="e.g. 2-3 years" required>
                </div>
            </div>

            <div>
                <label>Job Description *</label>
                <textarea name="description" rows="14" required
                    style="resize:vertical; line-height:1.7;">{{ old('description', $job->description ?? '') }}</textarea>
                <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">Describe the role, responsibilities and requirements</p>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
            <p class="section-label">Options</p>

            <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $job->is_active ?? true) ? 'checked' : '' }}
                       style="width:16px; height:16px; flex-shrink:0;">
                Active (accepting applications)
            </label>

            <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                {{ isset($job) ? 'Update Job' : 'Post Job' }}
            </button>

            @if(isset($job))
            <a href="{{ route('admin.careers.applications', $job) }}"
               style="display:flex; align-items:center; justify-content:center; gap:.5rem;
                      padding:.65rem; border-radius:10px; border:1.5px solid var(--purple-mid);
                      background:var(--purple-lt); color:var(--purple); font-size:.82rem; font-weight:600;
                      text-decoration:none; transition:all .18s;"
               onmouseover="this.style.background='var(--purple)'; this.style.color='#fff';"
               onmouseout="this.style.background='var(--purple-lt)'; this.style.color='var(--purple)';">
                👥 View Applications ({{ $job->applications_count ?? 0 }})
            </a>
            @endif

            <a href="{{ route('admin.careers.index') }}" class="btn-ghost" style="width:100%; text-align:center; padding:.6rem;">
                Cancel
            </a>
        </div>
    </div>
</form>
@endsection
