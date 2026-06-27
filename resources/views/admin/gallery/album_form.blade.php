@extends('admin.layouts.app')
@section('title', 'Create Album')
@section('page-title', 'Create Gallery Album')

@section('content')
    <div style="max-width:540px;">
        <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.5rem;">

            <div>
                <p class="section-label">New Album</p>
                <p style="font-size:.82rem; color:var(--ink3); margin-top:.3rem;">
                    Create an album to organise your gallery images.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.gallery.album.store') }}"
                style="display:flex; flex-direction:column; gap:1.25rem;">
                @csrf

                <div>
                    <label>Album Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Office Photos, Events 2024"
                        style="margin-top:.4rem;" required>
                    @error('name')
                        <p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display:flex; gap:.875rem; padding-top:.25rem;">
                    <button type="submit" class="btn-primary" style="padding:.65rem 1.75rem;">
                        + Create Album
                    </button>
                    <a href="{{ route('admin.gallery.index') }}" class="btn-ghost" style="padding:.6rem 1.25rem;">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
@endsection