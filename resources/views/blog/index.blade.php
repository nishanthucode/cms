@extends('layouts.app')
@section('title', 'Insights & Updates')

@section('content')

{{-- ── HERO SECTION ── --}}
<div class="relative overflow-hidden bg-gradient-to-br from-[#013912] via-[#004d26] to-[#1dbf73] py-20 md:py-28">
    {{-- Decorative elements --}}
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-80 h-80 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-64 h-64 bg-emerald-400/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-6 relative z-10 text-center md:text-left">
        <div class="max-w-3xl reveal">
            <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-white/90 text-[10px] font-black tracking-[0.2em] uppercase mb-6 border border-white/20">
                Company Blog
            </span>
            <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-6">
                Insights, Stories & <span class="text-emerald-300">Innovations.</span>
            </h1>
            <p class="text-lg md:text-xl text-white/80 leading-relaxed font-medium">
                Stay updated with the latest trends, deep-dives into our projects, and expert advice from our dedicated team.
            </p>
        </div>
    </div>
</div>

<div class="max-w-[1400px] mx-auto px-6 py-20 md:py-24">
    
    @php $featuredPost = $posts->first(); $otherPosts = $posts->skip(1); @endphp

    {{-- ── FEATURED POST ── --}}
    @if($featuredPost && $posts->currentPage() == 1)
    <div class="mb-20 reveal">
        <a href="{{ route('blog.show', $featuredPost->slug) }}" class="group block relative bg-white border border-gray-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                <div class="aspect-video lg:aspect-auto overflow-hidden">
                    @if($featuredPost->featured_image)
                    <img src="{{ Storage::url($featuredPost->featured_image) }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    @else
                    <div class="w-full h-full bg-emerald-50 flex items-center justify-center text-7xl">📝</div>
                    @endif
                </div>
                <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center">
                    <div class="flex items-center gap-3 mb-6">
                        @if($featuredPost->category)
                        <span class="px-4 py-1.5 bg-emerald-100 text-emerald-700 text-[11px] font-black uppercase tracking-widest rounded-full">
                            {{ $featuredPost->category->name }}
                        </span>
                        @endif
                        <span class="text-gray-400 text-xs font-black uppercase tracking-wider">Featured Post</span>
                    </div>
                    <h2 class="text-2xl md:text-4xl font-black text-gray-900 group-hover:text-emerald-600 transition-colors mb-6 leading-tight">
                        {{ $featuredPost->title }}
                    </h2>
                    <p class="text-gray-500 text-lg leading-relaxed font-medium mb-8">
                        {{ Str::limit(strip_tags($featuredPost->body), 180) }}
                    </p>
                    <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 font-black text-xs border border-emerald-100">
                                {{ substr(config('app.name'), 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-900 uppercase tracking-wide">{{ config('app.name') }} Team</p>
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">{{ $featuredPost->published_at ? $featuredPost->published_at->format('M d, Y') : '' }}</p>
                            </div>
                        </div>
                        <span class="text-emerald-500 font-black text-sm group-hover:translate-x-2 transition-transform">READ FULL STORY →</span>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endif

    {{-- ── POSTS GRID ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse(($posts->currentPage() == 1 ? $otherPosts : $posts) as $post)
        <article class="reveal group h-full">
            <a href="{{ route('blog.show', $post->slug) }}" class="flex flex-col h-full bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300">
                <div class="aspect-[16/10] overflow-hidden relative">
                    @if($post->featured_image)
                    <img src="{{ Storage::url($post->featured_image) }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                    <div class="w-full h-full bg-emerald-50 flex items-center justify-center text-5xl">📝</div>
                    @endif
                    
                    @if($post->category)
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-emerald-700 text-[10px] font-black uppercase tracking-widest rounded-lg shadow-sm">
                            {{ $post->category->name }}
                        </span>
                    </div>
                    @endif
                </div>
                
                <div class="p-6 md:p-8 flex flex-col flex-1">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-4">
                        {{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}
                    </p>
                    <h3 class="text-xl md:text-2xl font-black text-gray-900 group-hover:text-emerald-600 transition-colors mb-4 leading-snug">
                        {{ $post->title }}
                    </h3>
                    <p class="text-gray-500 font-medium leading-relaxed text-sm mb-8 flex-1">
                        {{ Str::limit(strip_tags($post->body), 110) }}
                    </p>
                    <div class="flex items-center justify-between pt-6 border-t border-gray-50">
                        <span class="text-xs font-black text-gray-900 uppercase tracking-widest">Read Article</span>
                        <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>
            </a>
        </article>
        @empty
        <div class="col-span-full py-24 text-center reveal">
            <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-6 text-5xl">📝</div>
            <h3 class="text-2xl font-black text-gray-900 mb-2">Workspace Quiet</h3>
            <p class="text-gray-500 font-medium">We're sharpening our pencils. Check back soon for new articles!</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($posts->hasPages())
    <div class="mt-20 flex justify-center reveal">
        {{ $posts->links() }}
    </div>
    @endif
</div>

@endsection
