@extends('layouts.app')
@section('title', $album->name . ' - Gallery')

@section('content')

{{-- ── ALBUM HEADER ── --}}
<div class="bg-gray-50 border-b border-gray-100 py-12 md:py-20 lg:py-24 relative overflow-hidden">
    {{-- Subtle backdrop image or pattern? --}}
    @if($images->first())
    <div class="absolute inset-0 opacity-5 pointer-events-none">
        <img src="{{ Storage::url($images->first()->image_path) }}" class="w-full h-full object-cover blur-2xl">
    </div>
    @endif

    <div class="max-w-[1400px] mx-auto px-6 relative z-10">
        <div class="reveal mb-8">
            <a href="{{ route('gallery') }}" class="group inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-emerald-600">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                Back to Collections
            </a>
        </div>

        <div class="reveal">
            <h1 class="text-3xl md:text-5xl lg:text-7xl font-black text-gray-900 leading-tight mb-4 lowercase italic font-serif">
                {{ $album->name }}
            </h1>
            <div class="flex items-center gap-4">
                <div class="h-px w-12 bg-emerald-500"></div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">
                    {{ $images->count() }} Captured Moments
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ── IMAGE GRID ── --}}
<div class="max-w-[1400px] mx-auto px-6 py-20 md:py-32">
    @if($images->isEmpty())
        <div class="text-center py-32 reveal">
            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-5xl italic text-gray-200">?</div>
            <h3 class="text-2xl font-black text-gray-900 mb-2">Album is Waiting</h3>
            <p class="text-gray-500 font-medium italic">Photos will appear here once they're ready.</p>
        </div>
    @else
        <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
            @foreach($images as $image)
                <div class="reveal break-inside-avoid">
                    <div class="group relative bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-700 cursor-zoom-in"
                         onclick="openLightbox('{{ Storage::url($image->image_path) }}', '{{ $image->caption ?? $album->name }}')">
                        
                        <div class="overflow-hidden">
                            <img src="{{ Storage::url($image->image_path) }}" 
                                 alt="{{ $image->caption ?? $album->name }}" 
                                 class="w-full h-auto object-cover group-hover:scale-110 transition-transform duration-1000">
                        </div>

                        {{-- Subtle overlay --}}
                        <div class="absolute inset-0 bg-emerald-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-8">
                            <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                @if($image->caption)
                                    <p class="text-white font-black text-sm uppercase tracking-wide leading-tight">{{ $image->caption }}</p>
                                @else
                                    <p class="text-white font-black text-[10px] uppercase tracking-[0.2em] opacity-80">Full View</p>
                                @endif
                            </div>
                        </div>

                        {{-- Action icon --}}
                        <div class="absolute top-6 right-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center text-white scale-90 group-hover:scale-100 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- ── MODERN LIGHTBOX MODAL ── --}}
<div id="lightbox" class="hidden fixed inset-0 bg-black/98 z-[1000] flex-col items-center justify-center p-4 md:p-12 transition-all duration-500 opacity-0" 
     style="backdrop-filter: blur(20px);">
    
    {{-- Controls --}}
    <div class="absolute top-0 inset-x-0 p-8 flex items-center justify-between z-50">
        <div id="lightbox-counter" class="text-[10px] font-black text-white/40 uppercase tracking-[0.4em]">
            Gallery View
        </div>
        <button onclick="closeLightbox()" class="w-12 h-12 rounded-full border border-white/10 text-white/50 hover:text-white hover:border-white/30 transition-all flex items-center justify-center bg-white/5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <div class="relative w-full h-full flex flex-col items-center justify-center">
        <div class="max-w-[1200px] max-h-[85vh] w-full h-full flex items-center justify-center">
            <img id="lightbox-img" src="" class="max-w-full max-h-full object-contain shadow-[0_0_100px_rgba(0,0,0,0.5)] rounded-lg transition-all duration-500 scale-95">
        </div>
        
        <div class="mt-8 text-center max-w-2xl px-6">
            <div id="lightbox-caption" class="text-white font-black text-xl md:text-2xl tracking-tight leading-tight mb-2"></div>
            <div class="h-1 w-12 bg-emerald-500 mx-auto"></div>
        </div>
    </div>
</div>

<script>
    function openLightbox(src, caption) {
        const lightbox = document.getElementById('lightbox');
        const img = document.getElementById('lightbox-img');
        const cap = document.getElementById('lightbox-caption');
        
        img.src = src;
        cap.textContent = caption;
        
        lightbox.classList.remove('hidden');
        lightbox.style.display = 'flex';
        
        // Trigger animations
        setTimeout(() => {
            lightbox.classList.add('opacity-100');
            img.classList.remove('scale-95');
            img.classList.add('scale-100');
        }, 10);
        
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        const img = document.getElementById('lightbox-img');
        
        lightbox.classList.remove('opacity-100');
        img.classList.remove('scale-100');
        img.classList.add('scale-95');
        
        setTimeout(() => {
            lightbox.style.display = 'none';
            lightbox.classList.add('hidden');
        }, 500);
        
        document.body.style.overflow = 'auto';
    }

    // Close on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeLightbox();
    });

    // Close on background click
    document.getElementById('lightbox').addEventListener('click', (e) => {
        if (e.target.id === 'lightbox' || e.target.closest('.flex-col')) {
             if (e.target.id === 'lightbox') closeLightbox();
        }
    });
</script>

<style>
/* Custom masonry layout improvements if columns is not enough */
@media (min-width: 768px) {
    .columns-2 { column-count: 2; }
}
@media (min-width: 1024px) {
    .columns-3 { column-count: 3; }
}
</style>

@endsection
