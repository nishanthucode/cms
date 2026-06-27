@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')

{{-- ── HERO SECTION ── --}}
<div class="relative overflow-hidden bg-gradient-to-br from-[#013912] via-[#004d26] to-[#1dbf73] py-20 md:py-28">
    {{-- Decorative Background Elements --}}
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-6 relative z-10 text-center">
        <div class="reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 text-white/90 text-xs font-bold tracking-widest uppercase mb-6 border border-white/20 backdrop-blur-sm">
                We're here to help
            </span>
            <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-4">
                Get in <span class="text-emerald-300">Touch.</span>
            </h1>
            <p class="text-lg text-white/80 max-w-2xl mx-auto font-medium">
                Have a question or a project in mind? Reach out to our team and let's create something extraordinary together.
            </p>
        </div>
    </div>
</div>

<div class="max-w-[1400px] mx-auto px-6 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

        {{-- ── LEFT INFO COLUMN ── --}}
        <div class="lg:col-span-5 space-y-10">
            <div class="reveal">
                <h2 class="text-2xl font-black text-gray-900 mb-8 flex items-center gap-3">
                    Contact Information
                    <span class="h-1 w-12 bg-emerald-500 rounded-full"></span>
                </h2>

                @if(isset($contact) && $contact)
                @php
                    $primaryPhone = $contact->phone_primary ?? $contact->phone ?? null;
                    $primaryEmail = $contact->email_primary ?? $contact->email ?? null;
                    $mapEmbed = $contact->map_embed_code ?? $contact->map_embed ?? null;
                @endphp

                <div class="grid gap-6">
                    {{-- Address --}}
                    @if($contact->address)
                    <div class="group flex gap-5 p-5 rounded-2xl bg-white border border-gray-100 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Visit Us</p>
                            <p class="text-gray-900 font-bold leading-relaxed">{{ $contact->address }}</p>
                        </div>
                    </div>
                    @endif

                    {{-- Phone --}}
                    @if($primaryPhone)
                    <div class="group flex gap-5 p-5 rounded-2xl bg-white border border-gray-100 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Call Us</p>
                            <a href="tel:{{ $primaryPhone }}" class="text-gray-900 font-bold text-lg hover:text-emerald-600 transition-colors">{{ $primaryPhone }}</a>
                        </div>
                    </div>
                    @endif

                    {{-- Email --}}
                    @if($primaryEmail)
                    <div class="group flex gap-5 p-5 rounded-2xl bg-white border border-gray-100 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Email Us</p>
                            <a href="mailto:{{ $primaryEmail }}" class="text-gray-900 font-bold text-lg hover:text-emerald-600 transition-colors">{{ $primaryEmail }}</a>
                        </div>
                    </div>
                    @endif

                    {{-- Working Hours --}}
                    <div class="group flex gap-5 p-5 rounded-2xl bg-white border border-gray-100 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300">
                        <div class="w-14 h-14 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Working Hours</p>
                            <p class="text-gray-900 font-bold">Sun – Thursday: 8 AM – 6 PM</p>
                            <p class="text-gray-500 font-medium">Friday: Closed</p>
                        </div>
                    </div>
                </div>

                {{-- Social Connect --}}
                <div class="mt-12 p-8 rounded-3xl bg-gray-50 border border-gray-100">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4">Connect With Us</h3>
                    <div class="flex flex-wrap gap-3">
                        @if(isset($social) && $social)
                            @foreach(['facebook', 'instagram', 'twitter', 'whatsapp', 'youtube', 'linkedin'] as $platform)
                                @if($social->{$platform})
                                    @php
                                        $colors = [
                                            'facebook' => 'bg-[#1877F2]',
                                            'instagram' => 'bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888]',
                                            'twitter' => 'bg-[#1DA1F2]',
                                            'whatsapp' => 'bg-[#25D366]',
                                            'youtube' => 'bg-[#FF0000]',
                                            'linkedin' => 'bg-[#0A66C2]'
                                        ];
                                        $url = $platform === 'whatsapp'
                                            ? 'https://wa.me/966592639484'
                                            : $social->{$platform};
                                    @endphp
                                    <a href="{{ $url }}" target="_blank" rel="noopener"
                                       class="w-10 h-10 rounded-xl {{ $colors[$platform] }} text-white flex items-center justify-center hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                                        @if($platform === 'facebook') <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a6 6 0 0 0-6 6v3H7v4h2v8h4v-8h3l1-4h-4V8a2 2 0 0 1 2-2h3z"/></svg>
                                        @elseif($platform === 'instagram') <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><circle cx="17.5" cy="6.5" r="1.5"/></svg>
                                        @elseif($platform === 'twitter') <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                                        @elseif($platform === 'whatsapp') <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32C101.6 32 2 131.6 2 254c0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 222-99.6 222-222c0-59.3-23.1-115-65-156.9zM223.9 438.7c-33.4 0-66.1-8.9-94.9-25.7l-6.8-4-69.8 20.7 20.9-68.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2c0-101.7 82.8-184.5 184.6-184.5c49.3 0 95.6 19.2 130.4 54.1c34.8 34.9 54.1 81.2 54.1 130.5c0 101.8-82.8 184.6-184.6 184.6zm101.7-138.2c-5.6-2.8-33.3-16.4-38.5-18.3c-5.1-1.9-8.8-2.8-12.5 2.8c-3.7 5.6-14.4 18.3-17.6 22.1c-3.2 3.7-6.5 4.2-12.1 1.4c-33.3-16.7-55.2-29.8-77.2-67.6c-5.9-10.1 5.9-9.4 16.9-31.3c1.9-3.7.9-6.9-.5-9.7c-1.4-2.8-12.5-30.1-17.1-41.2c-4.5-10.8-9.1-9.3-12.5-9.5c-3.2-.2-6.9-.2-10.6-.2c-3.7 0-9.7 1.4-14.8 6.9c-5.1 5.6-19.4 19-19.4 46.3c0 27.3 19.9 53.7 22.6 57.4c2.8 3.7 39.1 59.7 94.8 83.8c35.2 15.2 49 16.5 66.6 14c10.7-1.6 33.3-13.6 38-26.8c4.6-13.2 4.6-24.5 3.2-26.8c-1.3-2.4-5-3.8-10.5-6.6z"/></svg>
                                        @elseif($platform === 'youtube') <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505a3.017 3.017 0 00-2.122 2.136C0 8.07 0 12 0 12s0 3.93.379 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                        @elseif($platform === 'linkedin') <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    </div>
                </div>
                @endif
            </div>

            {{-- Map Reveal --}}
            @if(isset($contact) && $contact && !empty($mapEmbed))
            <div class="reveal mt-8 overflow-hidden rounded-3xl border-4 border-white shadow-2xl">
                <div class="contact-map transition-all duration-700">
                    {!! $mapEmbed !!}
                </div>
            </div>
            @endif
        </div>

        {{-- ── RIGHT FORM COLUMN ── --}}
        <div class="lg:col-span-1"></div> {{-- Spacer --}}

        <div id="contact-form" class="lg:col-span-6 reveal" style="transition-delay: 200ms;">
            <div class="bg-white p-8 md:p-12 rounded-[2rem] border border-gray-100 shadow-2xl relative overflow-hidden">
                {{-- Decorative Blob --}}
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-50 rounded-full blur-3xl opacity-50"></div>

                @if(session('success'))
                <div class="mb-8 p-5 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-4 text-emerald-800 animate-bounce">
                    <div class="w-10 h-10 bg-emerald-500 text-white rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-black text-lg">Message Sent!</p>
                        <p class="font-medium text-emerald-700/80">{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                <div class="mb-10">
                    <h3 class="text-3xl font-black text-gray-900 mb-3">Send a Message</h3>
                    <p class="text-gray-500 font-medium">Expected response time: Under 24 hours.</p>
                </div>

                <form method="POST" action="{{ route('contact.submit') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   placeholder="John Doe"
                                   class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white outline-none transition-all font-medium">
                            @error('name') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="john@example.com"
                                   class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white outline-none transition-all font-medium">
                            @error('email') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                   placeholder="+1 (555) 000-0000"
                                   class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white outline-none transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Subject</label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                   placeholder="General Inquiry"
                                   class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white outline-none transition-all font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Your Message *</label>
                        <textarea name="message" rows="5" required
                                  placeholder="How can we help you today?"
                                  class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:bg-white outline-none transition-all font-medium resize-none">{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-5 bg-[#013912] hover:bg-emerald-800 text-white font-black rounded-2xl shadow-xl hover:shadow-emerald-900/20 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                        Send Message
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .contact-map iframe,
    .contact-map embed {
        width: 100%;
        min-height: 450px;
        display: block;
    }
</style>
@endpush
