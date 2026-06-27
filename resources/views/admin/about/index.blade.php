@extends('admin.layouts.app')
@section('title', 'About Us')
@section('page-title', 'About Us Management')

@section('content')
<div style="display:grid; grid-template-columns:1fr 320px; gap:1.25rem; align-items:start;">

    {{-- ── Left: Main Form ───────────────────────────── --}}
    <div>
        <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">

                <p class="section-label">Hero Banner (Top of Page)</p>

                <div>
                    <label>Main Hero Title</label>
                    <textarea name="hero_title" rows="2"
                        style="width:100%; padding:.65rem 1rem; margin-top:.35rem; resize:vertical;">{{ old('hero_title', $about->hero_title ?? '') }}</textarea>
                </div>

                <div>
                    <label>Sub-heading / Description</label>
                    <textarea name="hero_description" rows="3"
                        style="width:100%; padding:.65rem 1rem; margin-top:.35rem; resize:vertical;">{{ old('hero_description', $about->hero_description ?? '') }}</textarea>
                </div><br>

                <p class="section-label">Company Info</p>

                <div>
                    <label>Company Description</label>
                    <textarea name="description" rows="6" required
                        style="width:100%; padding:.65rem 1rem; margin-top:.35rem; resize:vertical;">{{ old('description', $about->description ?? '') }}</textarea>
                </div>

                <div>
                    <label>Founder / Introduction</label>
                    <textarea name="founder_intro" rows="4"
                        style="width:100%; padding:.65rem 1rem; margin-top:.35rem; resize:vertical;">{{ old('founder_intro', $about->founder_intro ?? '') }}</textarea>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                    <div>
                        <label>Vision</label>
                        <textarea name="vision" rows="5"
                            style="width:100%; padding:.65rem 1rem; margin-top:.35rem; resize:vertical;">{{ old('vision', $about->vision ?? '') }}</textarea>
                        
                        <div style="margin-top: 1rem;">
                            <label>Vision Image</label>
                            <div id="vision-image-preview" style="margin:.5rem 0;">
                                @if(isset($about) && $about->vision_image_path)
                                <img src="{{ Storage::url($about->vision_image_path) }}" class="preview-item-existing"
                                     style="width:100px; height:70px; object-fit:cover; border-radius:6px; border:1px solid var(--border);">
                                @endif
                            </div>
                            <input type="file" name="vision_image" class="image-preview-input" data-target="vision-image-preview" accept="image/*"
                                   style="width:100%; padding:.55rem .9rem; margin-top:.35rem;">
                        </div>
                    </div>
                    <div>
                        <label>Mission</label>
                        <textarea name="mission" rows="5"
                            style="width:100%; padding:.65rem 1rem; margin-top:.35rem; resize:vertical;">{{ old('mission', $about->mission ?? '') }}</textarea>
                        
                        <div style="margin-top: 1rem;">
                            <label>Mission Image</label>
                            <div id="mission-image-preview" style="margin:.5rem 0;">
                                @if(isset($about) && $about->mission_image_path)
                                <img src="{{ Storage::url($about->mission_image_path) }}" class="preview-item-existing"
                                     style="width:100px; height:70px; object-fit:cover; border-radius:6px; border:1px solid var(--border);">
                                @endif
                            </div>
                            <input type="file" name="mission_image" class="image-preview-input" data-target="mission-image-preview" accept="image/*"
                                   style="width:100%; padding:.55rem .9rem; margin-top:.35rem;">
                        </div>
                    </div>
                </div>

                <div>
                    <label>Company Image </label>
                    <div id="company-image-preview" style="margin:.5rem 0;">
                        @if(isset($about) && $about->image_path)
                        <img src="{{ Storage::url($about->image_path) }}" class="preview-item-existing"
                             style="width:180px; height:120px; object-fit:cover; border-radius:10px; border:1px solid var(--border);">
                        @endif
                    </div>
                    <input type="file" name="image" class="image-preview-input" data-target="company-image-preview" accept="image/*"
                           style="width:100%; padding:.55rem .9rem; margin-top:.35rem;">
                </div>

                <div style="padding-top:.5rem;">
                    <button type="submit" class="btn-primary" style="padding:.65rem 1.75rem;">
                        💾 &nbsp;Save About Us
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- ── Right: Timeline ───────────────────────────── --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        {{-- Add Timeline Entry --}}
        <div class="card" style="padding:1.5rem;">
            <p class="section-label" style="margin-bottom:1rem;">Add Timeline Entry</p>
            <form method="POST" action="{{ route('admin.about.timeline.store') }}"
                  style="display:flex; flex-direction:column; gap:1rem;">
                @csrf
                <div>
                    <label>Year</label>
                    <input type="number" name="year" placeholder="2020"
                           min="1900" max="2099" required
                           style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
                </div>
                <div>
                    <label>Title</label>
                    <input type="text" name="title" required
                           style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
                </div>
                <div>
                    <label>Description</label>
                    <textarea name="description" rows="3"
                        style="width:100%; padding:.6rem .9rem; margin-top:.35rem; resize:vertical;"></textarea>
                </div>
                <button type="submit" class="btn-primary" style="width:100%; padding:.65rem;">
                    + Add Entry
                </button>
            </form>
        </div>

        {{-- Timeline List --}}
        <div class="card" style="padding:1.5rem;">
            <p class="section-label" style="margin-bottom:1rem;">Timeline Entries</p>

            @forelse($timelines as $tl)
            <div style="display:flex; align-items:flex-start; gap:.875rem; padding:.875rem 0;
                        border-bottom:1px solid var(--border);">

                {{-- Year badge --}}
                <span style="background:var(--purple-lt); color:var(--purple);
                             font-size:.72rem; font-weight:700;
                             padding:.3rem .6rem; border-radius:8px;
                             flex-shrink:0; line-height:1.3;">
                    {{ $tl->year }}
                </span>

                {{-- Content --}}
                <div style="flex:1; min-width:0;">
                    <p style="font-size:.85rem; font-weight:600; color:var(--ink);
                               overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                        {{ $tl->title }}
                    </p>
                    @if($tl->description)
                    <p style="font-size:.75rem; color:var(--ink3); margin-top:.2rem;
                               display:-webkit-box; -webkit-line-clamp:2;
                               -webkit-box-orient:vertical; overflow:hidden;">
                        {{ $tl->description }}
                    </p>
                    @endif
                </div>

                {{-- Delete --}}
                <form method="POST" action="{{ route('admin.about.timeline.destroy', $tl) }}"
                      onsubmit="return confirm('Delete this entry?')"
                      style="flex-shrink:0;">
                    @csrf @method('DELETE')
                    <button style="background:none; border:none; cursor:pointer;
                                   color:var(--ink3); font-size:.85rem; padding:.2rem .4rem;
                                   border-radius:6px; transition:all .15s; line-height:1;"
                            onmouseover="this.style.background='var(--red-lt)'; this.style.color='var(--red)';"
                            onmouseout="this.style.background='none'; this.style.color='var(--ink3)';">
                        ✕
                    </button>
                </form>
            </div>
            @empty
            <div style="text-align:center; padding:2rem 0; color:var(--ink3); font-size:.85rem;">
                No timeline entries yet.
            </div>
            @endforelse
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const previewInputs = document.querySelectorAll('.image-preview-input');
        
        previewInputs.forEach(input => {
            input.addEventListener('change', function() {
                const targetId = this.dataset.target;
                const container = document.getElementById(targetId);
                
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        // Hide existing image
                        container.querySelectorAll('.preview-item-existing').forEach(el => el.style.display = 'none');
                        
                        // Remove any previously added "new" previews
                        container.querySelectorAll('.preview-item-new').forEach(el => el.remove());
                        
                        // Create new image
                        const img = document.createElement('img');
                        img.className = 'preview-item-new';
                        img.src = e.target.result;
                        
                        // Match original styles based on target
                        if (targetId === 'company-image-preview') {
                            img.style.cssText = 'width:180px; height:120px; object-fit:cover; border-radius:10px; border:1px solid var(--border); animation: fadeIn .3s ease;';
                        } else {
                            img.style.cssText = 'width:100px; height:70px; object-fit:cover; border-radius:6px; border:1px solid var(--border); animation: fadeIn .3s ease;';
                        }
                        
                        container.appendChild(img);
                    }
                    
                    reader.readAsDataURL(this.files[0]);
                }
            });
        });
    });

    // Add fadeIn animation if not present
    if (!document.getElementById('fade-in-style')) {
        const style = document.createElement('style');
        style.id = 'fade-in-style';
        style.innerHTML = `@keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }`;
        document.head.appendChild(style);
    }
</script>
@endpush