@extends('admin.layouts.app')
@section('title', isset($testimonial) ? 'Edit Testimonial' : 'Add Testimonial')
@section('page-title', isset($testimonial) ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
<form method="POST" action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data">
    @csrf @if(isset($testimonial)) @method('PUT') @endif

    <div style="display:grid; grid-template-columns:1fr 300px; gap:1.25rem; align-items:start;">

        {{-- Main --}}
        <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
            <p class="section-label">Testimonial Details</p>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                <div>
                    <label>Client Name *</label>
                    <input type="text" name="client_name"
                           value="{{ old('client_name', $testimonial->client_name ?? '') }}" required>
                    @error('client_name')
                    <p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label>Company Name</label>
                    <input type="text" name="company_name"
                           value="{{ old('company_name', $testimonial->company_name ?? '') }}">
                </div>
            </div>

            <div>
                <label>Review *</label>
                <textarea name="review" rows="6" required
                    style="resize:vertical;">{{ old('review', $testimonial->review ?? '') }}</textarea>
                @error('review')
                <p style="color:var(--red); font-size:.75rem; margin-top:.3rem;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label>Star Rating *</label>
                <div style="display:flex; align-items:center; gap:1.25rem; margin-top:.5rem; flex-wrap:wrap;">
                    @for($i = 1; $i <= 5; $i++)
                    <label style="display:flex; align-items:center; gap:.4rem; cursor:pointer;
                                  text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                        <input type="radio" name="rating" value="{{ $i }}"
                               {{ old('rating', $testimonial->rating ?? 5) == $i ? 'checked' : '' }}
                               style="width:15px; height:15px;">
                        <span style="color:#f59e0b; font-size:.95rem;">{{ str_repeat('★', $i) }}</span>
                    </label>
                    @endfor
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                <p class="section-label">Client Photo</p>
                @if(isset($testimonial) && $testimonial->photo_path)
                <img src="{{ Storage::url($testimonial->photo_path) }}"
                     style="width:72px; height:72px; border-radius:50%; object-fit:cover; border:2px solid var(--purple-mid);">
                @endif
                <input type="file" name="photo" accept="image/*">
                <p style="font-size:.72rem; color:var(--ink3);">Square image recommended</p>
            </div>

            <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
                <p class="section-label">Visibility</p>

                <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                    <input type="checkbox" name="is_approved" value="1"
                           {{ old('is_approved', $testimonial->is_approved ?? false) ? 'checked' : '' }}
                           style="width:16px; height:16px; flex-shrink:0;">
                    Approved (visible on site)
                </label>

                <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                    {{ isset($testimonial) ? 'Update Testimonial' : 'Add Testimonial' }}
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn-ghost" style="width:100%; text-align:center; padding:.6rem;">
                    Cancel
                </a>
            </div>
        </div>
    </div>
</form>
@endsection
