@extends('layouts.app')
@section('title', 'Home')

@section('content')
@php
    $slide = $sliders->first();
    $heroSlides = $sliders->values();
    $servicePalette = ['#013912', '#005f3c', '#0f766e', '#7c2d12', '#1f2937', '#7f1d1d', '#1d4ed8', '#3b0764'];
    $mobileHeroTitle = $heroSlides->first()?->title;
    $mobileQuickLinks = $heroNavItems->values();
    $mobileQuickLinksRemaining = max($mobileQuickLinks->count() - 6, 0);
@endphp

<section class="mobile-home-shell" aria-label="Mobile homepage intro">
    {{-- Separate White Search Bar Section --}}
    <!-- <div class="mobile-home-search-container">
        <form method="GET" action="{{ route('services') }}" class="mobile-home-search">
            <div class="mobile-home-search-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search services"
                aria-label="Search services">
            <button type="submit" class="hidden" aria-label="Search"></button>
        </form>
    </div> -->

    <div class="mobile-home-hero-container">
        <div class="mobile-home-hero-slider hide-scrollbar" id="mobile-hero-slider">
            @foreach($heroSlides as $heroSlide)
                <div class="mobile-home-hero-slide" style="background-image: url('{{ Storage::url($heroSlide->image_path) }}');">
                    <div class="mobile-home-hero-overlay"></div>
                    <div class="mobile-home-hero-content">
                        @if($heroSlide->title)
                            <h1 class="mobile-home-title">{{ Str::limit($heroSlide->title, 56) }}</h1>
                        @endif
                        @if($heroSlide->subtitle)
                            <p class="mobile-home-subtitle">{{ Str::limit($heroSlide->subtitle, 80) }}</p>
                        @endif
                        @if($heroSlide->button_text && $heroSlide->button_link)
                            <a href="{{ $heroSlide->button_link }}" class="mobile-home-cta">
                                {{ $heroSlide->button_text }}
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @if($heroSlides->count() > 1)
            <div class="mobile-hero-dots">
                @foreach($heroSlides as $index => $heroSlide)
                    <span class="mobile-hero-dot {{ $loop->first ? 'is-active' : '' }}" data-index="{{ $index }}"></span>
                @endforeach
            </div>
        @endif
    </div>

    <div class="mobile-home-links-wrap">
        <div class="mobile-home-links-grid" id="mobile-home-links-grid">
            @forelse($mobileQuickLinks as $index => $item)
                <a href="{{ $item->url }}" class="mobile-home-link {{ $index >= 6 ? 'mobile-home-link-extra' : '' }}" @if($item->open_in_new_tab) target="_blank"
                rel="noopener" @endif>
                    @if($item->icon_path)
                        <img src="{{ Storage::url($item->icon_path) }}" alt="{{ $item->label }}"
                            class="mobile-home-link-icon-img">
                    @else
                        <span class="mobile-home-link-icon"
                            aria-hidden="true">{!! $heroNavIcons[$item->icon_key] ?? '' !!}</span>
                    @endif
                    <span class="mobile-home-link-label">{{ $item->label }}</span>
                </a>
            @empty
                @foreach($services->take(6) as $service)
                    <a href="{{ route('services') }}" class="mobile-home-link">
                        <span class="mobile-home-link-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M4 6h16M4 12h16M4 18h16" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="mobile-home-link-label">{{ Str::limit($service->title, 22) }}</span>
                    </a>
                @endforeach
            @endforelse
        </div>

        @if($mobileQuickLinksRemaining > 0)
            <div class="mobile-home-more-wrap">
                <button type="button" id="mobile-home-more-toggle" class="mobile-home-more-link" aria-expanded="false"
                    aria-controls="mobile-home-links-grid"
                    data-more-count="{{ $mobileQuickLinksRemaining }}">
                    <span class="mobile-home-more-text">View {{ $mobileQuickLinksRemaining }} more</span>
                    <svg class="mobile-home-more-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none"
                        viewBox="0 0 16 16" aria-hidden="true">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="m4 6 4 4 4-4"></path>
                    </svg>
                </button>
            </div>
        @endif
    </div>
</section>

<section id="hero-slider"
    class="desktop-hero-block relative min-h-[600px] flex items-center overflow-hidden bg-emerald-900">
    @if($heroSlides->count())
        <div class="hero-bg-carousel" aria-hidden="true">
            @foreach($heroSlides as $heroSlide)
                <img src="{{ Storage::url($heroSlide->image_path) }}" alt="Hero background"
                    class="hero-bg-slide {{ $loop->first ? 'is-active' : '' }}"
                    data-show-services="{{ $heroSlide->show_services ? '1' : '0' }}">
            @endforeach
        </div>
    @elseif($slide && $slide->image_path)
        <img src="{{ Storage::url($slide->image_path) }}" alt="Hero background"
            class="absolute inset-0 w-full h-full object-cover opacity-60">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-black/20"></div>

    {{-- Hero Navigation Arrows --}}
    @if($heroSlides->count() > 1)
        <button type="button" class="hero-arrow hero-arrow-left" id="hero-prev" aria-label="Previous slide">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M15 18l-6-6 6-6" />
            </svg>
        </button>
        <button type="button" class="hero-arrow hero-arrow-right" id="hero-next" aria-label="Next slide">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M9 18l6-6-6-6" />
            </svg>
        </button>
    @endif

    <div class="relative z-10 max-w-[1400px] mx-auto px-6 py-20 text-white w-full">
        <div class="max-w-3xl ml-12">
            <div class="hero-copy-carousel">
                @forelse($heroSlides as $heroSlide)
                    <div class="hero-copy-slide {{ $loop->first ? 'is-active' : '' }}"
                        data-show-services="{{ $heroSlide->show_services ? '1' : '0' }}">
                        @if($heroSlide->title)
                            <h1 class="hero-main-title">
                                {{ $heroSlide->title }}
                            </h1>
                        @endif

                        @if($heroSlide->subtitle)
                            <p class="hero-main-subtitle">
                                {{ $heroSlide->subtitle }}
                            </p>
                        @endif

                        @if($heroSlide->button_text && $heroSlide->button_link)
                            <a href="{{ $heroSlide->button_link }}" class="hero-cta-button">
                                {{ $heroSlide->button_text }}
                            </a>
                        @endif
                    </div>
                @empty
                @endforelse
            </div>
        </div>

        <div id="hero-services-row" class="hero-services-row hide-scrollbar mt-2">
            @foreach($services as $service)
                <a href="{{ route('services') }}" class="hero-service-pill">
                    <span>{{ Str::limit($service->title, 48) }}</span>
                    <span class="hero-service-arrow" aria-hidden="true">→</span>
                </a>
            @endforeach
        </div>
    </div>
    </div>
</section>

<section class="desktop-hero-block border-b border-white-200 bg-white">
    <div class="max-w-[1400px] mx-auto px-6 py-5">
        <div class="hero-nav-slider hide-scrollbar" style="justify-content: center;">
            @foreach($heroNavItems as $item)
                <a href="{{ $item->url }}" class="hero-nav-card" @if($item->open_in_new_tab) target="_blank" rel="noopener"
                @endif>
                    @if($item->icon_path)
                        <img src="{{ Storage::url($item->icon_path) }}" alt="{{ $item->label }}" class="hero-nav-icon-img">
                    @else
                        <span class="hero-nav-icon" aria-hidden="true">{!! $heroNavIcons[$item->icon_key] ?? '' !!}</span>
                    @endif
                    <span class="hero-nav-label">{{ $item->label }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if($services->count())
    <section class="max-w-[1400px] mx-auto px-6 pt-12 pb-20 services-section">
        <div class="section-head mb-12">
            <h2 class="section-head-title text-4xl md:text-5xl font-bold text-gray-800 tracking-tight">Popular Services</h2>
            <a href="{{ route('services') }}" class="section-head-link">See All <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"></path></svg></a>
        </div>

        <div class="service-grid">
            @foreach($services as $service)
                @php
                    $cover = $service->cover_image_path;
                    $desc = strip_tags($service->description ?? '');
                @endphp
                <a href="{{ route('services') }}#{{ $service->slug }}" class="service-card">
                    <div class="service-card-image-wrap">
                        @if($cover)
                            <img src="{{ Storage::url($cover) }}" alt="{{ $service->title }}" class="service-card-img">
                        @else
                            <div
                                class="w-full h-full bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center">
                                <svg class="w-12 h-12 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="service-card-body">
                        <h3 class="service-card-title">{{ $service->title }}</h3>
                        <p class="service-card-desc">{{ Str::limit($desc, 110) }}</p>
                    </div>
                    <!-- <div class="service-card-footer">
                        <span>Learn Details</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </div> -->
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- Projects Pro Banner --}}
@if(isset($projects) && $projects->count())
    <section class="max-w-[1400px] mx-auto px-6 mb-20 projects-section">
        <div class="pro-banner">
            {{-- Right-side image (absolutely positioned) --}}
            @php $heroProject = $projects->first();
            $heroImg = $heroProject?->images->first(); @endphp
            @if($heroImg)
                <img class="pro-banner-bg-img" alt="Projects showcase" src="{{ Storage::url($heroImg->image_path) }}">
            @endif

            {{-- Left-side content --}}
            <div class="pro-banner-content">
                <div class="pro-banner-label">Our Projects</div>

                <h2 class="pro-banner-heading">Let us showcase the quality of our work</h2>

                <ul class="pro-banner-list">
                    <li>
                        <p>Explore projects delivered with precision and quality craftsmanship</p>
                    </li>
                    <li>
                        <p>See real results across multiple industries and technologies</p>
                    </li>
                    <li>
                        <p>Trusted by clients for delivering outstanding results on time</p>
                    </li>
                </ul>

                <div class="pro-banner-actions">
                    <a class="pro-banner-btn" href="{{ route('projects') }}">Discover projects</a>

                    <div class="pro-banner-guarantee">
                        <svg width="24" height="24" viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="1.3" />
                            <path d="M7 10.5l2 2 4-4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <p>{{ $totalProjects }}+ projects delivered</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if($products->count())
    <section class="bg-[#f5f5f5] py-10 md:py-16 mb-10 md:mb-20 products-home-section">
        <div class="max-w-[1400px] mx-auto px-6">
            <div class="section-head mb-8 gap-4">
                <h2 class="section-head-title text-4xl font-bold text-gray-700">Products</h2>
                <a href="{{ route('products') }}" class="section-head-link">
                    <span>See all products</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"></path></svg>
                </a>
            </div>

            <div
                class="product-track flex md:grid md:grid-cols-3 gap-6 overflow-x-auto hide-scrollbar pb-4 -mx-6 px-6 md:mx-0 md:px-0">
                @foreach($products as $product)
                    @php
                        $productImage = $product->images->first()?->image_path;
                    @endphp
                    <div class="product-slide flex-shrink-0 w-[85%] md:w-auto">
                        <a href="{{ route('products.show', $product->slug) }}" class="group block relative">
                            <div class="relative w-full h-56 md:h-72 rounded-xl overflow-hidden bg-gray-200">
                                @if($productImage)
                                    <img src="{{ Storage::url($productImage) }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300"></div>
                                @endif
                                
                                {{-- Mobile-only overlay title --}}
                                <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/80 to-transparent md:hidden pointer-events-none">
                                    <h3 class="text-lg font-bold leading-tight text-white">
                                        {{ Str::limit($product->name, 48) }}
                                    </h3>
                                </div>
                            </div>
                            
                            {{-- Desktop-only title --}}
                            <h3 class="hidden md:block mt-4 text-2xl font-bold leading-tight text-gray-700">
                                {{ Str::limit($product->name, 56) }}
                            </h3>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if($galleryImages->count())
    <section class="py-10 md:py-16 gallery-section">
        <div class="max-w-[1400px] mx-auto px-6">
            <div class="section-head mb-8 gap-4">
                <h2 class="section-head-title text-3xl font-bold text-gray-700">Gallery</h2>
                <a href="{{ route('gallery') }}" class="section-head-link">
                    <span>See all albums</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"></path></svg>
                </a>
            </div>

            <div
                class="gallery-track flex flex-nowrap gap-6 overflow-x-auto hide-scrollbar pb-8 -mx-6 px-6 md:mx-0 md:px-2">
                @foreach($galleryImages as $image)
                    <div class="gallery-slide flex-shrink-0 w-[80%] md:w-[320px]">
                        <div onclick="openLightbox(this)" data-image="{{ Storage::url($image->image_path) }}" data-caption="{{ $image->caption ?? '' }}"
                            class="group relative aspect-square md:aspect-[4/5] rounded-[2rem] overflow-hidden bg-gray-100 shadow-lg border border-white/40 cursor-pointer">
                            <img src="{{ Storage::url($image->image_path) }}" alt="{{ $image->caption ?? 'Gallery image' }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                            {{-- Glass overlay --}}
                            <div
                                class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>

                            @if($image->caption)
                                <div
                                    class="absolute bottom-0 inset-x-0 p-5 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-3 rounded-2xl">
                                        <p class="text-white text-xs font-semibold leading-relaxed line-clamp-2 text-center">
                                            {{ $image->caption }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Simple Vanilla JS Lightbox Modal -->
    <div id="gallery-lightbox" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/20 opacity-0 pointer-events-none transition-opacity duration-300 backdrop-blur-xl" onclick="closeLightbox()">
        <!-- Close Button -->
        <button class="absolute top-4 right-4 md:top-6 md:right-6 text-white/70 hover:text-white transition-colors bg-black/50 hover:bg-black/80 rounded-full p-2" onclick="closeLightbox(event)">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        
        <!-- Image Container -->
        <div class="relative max-w-[95vw] max-h-[90vh] flex flex-col items-center justify-center">
            <img id="lightbox-image" src="" alt="Enlarged gallery image" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl transition-all duration-700 ease-[cubic-bezier(0.34,1.56,0.64,1)] scale-75 opacity-0 translate-y-10" onclick="event.stopPropagation()">
            <p id="lightbox-caption" class="text-white/90 text-sm md:text-base mt-4 text-center px-4 hidden"></p>
        </div>
    </div>
@endif

{{-- Quick Recommended Services (Mobile Only) --}}
@if(isset($services) && $services->count())
<section class="quick-recommend-section py-6 bg-white border-t border-gray-100">
    <div class="max-w-[1400px] mx-auto px-6">
        <!-- <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800 tracking-tight">Recommended for you</h2>
            <a href="{{ route('services') }}" class="text-sm font-bold text-gray-500 hover:text-gray-700">See All</a>
        </div> -->

        <div class="flex flex-col gap-3">
            @php
                $recommendIcons = [
                    'rental' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M8 13h8" opacity="0.4"/><path d="M8 17h8" opacity="0.4"/><path d="M19 11l1 1v6l-1 1" opacity="0.6"/></svg>',
                    'sales' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="10" width="10" height="8" rx="1"/><circle cx="7" cy="14" r="1.5"/><path d="M14 18V9" opacity="0.4"/><path d="M18 18V6" opacity="0.4"/><path d="M22 18V12" opacity="0.4"/><path d="M6 7l1-1 1 1M17 5l1-1 1 1" opacity="0.6"/></svg>',
                    'erection' => '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 11V6a2 2 0 00-2-2v0a2 2 0 00-2 2v0" opacity="0.3" /><path d="M14 10V4a2 2 0 00-2-2v0a2 2 0 00-2 2v2" opacity="0.3" /><path d="M10 10.5V6a2 2 0 00-2-2v0a2 2 0 00-2 2v8" opacity="0.3" /><path d="M18 8a2 2 0 114 0c0 4.5-4.5 7-9 11-1.5 1.5-4 1.5-5.5 0l-5.5-5.5" /><path d="M12 7v-4m-3 3l-1-1m7 1l1-1" opacity="0.5" /></svg>',
                    'default'=> '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>'
                ];
            @endphp
            @foreach($services->take(3) as $service)
                @php
                    $t = strtolower($service->title);
                    $icon = $recommendIcons['default'];
                    if (str_contains($t, 'rental')) $icon = $recommendIcons['rental'];
                    elseif (str_contains($t, 'erection')) $icon = $recommendIcons['erection'];
                    elseif (str_contains($t, 'sales')) $icon = $recommendIcons['sales'];
                @endphp
                <div class="flex items-center bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-gray-50 rounded-xl border border-gray-100 text-emerald-700">
                        {!! $icon !!}
                    </div>
                    <div class="flex-1 text-center pr-12">
                        <span class="text-[0.95rem] font-extrabold text-gray-800 leading-tight">{{ $service->title }}</span>
                    </div>
                    <!-- <a href="{{ route('services') }}#{{ $service->slug }}" class="flex items-center gap-1 px-4 py-2 border border-gray-200 rounded-full text-sm font-bold text-gray-700 hover:bg-gray-50 transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span>Add</span>
                    </a> -->
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($clients) && $clients->count())
    <section class="mt-4 mb-4">
        <div class="max-w-[1400px] mx-auto px-4 md:px-6 py-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-8 mt-0 text-gray-800">Our Trusted Clients</h2>
            <div id="clients-carousel" class="hide-scrollbar mx-auto"
                style="width: 100%; max-width: 910px; display: flex; justify-content: flex-start;">
                <div id="clients-scroll-container" class="flex items-center justify-center gap-6 md:gap-10">
                    @foreach($clients as $client)
                        <div class="flex items-center justify-center flex-shrink-0 clients-item"
                            style="min-height: 80px; min-width: 150px;">
                            @if($client->logo_path)
                                <img src="{{ Storage::url($client->logo_path) }}" alt="{{ $client->name }}"
                                    class="max-w-[140px] max-h-[60px] object-contain opacity-75 hover:opacity-100 transition-opacity"
                                    title="{{ $client->name }}">
                            @else
                                <span class="text-gray-700 font-semibold text-xs md:text-sm text-center">{{ $client->name }}</span>
                            @endif
                        </div>
                    @endforeach
                    {{-- Duplicated for infinite effect --}}
                    @foreach($clients as $client)
                        <div class="flex items-center justify-center flex-shrink-0 clients-item"
                            style="min-height: 80px; min-width: 150px;">
                            @if($client->logo_path)
                                <img src="{{ Storage::url($client->logo_path) }}" alt="{{ $client->name }}"
                                    class="max-w-[140px] max-h-[60px] object-contain opacity-75 hover:opacity-100 transition-opacity"
                                    title="{{ $client->name }}">
                            @else
                                <span class="text-gray-700 font-semibold text-xs md:text-sm text-center">{{ $client->name }}</span>
                            @endif
                        </div>
                    @endforeach
                    {{-- Third set for buffer --}}
                    @foreach($clients as $client)
                        <div class="flex items-center justify-center flex-shrink-0 clients-item"
                            style="min-height: 80px; min-width: 150px;">
                            @if($client->logo_path)
                                <img src="{{ Storage::url($client->logo_path) }}" alt="{{ $client->name }}"
                                    class="max-w-[140px] max-h-[60px] object-contain opacity-75 hover:opacity-100 transition-opacity"
                                    title="{{ $client->name }}">
                            @else
                                <span class="text-gray-700 font-semibold text-xs md:text-sm text-center">{{ $client->name }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

<section class="max-w-[1400px] mx-auto px-6 pb-6">
    <div class="bg-[#a83d6b] rounded-[2rem] p-8 md:p-12 text-left text-white cta-banner relative overflow-hidden">
        <div class="relative z-10 max-w-xl">
            <h2 class="text-2xl md:text-4xl font-bold mb-3 tracking-tight">Business solutions at your fingertips</h2>
            <p class="text-white/80 text-base md:text-lg mb-8 leading-relaxed max-w-md">
                The fastest and most reliable way to manage your professional scaffolding and equipment rental needs.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-lg font-bold hover:gap-3 transition-all text-white">
                <span>Get Started</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
        {{-- Subtle background glow --}}
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
    </div>
</section>

@endsection

@push('styles')
    <style>
        .mobile-home-shell,
        .quick-recommend-section {
            display: none;
        }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-head-link {
            color: #00722E;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .section-head-link svg {
            transition: transform 0.2s;
        }

        .section-head-link:hover svg {
            transform: translateX(3px);
        }

        .hero-bg-carousel {
            position: absolute;
            inset: 0;
        }

        .hero-bg-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transform: scale(1.03);
            transition: opacity .9s ease, transform 6s ease;
        }

        .hero-bg-slide.is-active {
            opacity: .6;
            transform: scale(1);
        }

        .hero-copy-slide {
            display: none;
            animation: heroFadeIn .55s ease;
        }

        .hero-main-title {
            margin: 0 0 1.5rem;
            font-size: 75px;
            font-weight: 700;
            line-height: 1.08;
            color: #fff;
        }

        .hero-main-subtitle {
            margin: 0 0 2rem;
            max-width: 42rem;
            font-size: 25px;
            line-height: 1.35;
            color: rgba(255, 255, 255, .85);
        }

        .hero-cta-button {
            display: inline-block;
            padding: 14px 32px;
            margin-top: 1.5rem;
            background: #1dbf73;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
            border-radius: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(29, 191, 115, 0.3);
        }

        .hero-cta-button:hover {
            background: #19a85f;
            box-shadow: 0 6px 16px rgba(29, 191, 115, 0.4);
            transform: translateY(-2px);
        }

        .hero-copy-slide.is-active {
            display: block;
        }

        .hero-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.5);
            background: rgba(0, 0, 0, 0.3);
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            backdrop-filter: blur(4px);
            z-index: 20;
        }

        .hero-arrow:hover {
            background: rgba(0, 0, 0, 0.5);
            border-color: rgba(255, 255, 255, 0.9);
            transform: translateY(-50%) scale(1.08);
        }

        .hero-arrow svg {
            width: 24px;
            height: 24px;
        }

        .hero-arrow-left {
            left: 12px;
        }

        .hero-arrow-right {
            right: 12px;
        }

        @keyframes heroFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-nav-slider {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            padding: 1.5rem 1rem 2.5rem;
            justify-content: flex-start;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }

        .hero-nav-card {
            flex: 0 0 auto;
            min-width: 128px;
            max-width: 128px;
            min-height: 122px;
            border-radius: 16px;
            border: 1px solid #d6d8db;
            background: #fff;
            color: #2f3137;
            text-decoration: none;
            padding: .9rem .8rem;
            display: flex;
            flex-direction: column;
            gap: .75rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }

        .hero-nav-card:hover {
            transform: translateY(-2px);
            border-color: #c6c9cd;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .1);
        }

        .hero-nav-icon {
            width: 26px;
            height: 26px;
            color: #4a4f55;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .hero-nav-icon svg {
            width: 24px;
            height: 24px;
            stroke-width: 1.75;
        }

        .hero-nav-icon-img {
            width: 26px;
            height: 26px;
            object-fit: contain;
        }

        .hero-nav-label {
            font-size: .92rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .hero-services-row {
            display: flex;
            align-items: center;
            gap: .8rem;
            overflow-x: auto;
            overflow-y: hidden;
            flex-wrap: nowrap;
            width: 100%;
            padding: .2rem .1rem .45rem;
            scroll-behavior: smooth;
        }

        .hero-service-pill {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: .7rem;
            white-space: nowrap;
            padding: .52rem .92rem;
            border-radius: 14px;
            border: 1.2px solid rgba(255, 255, 255, .72);
            background: linear-gradient(110deg, rgba(17, 22, 29, .92), rgba(34, 40, 48, .78));
            color: #fff;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: .01em;
            line-height: 1.2;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .26);
            backdrop-filter: blur(4px);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .hero-service-pill:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, .92);
            box-shadow: 0 16px 36px rgba(0, 0, 0, .32);
        }

        .hero-service-arrow {
            font-size: 1.1rem;
            line-height: 1;
        }

        /* ── Service Feature Cards ── */
        .service-grid {
            display: flex;
            align-items: stretch !important;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 1.5rem;
            scrollbar-width: none; /* Firefox */
            padding-bottom: 2rem;
            -webkit-overflow-scrolling: touch;
        }

        .service-grid::-webkit-scrollbar {
            display: none; /* Safari and Chrome */
        }

        .service-card {
            flex: 0 0 340px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #f1f1f1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .03);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            display: flex;
            flex-direction: column;
            text-decoration: none;
        }

        @media (max-width: 767px) {
            .service-grid {
                gap: 0.85rem;
                margin-right: -1rem;
                padding-right: 1rem;
            }

            .service-grid::-webkit-scrollbar {
                display: none;
            }

            .service-card {
                flex: 0 0 68%;
                aspect-ratio: 1 / 1;
                border-radius: 14px;
                display: flex;
                flex-direction: column;
            }

            .service-card-image-wrap {
                aspect-ratio: auto;
                flex: 0 0 54%;
                min-height: 0;
            }

            .service-card-body {
                flex: 1;
                min-height: 0;
                padding: 0.75rem 1rem;
                gap: 0.3rem;
            }

            .service-card-title {
                font-size: 1rem;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .service-card-desc {
                font-size: 0.8rem;
                -webkit-line-clamp: 2;
            }

            .services-section {
                padding-top: 1.2rem;
                padding-bottom: 0.8rem;
            }

            .services-section .section-head {
                padding: 0 0rem;
                margin-bottom: 1rem;
            }

            .projects-section {
                margin-bottom: 1rem;
            }

            .gallery-section {
                padding-top: 1rem;
            }

            .products-home-section .section-head,
            .gallery-section .section-head {
                padding: 0 0rem;
            }

            .products-home-section {
                padding-top: 1rem;
                padding-bottom: 0;
                margin-bottom: 0;
            }

            .cta-banner {
                padding: 2rem 1.5rem;
                border-radius: 12px;
            }

            .cta-banner h2 {
                font-size: 1.4rem;
                margin-bottom: 1.25rem;
            }

            .product-track,
            .gallery-track {
                gap: 0.85rem;
                padding-right: 1rem !important;
            }

            .product-slide {
                width: 68% !important;
            }

            .product-slide .h-56 {
                height: 148px !important;
            }

            .product-slide h3 {
                font-size: 1rem !important;
                margin-top: 0.5rem !important;
            }

            .section-head-title {
                font-size: 1.6rem !important;
                line-height: 1.2;
            }

            .gallery-slide {
                width: 68% !important;
            }

            .gallery-slide > div {
                border-radius: 1.25rem !important;
            }

            .section-head-link {
                font-size: 0.85rem;
            }

            .section-head-link svg {
                display: block;
            }
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, .08);
            border-color: #e5e5e5;
        }

        .service-card-image-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #f8fafc;
        }

        .service-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .service-card:hover .service-card-img {
            transform: scale(1.05);
        }

        .service-card-body {
            padding: 1.75rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .service-card-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1f2937;
            line-height: 1.25;
            margin: 0;
        }

        .service-card-desc {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.6;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .service-card-footer {
            padding: 0 1.75rem 1.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            font-weight: 800;
            color: #8b5cf6;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }


        @media (max-width: 767px) {
            .desktop-hero-block {
                display: none !important;
            }

            .mobile-home-shell,
            .quick-recommend-section {
                display: block;
            }

            /* Final mobile override for square service cards (placed after base styles) */
            .service-card {
                flex: 0 0 148px;
                aspect-ratio: 0.85 / 1;
                border-radius: 14px;
                display: flex;
                flex-direction: column;
                background: #fff;
                box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            }

            .service-card-image-wrap {
                aspect-ratio: 1 / 0.85;
                flex: 0 0 65%;
                min-height: 0;
            }

            .service-card-body {
                flex: 1;
                min-height: 0;
                padding: 0.5rem 0.75rem;
                display: flex;
                flex-direction: column;
                justify-content: center;
                gap: 0;
            }

            .service-card-title {
                font-size: 0.82rem;
                font-weight: 800;
                line-height: 1.2;
                color: #1f2937;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .service-card-desc {
                display: none;
            }

            .mobile-home-search-container {
                background: #fff;
                padding: 14px 16px 12px;
                border-bottom: 1px solid #eceff2;
            }

            .mobile-home-search {
                max-width: 100%;
                margin: 0 auto;
                background: #fff;
                border-radius: 8px;
                border: 1px solid #dfe3e7;
                display: flex;
                align-items: center;
                overflow: hidden;
                position: relative;
                z-index: 5;
                box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05);
            }

            .mobile-home-search-icon {
                padding-left: 14px;
                color: #9ca3af;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .mobile-home-search-icon svg {
                width: 18px;
                height: 18px;
            }

            .mobile-home-hero-container {
                position: relative;
                margin: 0.75rem 1rem 0;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            }

            .mobile-home-hero-slider {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                scroll-behavior: smooth;
                -webkit-overflow-scrolling: touch;
            }

            .mobile-home-hero-slide {
                flex: 0 0 100%;
                width: 100%;
                min-height: 260px;
                position: relative;
                display: flex;
                align-items: flex-end;
                padding: 2.5rem 1.5rem;
                background-color: #0a6f36;
                background-size: cover;
                background-position: center;
                scroll-snap-align: start;
            }

            .mobile-home-hero-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.75) 100%);
                z-index: 1;
            }

            .mobile-home-hero-content {
                position: relative;
                z-index: 2;
                width: 100%;
            }

            .mobile-home-title {
                margin: 0;
                font-size: 1.8rem;
                font-weight: 900;
                line-height: 1.1;
                color: #fff;
                letter-spacing: -.03em;
                text-shadow: 0 2px 8px rgba(0,0,0,0.4);
            }

            .mobile-home-subtitle {
                margin-top: 0.75rem;
                font-size: 0.95rem;
                font-weight: 500;
                color: rgba(255,255,255,0.9);
                line-height: 1.4;
                max-width: 90%;
            }

            .mobile-home-cta {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                margin-top: 1.25rem;
                padding: 0.75rem 1.25rem;
                background: #1dbf73;
                color: #fff;
                font-size: 0.9rem;
                font-weight: 800;
                border-radius: 8px;
                text-decoration: none;
                box-shadow: 0 4px 12px rgba(29, 191, 115, 0.3);
            }

            .mobile-hero-dots {
                position: absolute;
                bottom: 12px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
                gap: 6px;
                z-index: 5;
            }

            .mobile-hero-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: rgba(255,255,255,0.4);
                transition: all 0.3s ease;
            }

            .mobile-hero-dot.is-active {
                background: #fff;
                width: 16px;
                border-radius: 3px;
            }

            .mobile-home-search input {
                border: 0;
                outline: none;
                width: 100%;
                padding: .75rem .75rem .75rem 10px;
                color: #1f2937;
                font-size: .95rem;
                font-weight: 500;
                line-height: 1.2;
            }

            .mobile-home-search input::placeholder {
                color: #9ca3af;
                font-weight: 500;
            }

            .mobile-home-search button {
                width: 42px;
                height: 42px;
                border: 0;
                border-left: 1px solid #d8dde2;
                background: #fff;
                color: #6b7280;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .mobile-home-search button svg {
                width: 18px;
                height: 18px;
            }

            /* ── Grid ── */
            .mobile-home-links-grid {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                gap: 0rem;
                padding-bottom: 0.25rem;
                padding-right: 1rem;
                -webkit-overflow-scrolling: touch;
            }

            .mobile-home-links-grid::-webkit-scrollbar {
                display: none;
            }

            .mobile-home-links-wrap {
                max-width: none !important;
                margin-top: 0.9rem;
                padding-left: 1rem !important;
                padding-right: 0 !important;
                overflow: hidden;
            }

            /* ── Each card link ── */
            .mobile-home-link {
                text-decoration: none;
                color: #2f3137;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                gap: 0.45rem;
                width: calc((100vw - 3.5rem) / 3.25);
                scroll-snap-align: start;
                flex-shrink: 0;
                min-height: unset;
                max-height: unset;
                align-self: start;
            }

            .mobile-home-link-extra {
                display: none;
            }

            .mobile-home-shell.is-expanded .mobile-home-link-extra {
                display: flex;
            }

            /* ── White icon box (SVG icons) ── */
            .mobile-home-link-icon {
                width: 100%;
                aspect-ratio: 1 / 1;
                height: auto;
                border-radius: 10px;
                border: 1px solid #d7d9dc;
                background: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #8a8f96;
                box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
                box-sizing: border-box;
                padding: 24px;
            }

            .mobile-home-link-icon svg {
                width: 34px;
                height: 34px;
                stroke-width: 1.6;
                flex-shrink: 0;
            }

            .mobile-home-link-icon img {
                width: 34px;
                height: 34px;
                object-fit: contain;
            }

            /* ── White icon box (uploaded image icons) ── */
            .mobile-home-link-icon-img {
                width: 56%;
                aspect-ratio: 1 / 1;
                height: auto;
                object-fit: contain;
                object-position: center;
                border-radius: 10px;
                border: 1px solid #d7d9dc;
                background: #fff;
                padding: 14px;
                box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
                box-sizing: border-box;
                display: block;
            }

            /* ── Label below icon box ── */
            .mobile-home-link-label {
                font-size: 12px;
                font-weight: 700;
                line-height: 1.2;
                text-align: center;
                color: #1f2937;
                width: 100%;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                text-wrap: balance;
            }

            .mobile-home-more-wrap {
                display: flex;
                justify-content: center;
                margin-top: 0.6rem;
                padding-right: 1rem;
            }

            .mobile-home-more-link {
                border: 1px solid #d9dde1;
                background: #fff;
                color: #111827;
                border-radius: 999px;
                padding: 0.4rem 0.8rem;
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                font-size: 0.78rem;
                font-weight: 700;
                line-height: 1;
            }

            .mobile-home-more-icon {
                transition: transform .18s ease;
            }

            .mobile-home-shell.is-expanded .mobile-home-more-icon {
                transform: rotate(180deg);
            }

            .mobile-home-shell.is-expanded .mobile-home-more-wrap {
                border-top: 1px solid #d9dde1;
                margin-top: 10px;
                padding-top: 8px;
            }

            .mobile-home-shell.is-expanded .mobile-home-more-link {
                background: transparent;
                border-radius: 0;
                padding: 0;
            }

            /* Clients section mobile */
            #clients-carousel {
                padding: 0 !important;
            }

            section.bg-gray-50.border-t.border-gray-200 {
                margin-top: 0 !important;
                margin-bottom: 0.5rem !important;
                padding: 0 !important;
            }

            section.bg-gray-50.border-t.border-gray-200 > div {
                padding: 0 !important;
            }
        }

        @media (max-width: 900px) {
            .hero-main-title {
                font-size: 46px;
                line-height: 1.12;
            }

            .hero-main-subtitle {
                font-size: 18px;
                line-height: 1.45;
            }

            .hero-nav-card {
                min-width: 118px;
                max-width: 118px;
                min-height: 112px;
                padding: .8rem .7rem;
            }

            .hero-nav-label {
                font-size: .94rem;
            }

            .hero-service-pill {
                font-size: .92rem;
                padding: .46rem .72rem;
            }

            .hero-service-arrow {
                font-size: .96rem;
            }

            .popular-slide {
                width: 140px;
            }

            .popular-card {
                height: 160px;
                padding: 8px 3px 3px;
            }

            .popular-card-top {
                min-height: 48px;
                padding: 0 5px 2px;
            }

            .popular-card-title {
                font-size: 13px;
                line-height: 18px;
            }

            .popular-card-bottom {
                padding: 0;
            }
        }

        /* ── Projects Pro Banner ── */
        .pro-banner {
            position: relative;
            display: flex;
            align-items: stretch;
            background: linear-gradient(180deg, #00732E -409%, #003912 111%);
            border-radius: 20px;
            overflow: hidden;
            min-height: 440px;
        }

        .pro-banner-bg-img {
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: right center;
        }

        .pro-banner-content {
            position: relative;
            z-index: 2;
            flex: 0 0 55%;
            max-width: 55%;
            padding: 48px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
            gap: 0;
        }

        .pro-banner-label {
            font-size: .95rem;
            font-weight: 800;
            letter-spacing: .03em;
            margin-bottom: 18px;
        }

        .pro-banner-heading {
            font-size: 2.3rem;
            font-weight: 300;
            line-height: 1.25;
            margin: 0 0 28px;
            color: #fff;
        }

        .pro-banner-list {
            list-style: disc;
            padding-left: 22px;
            margin: 0 0 32px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .pro-banner-list li p {
            font-size: .93rem;
            font-weight: 600;
            line-height: 1.55;
            color: #fff;
            margin: 0;
        }

        .pro-banner-actions {
            display: flex;
            flex-direction: column;
            gap: 0;
            width: fit-content;
        }

        .pro-banner-btn {
            display: inline-block;
            padding: 11px 26px;
            background: #fff;
            color: #003912;
            font-weight: 700;
            font-size: .95rem;
            border-radius: 8px;
            text-decoration: none;
            border: 2px solid #fff;
            transition: background .2s, color .2s;
            width: fit-content;
        }

        .pro-banner-btn:hover {
            background: transparent;
            color: #fff;
        }

        .pro-banner-guarantee {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 16px;
            font-size: .85rem;
            font-weight: 600;
            color: #fff;
        }

        .pro-banner-guarantee p {
            margin: 0;
        }

        @media (min-width: 901px) {
            .pro-banner-bg-img {
                width: 50%;
                left: auto;
                right: 0;
            }
        }

        @media (max-width: 900px) {
            .pro-banner {
                flex-direction: column;
                min-height: auto;
            }

            .pro-banner-bg-img {
                position: relative;
                width: 100%;
                height: 160px;
                object-position: center top;
            }

            .pro-banner-content {
                flex: none;
                max-width: 100%;
                padding: 20px;
            }

            .pro-banner-heading {
                font-size: 1.3rem;
                margin-bottom: 12px;
            }

            .pro-banner-label {
                margin-bottom: 8px;
                font-size: 0.85rem;
            }

            .pro-banner-list {
                margin-bottom: 20px;
                gap: 6px;
            }

            .pro-banner-list li p {
                font-size: 0.85rem;
            }
        }

        @keyframes scroll-clients {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-33.3333%);
            }
        }

        #clients-carousel {
            overflow-x: hidden;
        }

        #clients-scroll-container {
            animation: scroll-clients 30s linear infinite;
        }

        #clients-carousel:hover #clients-scroll-container {
            animation-play-state: paused;
        }

        @media (max-width: 767px) {
            #clients-carousel {
                overflow-x: auto;
                justify-content: flex-start !important;
                padding-bottom: 8px;
                -webkit-overflow-scrolling: touch;
            }

            #clients-scroll-container {
                animation: none !important;
                justify-content: flex-start !important;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        const popularTrack = document.getElementById('popular-track');
        const heroBgSlides = Array.from(document.querySelectorAll('.hero-bg-slide'));
        const heroCopySlides = Array.from(document.querySelectorAll('.hero-copy-slide'));
        const heroPrev = document.getElementById('hero-prev');
        const heroNext = document.getElementById('hero-next');

        let heroIndex = 0;
        let heroAutoSlideInterval = null;

        function goToHeroSlide(newIndex) {
            if (heroBgSlides.length === 0) return;

            if (newIndex < 0) newIndex = heroBgSlides.length - 1;
            if (newIndex >= heroBgSlides.length) newIndex = 0;

            heroBgSlides[heroIndex].classList.remove('is-active');
            heroCopySlides[heroIndex].classList.remove('is-active');

            heroBgSlides[newIndex].classList.add('is-active');
            heroCopySlides[newIndex].classList.add('is-active');

            heroIndex = newIndex;

            // Update services section visibility based on current slide's show_services flag
            const servicesRow = document.getElementById('hero-services-row');
            if (servicesRow) {
                const currentSlide = heroBgSlides[newIndex];
                const showServices = currentSlide.dataset.showServices === '1';
                servicesRow.style.display = showServices ? 'flex' : 'none';
            }
        }

        function startHeroAutoSlide() {
            if (heroBgSlides.length > 1) {
                heroAutoSlideInterval = setInterval(() => {
                    goToHeroSlide(heroIndex + 1);
                }, 5000);
            }
        }

        function resetHeroAutoSlide() {
            if (heroAutoSlideInterval) {
                clearInterval(heroAutoSlideInterval);
            }
            startHeroAutoSlide();
        }

        startHeroAutoSlide();

        // Initialize services row visibility based on first slide's show_services flag
        const servicesRow = document.getElementById('hero-services-row');
        if (servicesRow && heroBgSlides.length > 0) {
            const showServices = heroBgSlides[0].dataset.showServices === '1';
            servicesRow.style.display = showServices ? 'flex' : 'none';
        }

        if (heroPrev) {
            heroPrev.addEventListener('click', () => {
                goToHeroSlide(heroIndex - 1);
                resetHeroAutoSlide();
            });
        }

        if (heroNext) {
            heroNext.addEventListener('click', () => {
                goToHeroSlide(heroIndex + 1);
                resetHeroAutoSlide();
            });
        }

        document.querySelectorAll('.popular-arrow').forEach((button) => {
            button.addEventListener('click', () => {
                if (!popularTrack) return;

                const card = popularTrack.querySelector('.popular-slide');
                const step = card ? card.offsetWidth + 16 : 248;
                const dir = button.getAttribute('data-dir') === 'left' ? -1 : 1;

                popularTrack.scrollBy({ left: step * 2 * dir, behavior: 'smooth' });
            });
        });

        const mobileMoreToggle = document.getElementById('mobile-home-more-toggle');
        const mobileHomeShell = document.querySelector('.mobile-home-shell');

        if (mobileMoreToggle && mobileHomeShell) {
            const moreText = mobileMoreToggle.querySelector('.mobile-home-more-text');
            const moreIcon = mobileMoreToggle.querySelector('.mobile-home-more-icon');
            const moreCount = parseInt(mobileMoreToggle.getAttribute('data-more-count') || '0', 10);

            mobileMoreToggle.addEventListener('click', () => {
                const isExpanded = mobileHomeShell.classList.toggle('is-expanded');

                mobileMoreToggle.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');

                if (moreText) {
                    moreText.textContent = isExpanded ? 'View less' : `View ${moreCount} more`;
                }

                if (moreIcon) {
                    moreIcon.setAttribute('aria-hidden', 'true');
                }
            });
        }

        // ── Mobile Hero Slider Logic ──
        (() => {
            const slider = document.getElementById('mobile-hero-slider');
            const dots = document.querySelectorAll('.mobile-hero-dot');
            if (!slider || dots.length === 0) return;

            const updateDots = () => {
                const scrollLeft = slider.scrollLeft;
                const width = slider.offsetWidth;
                const index = Math.round(scrollLeft / width);
                
                dots.forEach((dot, i) => {
                    dot.classList.toggle('is-active', i === index);
                });
            };

            slider.addEventListener('scroll', updateDots);

            // Auto-slide
            let autoSlide = setInterval(() => {
                const width = slider.offsetWidth;
                const maxScroll = slider.scrollWidth - width;
                if (slider.scrollLeft >= maxScroll - 5) {
                    slider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    slider.scrollBy({ left: width, behavior: 'smooth' });
                }
            }, 5000);

            slider.addEventListener('touchstart', () => clearInterval(autoSlide));
        })();

        // ── Infinite Manual Swipe for Clients (Mobile) ──
        (() => {
            const carousel = document.getElementById('clients-carousel');
            const container = document.getElementById('clients-scroll-container');
            if (!carousel || !container) return;

            // Only run on mobile where auto-animation is disabled
            const isMobile = window.innerWidth < 768;
            if (!isMobile) return;

            const items = container.querySelectorAll('.clients-item');
            const itemCount = {{ $clients->count() }};
            if (itemCount === 0) return;

            // Jump to the middle set (which is at index itemCount)
            const setOneWidth = Array.from(items).slice(0, itemCount).reduce((acc, el) => acc + el.offsetWidth + 24, 0); // 24 = gap (6px gap-6)

            // Slight delay to ensure content is rendered before scrolling
            setTimeout(() => {
                carousel.scrollLeft = setOneWidth - 10;
            }, 100);

            carousel.addEventListener('scroll', () => {
                // If we reach the end of the third set, jump to the start of the second set
                const maxScroll = carousel.scrollWidth - carousel.clientWidth;
                if (carousel.scrollLeft >= maxScroll - 5) {
                    carousel.scrollLeft = setOneWidth;
                }
                // If we scroll back into the first set, jump to the start of the third set
                if (carousel.scrollLeft <= 5) {
                    carousel.scrollLeft = setOneWidth + setOneWidth;
                }
            });
        })();

        // Gallery Lightbox Logic
        function openLightbox(el) {
            const imageSrc = el.getAttribute('data-image');
            const captionText = el.getAttribute('data-caption');
            
            const lightbox = document.getElementById('gallery-lightbox');
            const img = document.getElementById('lightbox-image');
            const caption = document.getElementById('lightbox-caption');
            
            if(!lightbox || !img) return;
            
            // Set image and caption
            img.src = imageSrc;
            if(captionText) {
                caption.textContent = captionText;
                caption.classList.remove('hidden');
            } else {
                caption.classList.add('hidden');
            }
            
            // Show lightbox
            lightbox.classList.remove('opacity-0', 'pointer-events-none');
            
            // Trigger zoom-in animation
            setTimeout(() => {
                img.classList.remove('scale-75', 'opacity-0', 'translate-y-10');
                img.classList.add('scale-100', 'opacity-100', 'translate-y-0');
            }, 10);
            
            // Prevent body scrolling
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(e) {
            if(e) e.stopPropagation();
            const lightbox = document.getElementById('gallery-lightbox');
            const img = document.getElementById('lightbox-image');
            
            if(!lightbox) return;
            
            // Hide lightbox
            lightbox.classList.add('opacity-0', 'pointer-events-none');
            
            // Reset zoom animation
            if(img) {
                img.classList.remove('scale-100', 'opacity-100', 'translate-y-0');
                img.classList.add('scale-75', 'opacity-0', 'translate-y-10');
            }
            
            // Restore body scrolling
            document.body.style.overflow = '';
        }
        
        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });
    </script>
@endpush