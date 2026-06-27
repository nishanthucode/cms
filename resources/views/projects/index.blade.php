@extends('layouts.app')
@section('title', 'Projects')

@section('content')
<main class="min-h-screen bg-slate-50 overflow-hidden">
    {{-- High-Impact Hero Section --}}
    <section class="relative pt-28 pb-24 md:pt-36 md:pb-28 overflow-hidden" style="background: linear-gradient(135deg, #004d26 0%, #1dbf73 100%);">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" 
                 style="background-image: radial-gradient(#1dbf73 0.5px, transparent 0.5px); background-size: 24px 24px;"></div>
        </div>
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-96 h-96 bg-emerald-500/20 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 w-[500px] h-[500px] bg-blue-600/10 blur-[130px] rounded-full"></div>

        <div class="relative max-w-7xl mx-auto px-6 text-center reveal is-visible">
            <!-- <span class="inline-block py-1.5 px-4 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold uppercase tracking-wider mb-6">
                Our Portfolio
            </span> -->
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-black text-white mb-8 tracking-tight leading-tight">
                Shaping the Future <br class="hidden md:block"> of <span class="text-emerald-400">Construction</span>
            </h1>
            <p class="max-w-2xl mx-auto text-slate-400 text-lg md:text-xl leading-relaxed">
                Explore our diverse portfolio of projects ranging from luxury residential complexes to industrial scale infrastructure developments.
            </p>
        </div>
    </section>

    {{-- Filter & Content Section --}}
    <section class="relative z-10 max-w-7xl mx-auto px-6 pb-6 md:pb-24 pt-12">
        
        {{-- Category Filters --}}
        @if($categories->count() > 0)
        <div class="flex flex-wrap justify-center gap-3 mb-10 reveal is-visible" style="animation-delay: 0.2s;">
            <button data-filter="all" 
                    class="project-filter-btn group relative px-6 py-3 rounded-xl bg-white text-slate-600 font-bold text-sm shadow-xl active transition-all hover:scale-105">
                All Projects
                <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-0 h-1 bg-emerald-500 rounded-full transition-all group-[.active]:w-1/2"></span>
            </button>
            @foreach($categories as $cat)
            <button data-filter="{{ $cat->slug }}" 
                    class="project-filter-btn group relative px-6 py-3 rounded-xl bg-white text-slate-600 font-bold text-sm shadow-xl transition-all hover:scale-105">
                {{ $cat->name }}
                <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-0 h-1 bg-emerald-500 rounded-full transition-all group-[.active]:w-1/2"></span>
            </button>
            @endforeach
        </div>
        @endif

        {{-- Projects Grid --}}
        <div id="project-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($projects as $project)
            <div class="project-card group reveal h-full" data-category="{{ $project->category?->slug ?? 'uncategorized' }}">
                <div class="relative bg-white rounded-[2rem] overflow-hidden shadow-2xl shadow-slate-200/50 border border-slate-100 flex flex-col h-full card-hover">
                    
                    {{-- Image Wrapper --}}
                    <div class="relative aspect-[4/3] overflow-hidden image-zoom-hover">
                        @if($project->images->count() > 0)
                        <img src="{{ Storage::url($project->images->first()->image_path) }}" 
                             alt="{{ $project->title }}" 
                             class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full bg-slate-100 flex items-center justify-center text-5xl opacity-40">
                            🏗️
                        </div>
                        @endif

                        {{-- Hover Overlay --}}
                        <!-- <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </div>
                        </div> -->

                        {{-- Floating Category --}}
                        @if($project->category)
                        <div class="absolute top-6 left-6 py-2 px-4 rounded-full bg-white/90 backdrop-blur-md shadow-lg border border-white font-bold text-[10px] uppercase tracking-widest text-emerald-600">
                            {{ $project->category->name }}
                        </div>
                        @endif
                    </div>

                    {{-- Card Body --}}
                    <div class="p-7 flex flex-col flex-1">
                        @if($project->location || $project->completion_date)
                        <div class="flex items-center gap-2 mb-3">
                            @if($project->location)
                            <div class="flex items-center gap-1.5 text-slate-400 text-[11px] font-semibold">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                                {{ $project->location }}
                            </div>
                            @endif

                            @if($project->location && $project->completion_date)
                            <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                            @endif

                            @if($project->completion_date)
                            <div class="text-slate-400 text-[11px] font-semibold uppercase tracking-wider">
                                {{ $project->completion_date->format('Y') }}
                            </div>
                            @endif
                        </div>
                        @endif

                        <h3 class="text-2xl font-bold text-slate-800 mb-3 leading-tight group-hover:text-emerald-600 transition-colors">
                            {{ $project->title }}
                        </h3>

                        <p class="text-slate-500 text-sm leading-relaxed mb-6">
                            {!! nl2br(e($project->description)) !!}
                        </p>

                        <!-- <div class="mt-auto pt-4 border-t border-slate-50 flex items-center justify-end">
                            <div class="h-1.5 w-1.5 rounded-full bg-emerald-500 opacity-50"></div>
                        </div> -->
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-32 text-center bg-white rounded-[2rem] shadow-xl border border-slate-100 reveal is-visible">
                <div class="text-6xl mb-6 opacity-20">🏗️</div>
                <h3 class="text-2xl font-bold text-slate-400 mb-2 mt-4">Working on something big...</h3>
                <p class="text-slate-400 text-sm italic">Our latest projects are coming soon to this gallery.</p>
            </div>
            @endforelse
        </div>
    </section>
</main>

@push('styles')
<style>
    .project-filter-btn.active {
        @apply bg-emerald-500 text-white !important;
    }
    .project-filter-btn.active span {
        @apply hidden !important;
    }
    
    .project-card {
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .project-card.is-filtered {
        opacity: 0;
        transform: scale(0.9);
        display: none;
    }

    @keyframes fadeInSlide {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .project-card.reveal {
        animation: fadeInSlide 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }
    
    /* Reveal engine already in app.blade.php but I'll ensure cards show up */
    .project-card:nth-child(2) { animation-delay: 0.1s; }
    .project-card:nth-child(3) { animation-delay: 0.2s; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.project-filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active state
            filterButtons.forEach(b => b.classList.remove('active', 'bg-emerald-500', 'text-white'));
            btn.classList.add('active', 'bg-emerald-500', 'text-white');

            const filter = btn.dataset.filter;

            // Apply filter
            projectCards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (filter === 'all' || cardCat === filter) {
                    card.style.display = 'block';
                    // Optional: add a small delay for staggered reappearance
                    setTimeout(() => {
                        card.classList.remove('is-filtered');
                    }, 50);
                } else {
                    card.classList.add('is-filtered');
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 400); // Wait for transition out
                }
            });
        });
    });

    // Ensure first button is active
    if(filterButtons.length > 0) {
        filterButtons[0].classList.add('active', 'bg-emerald-500', 'text-white');
    }
});
</script>
@endpush

@endsection
