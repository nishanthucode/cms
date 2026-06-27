@extends('layouts.app')
@section('title', 'Services')

@push('styles')
    <style>
        .page-header {
            background: linear-gradient(135deg, #004d26 0%, #1dbf73 100%);
            padding: 3rem 1.5rem 2rem;
            text-align: center;
            border-bottom: 1px solid #eaeaea;
            margin-bottom: 3rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .page-subtitle {
            font-size: 1.1rem;
            color: #e8f5e9;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .services-container {
            max-width: 1200px;
            margin: 0 auto 5rem;
            padding: 0 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #f0f0f0;
            overflow: hidden;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .service-image {
            height: 200px;
            width: 100%;
            background: #fdfdfd;
            overflow: hidden;
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .service-content {
            padding: 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .service-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 1rem;
        }

        .service-text {
            font-size: 1rem;
            line-height: 1.6;
            color: #666;
            margin-bottom: 2rem;
        }

        .inquiry-btn {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #1cb16b;
            font-weight: 700;
            text-decoration: none;
        }

        .animate-up {
            animation: fadeUp 0.6s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
            opacity: 0;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endpush

@section('content')
    <div class="page-header">
        <h5 class="page-title animate-up" style="animation-delay: 0.1s;">Our Services</h5>
        <!-- <p class="page-subtitle animate-up" style="animation-delay: 0.2s;">Comprehensive solutions for construction, engineering, and architectural projects.</p> -->
    </div>

    <div class="services-container">
        @forelse($services as $index => $service)
            <div class="service-card animate-up" style="animation-delay: {{ 0.3 + ($index * 0.1) }}s;">
                @if($service->cover_image_path)
                    <div class="service-image">
                        <img src="{{ Storage::url($service->cover_image_path) }}" alt="{{ $service->title }}">
                    </div>
                @endif
                <div class="service-content">
                    <h2 class="service-title">{{ $service->title }}</h2>
                    <div class="service-text">
                        {!! Str::limit(strip_tags($service->description), 160) !!}
                    </div>
                    <div style="margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <a href="{{ route('contact') }}" class="inquiry-btn flex-shrink-0" style="margin-top: 0; white-space: nowrap;">
                            Inquire Now <span>→</span>
                        </a>
                        @if(isset($social) && $social->whatsapp)
                        <a href="https://wa.me/966592639484" target="_blank" rel="noopener" aria-label="Order on WhatsApp" class="flex items-center group shadow-[0_2px_8px_rgba(0,0,0,0.06)] hover:shadow-[0_4px_12px_rgba(0,0,0,0.12)] transition-shadow ml-auto" style="text-decoration: none;">
                            <div class="relative z-10 flex items-center justify-center w-[42px] h-[42px] bg-[#f4f4f4] rounded-full border border-gray-100 shadow-sm">
                                <svg class="w-6 h-6 text-[#5cb85c]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"></path>
                                </svg>
                            </div>
                            <div class="bg-[#5cb85c] group-hover:bg-[#4ea84e] transition-colors py-[6px] pr-4 pl-5 rounded-r-[4px] -ml-3 flex items-center">
                                <div class="text-[0.75rem] font-bold text-white leading-[1.1] tracking-wide text-left">
                                    Order On<br>WhatsApp
                                </div>
                            </div>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-gray-500">No services found.</p>
            </div>
        @endforelse
    </div>
@endsection