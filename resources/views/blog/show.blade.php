@extends('layouts.app')
@section('title', $post->title)

@section('content')

{{-- ── ARTICLE HEADER ── --}}
<div class="bg-gray-50/50 border-b border-gray-100 py-12 md:py-20">
    <div class="max-w-[800px] mx-auto px-6">
        <nav class="flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-[#1dbf73] mb-8 reveal">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            <span class="text-gray-300">/</span>
            <a href="{{ route('blog.index') }}" class="hover:underline">Blog</a>
        </nav>

        <div class="reveal">
            @if($post->category)
            <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-[0.1em] rounded-md mb-6">
                {{ $post->category->name }}
            </span>
            @endif

            <h1 class="text-3xl md:text-5xl font-black text-gray-900 leading-[1.1] mb-8">
                {{ $post->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-6 pt-8 border-t border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 font-black text-xs border border-emerald-100">
                        {{ substr(config('app.name'), 0, 1) }}
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">Published By</p>
                        <p class="text-xs font-black text-gray-900 uppercase">{{ config('app.name') }} Team</p>
                    </div>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">Date</p>
                    <p class="text-xs font-black text-gray-900 uppercase">
                        {{ $post->published_at ? $post->published_at->format('F d, Y') : '' }}
                    </p>
                </div>
                @if($post->tags->count())
                <div class="hidden sm:block">
                    <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest mb-1.5">Tagged</p>
                    <div class="flex gap-2">
                        @foreach($post->tags as $tag)
                        <span class="text-[9px] font-black text-emerald-600 uppercase">#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ── MAIN CONTENT ── --}}
<div class="py-12 md:py-20 lg:py-24">
    <div class="max-w-[800px] mx-auto px-6">
        @if($post->featured_image)
        <div class="mb-12 md:mb-16 reveal">
            <div class="rounded-3xl overflow-hidden shadow-2xl">
                <img src="{{ Storage::url($post->featured_image) }}" 
                     alt="{{ $post->title }}" 
                     class="w-full object-cover">
            </div>
        </div>
        @endif

        <article class="reveal prose prose-emerald prose-lg max-w-none text-gray-700 leading-[1.8] font-medium blog-content">
            {!! $post->body !!}
        </article>

        {{-- Share or Bottom Meta --}}
        <div class="mt-16 pt-10 border-t border-gray-100 flex flex-wrap items-center justify-between gap-6 reveal">
            <div class="flex items-center gap-2">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Share this story:</span>
                <div class="flex gap-3">
                    <button class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 hover:bg-emerald-50 hover:text-emerald-600 transition-all flex items-center justify-center">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 hover:bg-emerald-50 hover:text-emerald-600 transition-all flex items-center justify-center">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.14 0-3.583-.012-4.849-.07-3.252-.148-4.771-1.691-4.919-4.919-.058-1.265-.069-1.646-.069-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-full bg-gray-50 text-gray-400 hover:bg-emerald-50 hover:text-emerald-600 transition-all flex items-center justify-center">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.059 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg>
                    </button>
                </div>
            </div>

            @if($post->tags->count())
            <div class="flex flex-wrap gap-2 sm:hidden">
                @foreach($post->tags as $tag)
                <span class="px-3 py-1 bg-gray-50 text-gray-500 text-[10px] font-black uppercase tracking-widest rounded-md border border-gray-100">
                    #{{ $tag->name }}
                </span>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ── RECENT ARTICLES ── --}}
@if($recent->count())
<div class="bg-gray-50/80 py-20 lg:py-28 border-t border-gray-200">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="flex items-center justify-between mb-12 reveal">
            <div>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-[#1dbf73] mb-2 block">Keep Exploring</span>
                <h3 class="text-3xl font-black text-gray-900 uppercase tracking-tight">More Articles</h3>
            </div>
            <a href="{{ route('blog.index') }}" class="text-sm font-black text-gray-900 border-b-2 border-emerald-500 hover:text-emerald-600 transition-colors uppercase tracking-widest">
                View All Posts
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($recent as $r)
            <a href="{{ route('blog.show', $r->slug) }}" class="group block relative h-full reveal">
                <div class="h-full bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-[16/9] overflow-hidden">
                        @if($r->featured_image)
                        <img src="{{ Storage::url($r->featured_image) }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                        <div class="w-full h-full bg-emerald-50 flex items-center justify-center text-4xl text-emerald-100 italic">📝</div>
                        @endif
                    </div>
                    <div class="p-6">
                        <p class="text-[9px] text-emerald-500 font-black uppercase tracking-widest mb-3">
                            {{ $r->published_at ? $r->published_at->format('M d, Y') : '' }}
                        </p>
                        <h4 class="text-xl font-black text-gray-900 group-hover:text-emerald-600 transition-colors leading-snug">
                            {{ Str::limit($r->title, 60) }}
                        </h4>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

<style>
/* Custom styling for blog body content */
.blog-content h2, .blog-content h3 { color: #111827; font-weight: 800; margin-top: 2.5rem; margin-bottom: 1.25rem; line-height: 1.2; text-transform: uppercase; letter-spacing: -0.01em; }
.blog-content h2 { font-size: 1.875rem; }
.blog-content h3 { font-size: 1.5rem; }
.blog-content p { margin-bottom: 1.875rem; }
.blog-content blockquote { border-left: 4px solid #10b981; padding-left: 1.5rem; font-style: italic; color: #374151; font-size: 1.25rem; margin: 2.5rem 0; font-weight: 600; line-height: 1.6; }
.blog-content ul { list-style: disc; margin-bottom: 2rem; padding-left: 1.5rem; }
.blog-content ol { list-style: decimal; margin-bottom: 2rem; padding-left: 1.5rem; }
.blog-content li { margin-bottom: 0.75rem; }
.blog-content a { color: #10b981; font-weight: 800; text-decoration: underline; text-underline-offset: 4px; }
.blog-content img { border-radius: 1rem; margin: 3rem 0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; }
</style>

@endsection
