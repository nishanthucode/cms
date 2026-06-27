@extends('layouts.app')
@section('title', 'About Us')

@section('content')

    {{-- ── HERO SECTION ── --}}
    <section style="background: linear-gradient(135deg, #004d26 0%, #1dbf73 100%); padding: 3rem 0 12rem; position: relative; overflow: hidden; color: #fff; text-align: center;">
        <div style="max-width: 1280px; margin: 0 auto; padding: 0 1.5rem; position: relative; z-index: 10;">
            <h1 style="font-size: 2rem; font-weight: 800; color: #fff; line-height: 1.2; text-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                About Us
            </h1>
        </div>
    </section>

    {{-- ── STATS SECTION ── --}}
    <div style="margin-top: -1rem; position: relative; z-index: 20;">
        <div style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem;">
            <div class="grid grid-cols-4 bg-white rounded-[20px] shadow-xl p-6 md:p-10 gap-6 md:gap-8 border border-gray-100">
                @foreach([
                        [$totalProjects, 'Projects', '🏗️'],
                        [$totalClients, 'Clients', '🤝'],
                        [$totalServices, 'Services', '🛠️'],
                        [$totalBlogs, 'Articles', '📚']
                    ] as [$n, $l, $icon])
                    <div class="text-center">
                        <div style="font-size: 1.5rem; font-weight: 900; color: #1a1a1a; margin-bottom: 0.25rem;">{{ $n }}<span style="color: #1dbf73;">+</span></div>
                        <div style="font-size: 0.85rem; font-weight: 600; color: #6e6e73; text-transform: uppercase;">{{ $l }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── WHO WE ARE SECTION ── --}}
    @if($about && $about->description)
        <section style="padding: 4rem 0; background: #fff;">
            <div style="max-width: 1280px; margin: 0 auto; padding: 0 1.5rem;">
                <div style="max-width: 900px; margin: 0 auto; text-align: center;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 3rem;">
                        <div style="width: 30px; height: 2px; background: #1dbf73;"></div>
                        <span style="color: #1a1a1a; font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 2px;">Who We Are</span>
                        <div style="width: 30px; height: 2px; background: #1dbf73;"></div>
                    </div>

                    @if($about->image_path)
                        <div style="margin-bottom: 4rem; text-align: center; width: 100%;">
                            <img src="{{ Storage::url($about->image_path) }}" 
                                 alt="About Company" 
                                 style="width: 100%; max-width: 400px; height: auto; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.12); object-fit: cover; display: inline-block; margin: 0 auto;">
                        </div>
                    @endif

                    <div style="font-size: 0.9rem; color: #515154; line-height: 1.9; text-align: justify; padding: 0 1rem; margin: 0 auto;">
                        {!! nl2br(e($about->description)) !!}
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ── VISION & MISSION ── --}}
    @if($about && ($about->vision || $about->mission))
        <section style="padding: 4rem 0; background: #f9fafb;">
            <div style="max-width: 900px; margin: 0 auto; padding: 0 1.5rem;">
                <div style="text-align: center; max-width: 600px; margin: 0 auto 3rem;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 1rem;">
                        
                    </div>
                    <h2 style="font-size: 2rem; color: #1a1a1a; font-weight: 800; line-height: 1.2; margin: 0;">Core Values & Purpose</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                    @if($about->vision)
                        <div class="group flex flex-col rounded-2xl overflow-hidden bg-[#0e5e32] shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                            <!-- Upper part: Image -->
                            <div class="h-48 md:h-56 relative w-full overflow-hidden">
                                <img src="{{ $about->vision_image_path ? Storage::url($about->vision_image_path) : 'https://images.unsplash.com/photo-1541888086225-eb10787a41eb?auto=format&fit=crop&q=80&w=800' }}" alt="Vision" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                            </div>
                            
                            <!-- Lower part: Description -->
                            <div class="p-6 md:p-8 flex flex-col flex-grow text-white">
                                <!-- <span class="font-bold text-[0.85rem] tracking-wide mb-2 text-white/90">Our Core Values</span> -->
                                <h3 class="text-xl md:text-2xl font-medium leading-tight mb-4 text-white">Our Vision</h3>
                                <div class="text-[0.9rem] text-white/90 leading-[1.6] font-normal">
                                    {{ $about->vision }}
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($about->mission)
                        <div class="group flex flex-col rounded-2xl overflow-hidden bg-[#0e5e32] shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                            <!-- Upper part: Image -->
                            <div class="h-48 md:h-56 relative w-full overflow-hidden">
                                <img src="{{ $about->mission_image_path ? Storage::url($about->mission_image_path) : 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&q=80&w=800' }}" alt="Mission" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                            </div>
                            
                            <!-- Lower part: Description -->
                            <div class="p-6 md:p-8 flex flex-col flex-grow text-white">
                                <!-- <span class="font-bold text-[0.85rem] tracking-wide mb-2 text-white/90">Our Core Values</span> -->
                                <h3 class="text-xl md:text-2xl font-medium leading-tight mb-4 text-white">Our Mission</h3>
                                <div class="text-[0.9rem] text-white/90 leading-[1.6] font-normal">
                                    {{ $about->mission }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ── FOUNDER / INTRODUCTION ── --}}
    @if($about && $about->founder_intro)
        <section style="padding: 4rem 0; background: #fff;">
            <div style="max-width: 1280px; margin: 0 auto; padding: 0 1.5rem;">
                <div style="max-width: 900px; margin: 0 auto;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem;">
                        <div style="width: 30px; height: 2px; background: #1dbf73;"></div>
                        <span style="color: #1a1a1a; font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 2px;">Founder / Introduction</span>
                    </div>

                    <div style="background: #f8f9fb; border: 1px solid #eef0f4; border-radius: 24px; padding: 3rem; box-shadow: 0 10px 30px rgba(0,0,0,0.02); position: relative;">
                        <div style="font-size: 1.25rem; color: #404145; line-height: 1.8; font-weight: 500; font-style: italic; opacity: 0.9;">
                            "{!! nl2br(e($about->founder_intro)) !!}"
                        </div>
                        <div style="position: absolute; top: 1.5rem; left: 1.5rem; font-size: 4rem; color: #1dbf73; opacity: 0.1; line-height: 1; pointer-events: none; font-family: serif;">“</div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ── JOURNEY/TIMELINE ── --}}
    @if($timelines->count())
        <section style="padding: 4rem 0; background: #fff;">
            <div style="max-width: 1280px; margin: 0 auto; padding: 0 1.5rem;">
                <div style="text-align: center; margin-bottom: 6rem;">
                    <h2 style="font-size: 2rem; font-weight: 900; color: #1a1a1a; margin-bottom: 1rem;">Our Journey</h2>
                    <p style="color: #6e6e73; font-size: 1.1rem;">A decade of growth, challenges, and remarkable achievements.</p>
                </div>

                <div style="position: relative; max-width: 900px; margin: 0 auto;">
                    <div style="position: absolute; left: 50%; top: 0; bottom: 0; width: 4px; background: #f0f0f0; transform: translateX(-50%); border-radius: 10px;" class="timeline-line"></div>

                    @foreach($timelines as $index => $event)
                        <div class="flex flex-col md:flex-row relative mb-12 md:mb-20 items-center justify-between {{ $index % 2 == 0 ? 'md:flex-row' : 'md:flex-row-reverse' }}">
                            <div class="w-full md:w-[45%] {{ $index % 2 == 0 ? 'md:text-right' : 'md:text-left' }} pl-12 md:pl-0">
                                <div class="bg-white p-6 md:p-8 rounded-[20px] shadow-lg border border-gray-100">
                                    <span class="text-2xl md:text-3xl font-black text-[#1dbf73] block mb-2">{{ $event->year }}</span>
                                    <h4 class="text-lg md:text-xl font-extrabold text-[#1a1a1a] mb-3">{{ $event->title }}</h4>
                                    <p class="text-sm md:text-base text-[#6e6e73] leading-relaxed">{{ $event->description }}</p>
                                </div>
                            </div>
                            <div class="absolute left-4 md:left-1/2 top-0 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2 w-8 h-8 bg-white border-4 border-[#1dbf73] rounded-full z-10 shadow-[0_0_0_8px_#e9faf2]"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ── CTA BOARD ── --}}
    <section class="py-12 bg-white">
        <div class="max-w-[1400px] mx-auto px-6">
            <div class="relative bg-[#013912] rounded-[3rem] p-12 md:p-20 text-center overflow-hidden shadow-2xl reveal">
                {{-- Background patterns --}}
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(white 1px, transparent 0); background-size: 40px 40px;"></div>

                <div class="relative z-10">
                    <h2 class="text-4xl md:text-6xl font-black text-white mb-10 leading-tight">Let's Build Safely Together</span></h2>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 bg-[#1dbf73] text-white px-10 py-5 rounded-2xl font-black text-lg hover:bg-emerald-400 hover:text-[#013912] transition-all hover:-translate-y-1 hover:shadow-2xl shadow-emerald-900/40 group">
                        Get in Touch
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        @media (max-width: 768px) {
            .timeline-line { left: 20px !important; transform: none !important; }
            section { padding: 2rem 0 !important; }
            .hero-title { font-size: 2.25rem !important; }
        }
    </style>
@endpush
