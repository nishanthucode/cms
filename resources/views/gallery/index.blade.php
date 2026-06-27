@extends('layouts.app')
@section('title', 'Visual Gallery')

@section('content')

{{-- ── HERO SECTION ── --}}
<div class="relative overflow-hidden bg-gradient-to-br from-[#013912] via-[#004d26] to-[#1dbf73] py-20 md:py-28">
    {{-- Decorative Background Glow --}}
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-green-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-6 relative z-10 text-center md:text-left">
        <div class="max-w-3xl reveal">
            <span class="inline-block px-3 py-1 rounded-sm bg-white/10 text-white/90 text-[10px] font-black tracking-[0.3em] uppercase mb-6 border border-white/20">
                Visual Portfolio
            </span>
            <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-6">
                Capturing <span class="text-emerald-300 italic font-serif lowercase">moments</span>, 
                <br class="hidden md:block">Sharing <span class="text-emerald-300">Stories.</span>
            </h1>
            <p class="text-lg md:text-xl text-white/80 leading-relaxed font-medium">
                Explore our journey through a curated collection of images. Every album tells a unique story of our projects, team, and success.
            </p>
        </div>
    </div>
</div>

{{-- ── ALBUM GRID ── --}}
<div class="max-w-[1400px] mx-auto px-6 py-20 md:py-32">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-14">
        @forelse($albums as $album)
        <article class="reveal h-full">
            <a href="{{ route('gallery.show', $album->slug) }}" class="group block h-full">
                <div class="relative aspect-[4/5] overflow-hidden rounded-3xl bg-gray-100 shadow-lg group-hover:shadow-2xl transition-all duration-700">
                    @if($album->images->first())
                    <img src="{{ Storage::url($album->images->first()->image_path) }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-7xl text-gray-200">🖼</div>
                    @endif
                    
                    {{-- Overlay metadata --}}
                    <div class="absolute inset-x-0 bottom-0 p-8 pt-20 bg-gradient-to-t from-black/90 via-black/40 to-transparent">
                        <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mb-2 block">
                                {{ $album->images_count }} PHOTOS
                            </span>
                            <h3 class="text-2xl font-black text-white leading-tight mb-4">
                                {{ $album->name }}
                            </h3>
                            <div class="h-1 w-0 group-hover:w-16 bg-emerald-500 transition-all duration-500 delay-100"></div>
                        </div>
                    </div>

                    {{-- Hover action button --}}
                    <div class="absolute top-6 right-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>
            </a>
        </article>
        @empty
        <div class="col-span-full py-32 text-center reveal">
            <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-8 text-6xl shadow-inner italic text-emerald-200">G</div>
            <h3 class="text-3xl font-black text-gray-900 mb-3 uppercase tracking-tight">Gallery Empty</h3>
            <p class="text-gray-500 font-medium max-w-sm mx-auto">We're currently developing our visual stories. Our next collection is arriving soon.</p>
        </div>
        @endforelse
    </div>
</div>

@endsection
