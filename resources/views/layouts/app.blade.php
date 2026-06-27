<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style id="fouc-fix">body:not(.is-ready) > *:not(#page-loader) { opacity: 0 !important; visibility: hidden !important; display: none !important; }</style>
    @php
        $defaultPageTitle = trim($__env->yieldContent('title', config('app.name')));
        $defaultComposedTitle = $defaultPageTitle === config('app.name')
            ? config('app.name')
            : $defaultPageTitle . ' - ' . config('app.name');

        $resolvedTitle = $seoMetaTitle ?? $defaultComposedTitle;
        $resolvedDescription = $seoMetaDescription ?? trim($__env->yieldContent('meta_description', ''));
        $resolvedOgTitle = $seoOgTitle ?? $resolvedTitle;
        $resolvedOgDescription = $seoOgDescription ?? $resolvedDescription;
        $resolvedOgImage = $seoOgImage ?? null;
        $resolvedSeoUrl = $seoUrl ?? url()->current();
    @endphp

    <title>{{ $resolvedTitle }}</title>
    <link rel="icon" type="image/png" href="/favicon.png?v=1">
    <meta name="description" content="{{ $resolvedDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $resolvedOgTitle }}">
    <meta property="og:description" content="{{ $resolvedOgDescription }}">
    <meta property="og:url" content="{{ $resolvedSeoUrl }}">
    @if($resolvedOgImage)
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    @endif

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'fiverr-green': '#1dbf73',
                        'fiverr-dark-green': '#013912',
                        'fiverr-ink': '#ffffff',
                        'fiverr-muted': '#62646a',
                        'fiverr-border': '#e4e5e7'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; padding-top: 80px; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; color: #1a1a1a; }
        input, textarea, select { color: #000 !important; }
        input::placeholder, textarea::placeholder { color: #62646a; }
        
        /* ── Transitions & Animations ── */
        .page-fade-in { animation: fadeIn 0.6s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* ── Scroll Reveal Engine ── */
        .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1); }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }

        /* ── Global Component Styles ── */
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important; }

        .image-zoom-hover { overflow: hidden; }
        .image-zoom-hover img { transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
        .image-zoom-hover:hover img { transform: scale(1.08); }

        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ── Page Loader ── */
        .page-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #003912 0%, #00562b 40%, #004d26 70%, #002a0f 100%);
            transition: opacity .5s ease, visibility .5s ease;
        }

        .page-loader.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        body.is-loading {
            overflow: hidden;
        }
        
        /* The .is-ready class will be added by our script to reveal the page */
        body.is-ready #page-loader {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-logo-wrap {
            position: relative;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
        }

        /* Spinning ring around logo */
        .loader-ring {
            position: absolute;
            inset: -8px;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,.08);
            border-top-color: #1dbf73;
            animation: loaderSpin 1s linear infinite;
        }

        .loader-ring-inner {
            position: absolute;
            inset: 2px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,.04);
            border-bottom-color: rgba(29,191,115,.5);
            animation: loaderSpin 1.6s linear infinite reverse;
        }

        @keyframes loaderSpin {
            to { transform: rotate(360deg); }
        }

        .loader-logo {
            max-width: 72px;
            max-height: 72px;
            object-fit: contain;
            animation: loaderPulse 1.8s ease-in-out infinite;
            filter: drop-shadow(0 0 20px rgba(29,191,115,.35));
        }

        .loader-text-logo {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            letter-spacing: -.02em;
            animation: loaderPulse 1.8s ease-in-out infinite;
            text-shadow: 0 0 30px rgba(29,191,115,.4);
        }

        .loader-text-logo .dot {
            color: #1dbf73;
        }

        @keyframes loaderPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.06); opacity: .85; }
        }

        /* Progress bar */
        .loader-progress-wrap {
            width: 200px;
            height: 3px;
            background: rgba(255,255,255,.1);
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 1.2rem;
        }

        .loader-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #1dbf73, #14a85c, #1dbf73);
            background-size: 200% 100%;
            border-radius: 999px;
            animation: loaderProgress 1.8s ease-in-out forwards, loaderShimmer 1.2s ease-in-out infinite;
        }

        @keyframes loaderProgress {
            0% { width: 0%; }
            30% { width: 45%; }
            60% { width: 70%; }
            80% { width: 85%; }
            100% { width: 100%; }
        }

        @keyframes loaderShimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .loader-label {
            color: rgba(255,255,255,.55);
            font-size: .8rem;
            font-weight: 500;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .loader-dots {
            display: inline-flex;
            gap: 2px;
            margin-left: 2px;
        }

        .loader-dots span {
            animation: loaderDots 1.2s ease-in-out infinite;
        }

        .loader-dots span:nth-child(2) { animation-delay: .2s; }
        .loader-dots span:nth-child(3) { animation-delay: .4s; }

        @keyframes loaderDots {
            0%, 60%, 100% { opacity: .3; }
            30% { opacity: 1; }
        }

        /* Decorative floating particles */
        .loader-particles {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .loader-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(29,191,115,.3);
            border-radius: 50%;
            animation: loaderFloat 3s ease-in-out infinite;
        }

        .loader-particle:nth-child(1) { left: 15%; top: 20%; animation-delay: 0s; animation-duration: 3.2s; }
        .loader-particle:nth-child(2) { left: 75%; top: 15%; animation-delay: .5s; animation-duration: 2.8s; }
        .loader-particle:nth-child(3) { left: 40%; top: 70%; animation-delay: 1s; animation-duration: 3.5s; }
        .loader-particle:nth-child(4) { left: 85%; top: 60%; animation-delay: 1.5s; animation-duration: 2.6s; }
        .loader-particle:nth-child(5) { left: 25%; top: 85%; animation-delay: .8s; animation-duration: 3.1s; }
        .loader-particle:nth-child(6) { left: 60%; top: 40%; animation-delay: 1.2s; animation-duration: 2.9s; }

        @keyframes loaderFloat {
            0%, 100% { transform: translateY(0) scale(1); opacity: .3; }
            50% { transform: translateY(-20px) scale(1.5); opacity: .7; }
        }

        .site-mobile-nav,
        .site-mobile-drawer,
        .mobile-bottom-bar {
            display: none;
        }

        @media (max-width: 1024px) {
            .site-nav {
                min-height: 72px;
            }
        }

        @media (max-width: 767px) {
            .site-mobile-nav {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: .6rem;
                min-height: 56px;
                padding: .6rem .8rem;
                border-bottom: 1px solid #e4e5e7;
                background: #fff;
                position: relative;
                z-index: 60;
            }

            body {
                padding-top: 56px !important;
                padding-bottom: 86px !important;
            }

            .site-mobile-nav-btn {
                display: none !important;
                width: 34px;
                height: 34px;
                border: 0;
                background: transparent;
                color: #5b5f64;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            .site-mobile-brand {
                display: inline-flex;
                align-items: center;
                justify-content: flex-start;
                min-width: 0;
            }

            .site-mobile-brand img {
                max-height: 26px;
                width: auto;
                object-fit: contain;
            }

            .site-mobile-join {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                background: #1dbf73;
                color: #fff;
                border-radius: 50%;
                text-decoration: none;
                transition: all 0.2s ease;
                box-shadow: 0 4px 12px rgba(29, 191, 115, 0.2);
            }
            .site-mobile-join:active {
                background: #14a85c;
                transform: scale(0.92);
            }

            .site-mobile-drawer {
                display: none;
                position: fixed;
                inset: 0;
                background: #fff;
                z-index: 150;
                padding: 70px 1.5rem 2rem;
                overflow-y: auto;
                flex-direction: column;
            }

            body.mobile-nav-open .site-mobile-drawer {
                display: flex;
            }

            body.mobile-nav-open {
                overflow: hidden;
            }

            .site-mobile-drawer-links {
                display: flex;
                flex-direction: column;
                gap: 0;
            }

            .site-mobile-drawer-links a {
                color: #222;
                text-decoration: none;
                font-size: 1.25rem;
                font-weight: 600;
                padding: 1.25rem 0;
                border-bottom: 1px solid #f3f4f6;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }


            .site-nav {
                display: none !important;
            }

            .site-footer-wrap {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            main [style*="max-width:1280px; margin:0 auto; padding:2.5rem 1.5rem;"],
            main [style*="max-width:900px; margin:0 auto; padding:2.5rem 1.5rem;"],
            main [style*="max-width:860px; margin:0 auto; padding:2.5rem 1.5rem;"],
            main [style*="max-width:1280px; margin:0 auto; padding:3rem 1.5rem;"] {
                padding: 1.5rem 1rem !important;
            }

            main [style*="display:grid; grid-template-columns:1fr 1.4fr"],
            main [style*="display:grid; grid-template-columns:1fr 1fr"] {
                grid-template-columns: 1fr !important;
                gap: 1.25rem !important;
            }

            main [style*="display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr));"] {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)) !important;
            }



            .mobile-bottom-bar {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: #fff;
                box-shadow: 0 -4px 12px rgba(0,0,0,0.06);
                z-index: 160;
                padding: 0.6rem 0.5rem;
                align-items: center;
                border-top: 1px solid #e4e5e7;
                padding-bottom: calc(0.6rem + env(safe-area-inset-bottom));
                overflow-x: auto;
                overscroll-behavior-x: contain;
                -webkit-overflow-scrolling: touch;
            }

            .mobile-bottom-bar a {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 5px;
                color: #5b5f64;
                text-decoration: none;
                min-width: 76px;
                flex: 1 0 auto;
                font-size: 0.7rem;
                font-weight: 600;
                white-space: nowrap;
                transition: color 0.15s ease;
            }

            .mobile-bottom-bar a.active,
            .mobile-bottom-bar a:active {
                color: #1a1a1a;
            }

            .mobile-bottom-bar-icon {
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #2c2f33;
            }

            .mobile-bottom-bar-icon svg {
                width: 22px;
                height: 22px;
                stroke-width: 1.7;
                display: block;
            }

            .mobile-bottom-bar-icon img {
                width: 22px;
                height: 22px;
                object-fit: contain;
            }
        }

        @media (max-width: 640px) {
            .site-contact-btn {
                padding-left: .85rem;
                padding-right: .85rem;
            }
        }

    </style>

    @stack('styles')
</head>
<body class="bg-white text-fiverr-ink is-loading">

<!-- ── Page Loader ── -->
<div id="page-loader" class="page-loader" aria-hidden="true">
    <div class="loader-particles">
        <div class="loader-particle"></div>
        <div class="loader-particle"></div>
        <div class="loader-particle"></div>
        <div class="loader-particle"></div>
        <div class="loader-particle"></div>
        <div class="loader-particle"></div>
    </div>

    <div class="loader-logo-wrap">
        <div class="loader-ring"></div>
        <div class="loader-ring-inner"></div>
        @if(isset($siteLogo) && $siteLogo && $siteLogo->logo_path)
        <img src="{{ Storage::url($siteLogo->logo_path) }}" alt="Loading" class="loader-logo">
        @endif
    </div>

    <div class="loader-progress-wrap">
        <div class="loader-progress-bar"></div>
    </div>

    <p class="loader-label">
        Loading<span class="loader-dots"><span>.</span><span>.</span><span>.</span></span>
    </p>
</div>
<header class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-fiverr-border">
    <nav class="site-mobile-nav" aria-label="Mobile navigation">
        {{-- Removed sidebar toggle --}}

        <a href="{{ route('home') }}" class="site-mobile-brand" aria-label="Home">
            @if(isset($siteLogo) && $siteLogo && $siteLogo->logo_path)
            <img src="{{ Storage::url($siteLogo->logo_path) }}" alt="{{ $siteLogo->alt_text ?: config('app.name') }}">
            @else
            <span class="text-xl font-black tracking-tight text-gray-900">{{ config('app.name') }}<span class="text-fiverr-green">.</span></span>
            @endif
        </a>

        <!-- <a href="{{ route('contact') }}" class="site-mobile-join" aria-label="Contact us">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"></path>
            </svg>
        </a> -->
    </nav>

    <nav class="site-nav max-w-[1400px] mx-auto px-6 min-h-20 py-3 hidden md:flex flex-wrap items-center gap-3">
        <a href="{{ route('home') }}" class="site-nav-brand whitespace-nowrap order-1 inline-flex items-center">
            @if(isset($siteLogo) && $siteLogo && $siteLogo->logo_path)
            <img src="{{ Storage::url($siteLogo->logo_path) }}" alt="{{ $siteLogo->alt_text ?: config('app.name') }}" class="h-12 md:h-14 w-auto object-contain">
            @else
            <span class="text-3xl font-black tracking-tight text-gray-900">{{ config('app.name') }}<span class="text-fiverr-green">.</span></span>
            @endif
        </a>

        <form method="GET" action="{{ route('services') }}" class="order-3 w-full md:order-2 md:flex-1 md:max-w-xl md:mx-6">
            <div class="flex items-center bg-white border border-fiverr-border rounded-md overflow-hidden">
                <input
                    type="text"
                    id="navbar-search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Search services..."
                    class="w-full px-4 py-2.5 text-sm text-gray-800 border-0 focus:ring-0"
                >
                <button type="submit" class="px-4 py-2.5 text-gray-600 hover:text-gray-900 transition-colors" aria-label="Search services">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
            </div>
        </form>

        @if(isset($social) && $social)
        <div class="order-3 md:order-3 hidden lg:flex lg:ml-auto items-center gap-1.5 pr-1">
            @if($social->instagram)
            <a href="{{ $social->instagram }}" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram" class="w-7 h-7 inline-flex items-center justify-center rounded text-gray-700 hover:text-black hover:bg-white-100 transition-colors">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5.2" stroke-width="2"></rect>
                    <circle cx="12" cy="12" r="4.1" stroke-width="2"></circle>
                    <circle cx="17.6" cy="6.5" r="1.1" fill="currentColor" stroke="none"></circle>
                </svg>
            </a>
            @endif

            @if($social->linkedin)
            <a href="{{ $social->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn" class="w-7 h-7 inline-flex items-center justify-center rounded text-gray-700 hover:text-black hover:bg-white-100 transition-colors">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M6.73 8.58A1.73 1.73 0 1 0 6.7 5.12a1.73 1.73 0 0 0 .03 3.46zM5.2 9.87h3V19h-3zM10.02 9.87h2.87v1.24h.04c.4-.76 1.37-1.56 2.82-1.56 3.01 0 3.57 1.98 3.57 4.56V19h-3v-4.29c0-1.02-.02-2.34-1.43-2.34-1.43 0-1.65 1.12-1.65 2.27V19h-3V9.87z"></path>
                </svg>
            </a>
            @endif

            @if($social->facebook)
            <a href="{{ $social->facebook }}" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" class="w-7 h-7 inline-flex items-center justify-center rounded text-gray-700 hover:text-black hover:bg-white-100 transition-colors">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M13.6 20.5v-7.1h2.4l.36-2.78H13.6V8.83c0-.8.23-1.35 1.38-1.35h1.47V5a18.7 18.7 0 0 0-2.14-.11c-2.12 0-3.57 1.29-3.57 3.67v2.05H8.4v2.78h2.4v7.1h2.8z"></path>
                </svg>
            </a>
            @endif

            @if($social->twitter)
            <a href="{{ $social->twitter }}" target="_blank" rel="noopener" aria-label="X" title="X" class="w-7 h-7 inline-flex items-center justify-center rounded text-gray-700 hover:text-black hover:bg-gray-100 transition-colors">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M18.9 3H21l-6.85 7.82L22 21h-6.14l-4.81-6.3L5.53 21H3.4l7.33-8.38L3 3h6.3l4.35 5.76L18.9 3zm-1.08 16.2h1.17L8.65 4.73H7.4L17.82 19.2z"></path>
                </svg>
            </a>
            @endif

            @if($social->youtube)
            <a href="{{ $social->youtube }}" target="_blank" rel="noopener" aria-label="YouTube" title="YouTube" class="w-7 h-7 inline-flex items-center justify-center rounded text-gray-700 hover:text-black hover:bg-gray-100 transition-colors">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M21.6 8.2a2.9 2.9 0 0 0-2.05-2.05C17.77 5.6 12 5.6 12 5.6s-5.77 0-7.55.55A2.9 2.9 0 0 0 2.4 8.2C1.85 10 1.85 12 1.85 12s0 2 .55 3.8a2.9 2.9 0 0 0 2.05 2.05c1.78.55 7.55.55 7.55.55s5.77 0 7.55-.55a2.9 2.9 0 0 0 2.05-2.05c.55-1.8.55-3.8.55-3.8s0-2-.55-3.8zM9.9 15.2V8.8L15.6 12 9.9 15.2z"></path>
                </svg>
            </a>
            @endif

            @if($social->whatsapp)
            <a href="https://wa.me/966592639484" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp" class="w-7 h-7 inline-flex items-center justify-center rounded text-gray-700 hover:text-black hover:bg-gray-100 transition-colors">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12.04 3.2A8.76 8.76 0 0 0 4.5 16.37L3.3 20.8l4.55-1.18a8.75 8.75 0 1 0 4.2-16.42zm0 15.9a7.13 7.13 0 0 1-3.63-.99l-.26-.15-2.7.7.72-2.63-.17-.27a7.13 7.13 0 1 1 6.04 3.34zm3.91-5.36c-.21-.1-1.24-.61-1.43-.67-.19-.07-.33-.1-.47.1-.14.2-.54.67-.66.8-.12.13-.24.15-.45.05-.21-.1-.87-.32-1.66-1.02-.61-.54-1.02-1.2-1.14-1.4-.12-.2-.01-.31.09-.41.09-.09.21-.24.31-.36.1-.12.14-.2.21-.34.07-.14.03-.25-.02-.35-.05-.1-.47-1.13-.64-1.55-.17-.4-.35-.35-.47-.36h-.4c-.14 0-.35.05-.53.25-.19.2-.72.7-.72 1.71 0 1 .74 1.97.84 2.11.1.14 1.45 2.2 3.51 3.08.49.21.87.33 1.17.43.49.16.94.14 1.29.08.39-.06 1.24-.5 1.42-.98.18-.48.18-.89.12-.98-.06-.08-.19-.13-.4-.23z"></path>
                </svg>
            </a>
            @endif
        </div>
        @endif

        <a href="{{ route('contact') }}" class="site-contact-btn order-2 md:order-4 ml-auto lg:ml-0 px-4 md:px-5 py-2 border border-fiverr-green text-fiverr-green rounded hover:bg-fiverr-green hover:text-white transition-colors font-semibold text-sm whitespace-nowrap">
            Contact
        </a>
    </nav>
</header>

<div id="site-mobile-drawer" class="site-mobile-drawer" aria-label="Mobile menu">
    <div class="mb-6 pb-6 border-b border-gray-100 flex justify-center">
        @if(isset($siteLogo) && $siteLogo && $siteLogo->logo_path)
            <img src="{{ Storage::url($siteLogo->logo_path) }}" alt="{{ config('app.name') }}" class="h-10 w-auto object-contain">
        @else
            <span class="text-2xl font-black tracking-tight text-gray-900">{{ config('app.name') }}<span class="text-fiverr-green">.</span></span>
        @endif
    </div>
    <div class="site-mobile-drawer-links">
        @if(isset($heroNavItems) && $heroNavItems->count())
            @foreach($heroNavItems as $item)
                <a href="{{ $item->url }}" @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif>{{ $item->label }}</a>
            @endforeach
        @else
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('products') }}">Products</a>
            <a href="{{ route('projects') }}">Projects</a>
            <a href="{{ route('gallery') }}">Gallery</a>
            <a href="{{ route('blog.index') }}">Blog</a>
            <a href="{{ route('contact') }}">Contact</a>
        @endif
    </div>
</div>

<main>
    @yield('content')
</main>

<footer class="hidden md:block border-t border-gray-200 py-16 bg-white mt-20">
    <div class="site-footer-wrap max-w-[1400px] mx-auto px-4 md:px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 mb-4 md:mb-14">
            <!-- Company Logo Section -->
            <div>
                @if(isset($siteLogo) && $siteLogo && $siteLogo->logo_path)
                <div class="mb-6">
                    <img src="{{ Storage::url($siteLogo->logo_path) }}" alt="{{ config('app.name') }}" class="max-w-[180px] max-h-[80px] object-contain mb-4">
                </div>
                @else
                <div class="mb-6">
                    <span class="text-3xl font-black text-gray-900">{{ config('app.name') }}<span class="text-gray-400">.</span></span>
                </div>
                @endif
                @if(isset($about) && $about->footer_description)
                <p class="text-sm text-gray-500">
                    {{ $about->footer_description }}
                </p>
                @endif
            </div>

            @foreach($footer as $f_cat)
                @foreach($f_cat->links->chunk(6) as $chunkIndex => $chunk)
                <div>
                    <h4 class="font-bold text-gray-800 mb-5 min-h-[1.5rem]">
                        {{ $chunkIndex === 0 ? $f_cat->name : '' }}
                    </h4>
                    <ul class="space-y-3 text-gray-500 text-sm">
                        @foreach($chunk as $f_link)
                        <li>
                            <a class="hover:underline" href="{{ $f_link->url }}" @if($f_link->open_in_new_tab) target="_blank" rel="noopener" @endif>
                                {{ $f_link->label }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            @endforeach
        </div>

        <div class="pt-6 md:pt-8 border-t border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6 pb-5 md:pb-0">
            <div class="flex items-center gap-4">
                <p class="text-xs text-gray-400">&copy; {{ date('Y') }} All rights reserved.</p>
            </div>

            @if(isset($social) && $social)
            <div class="flex items-center gap-4">
                @if($social->instagram)
                <a href="{{ $social->instagram }}" target="_blank" rel="noopener" aria-label="Instagram" title="Instagram" class="text-[#2f3137] hover:text-black transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5.2" stroke-width="2"></rect>
                        <circle cx="12" cy="12" r="4.1" stroke-width="2"></circle>
                        <circle cx="17.6" cy="6.5" r="1.1" fill="currentColor" stroke="none"></circle>
                    </svg>
                </a>
                @endif

                @if($social->linkedin)
                <a href="{{ $social->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn" class="text-[#2f3137] hover:text-black transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M6.73 8.58A1.73 1.73 0 1 0 6.7 5.12a1.73 1.73 0 0 0 .03 3.46zM5.2 9.87h3V19h-3zM10.02 9.87h2.87v1.24h.04c.4-.76 1.37-1.56 2.82-1.56 3.01 0 3.57 1.98 3.57 4.56V19h-3v-4.29c0-1.02-.02-2.34-1.43-2.34-1.43 0-1.65 1.12-1.65 2.27V19h-3V9.87z"></path>
                    </svg>
                </a>
                @endif

                @if($social->facebook)
                <a href="{{ $social->facebook }}" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook" class="text-[#2f3137] hover:text-black transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M13.6 20.5v-7.1h2.4l.36-2.78H13.6V8.83c0-.8.23-1.35 1.38-1.35h1.47V5a18.7 18.7 0 0 0-2.14-.11c-2.12 0-3.57 1.29-3.57 3.67v2.05H8.4v2.78h2.4v7.1h2.8z"></path>
                    </svg>
                </a>
                @endif

                @if($social->twitter)
                <a href="{{ $social->twitter }}" target="_blank" rel="noopener" aria-label="X" title="X" class="text-[#2f3137] hover:text-black transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M18.9 3H21l-6.85 7.82L22 21h-6.14l-4.81-6.3L5.53 21H3.4l7.33-8.38L3 3h6.3l4.35 5.76L18.9 3zm-1.08 16.2h1.17L8.65 4.73H7.4L17.82 19.2z"></path>
                    </svg>
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</footer>

<nav class="mobile-bottom-bar hide-scrollbar">
    @if(isset($heroNavItems) && $heroNavItems->count())
        @php
            $count = $heroNavItems->count();
            $mainItems = $heroNavItems->take(4);
            $hasMenu = $count > 4;
        @endphp

        @foreach($mainItems->slice(0, 2) as $item)
            <a href="{{ $item->url }}" class="{{ request()->url() == rtrim($item->url, '/') ? 'active' : '' }}" @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif>
                <span class="mobile-bottom-bar-icon" aria-hidden="true">
                    @if($item->icon_path)
                    <img src="{{ Storage::url($item->icon_path) }}" alt="{{ $item->label }}">
                    @else
                    {!! $heroNavIcons[$item->icon_key] ?? '' !!}
                    @endif
                </span>
                <span>{{ $item->label }}</span>
            </a>
        @endforeach

        @if($hasMenu)
            <button type="button" id="bottom-bar-menu-toggle" class="bottom-bar-menu-btn flex flex-col items-center justify-center gap-1 min-w-[76px] flex-1">
                <span class="w-11 h-11 rounded-full bg-white-100 flex items-center justify-center text-gray-700 shadow-sm" style="transition: all 0.2s ease;">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                </span>
                <span class="text-[0.7rem] font-semibold text-[#5b5f64]">Menu</span>
            </button>
        @endif

        @foreach($mainItems->slice(2, 2) as $item)
            <a href="{{ $item->url }}" class="{{ request()->url() == rtrim($item->url, '/') ? 'active' : '' }}" @if($item->open_in_new_tab) target="_blank" rel="noopener" @endif>
                <span class="mobile-bottom-bar-icon" aria-hidden="true">
                    @if($item->icon_path)
                    <img src="{{ Storage::url($item->icon_path) }}" alt="{{ $item->label }}">
                    @else
                    {!! $heroNavIcons[$item->icon_key] ?? '' !!}
                    @endif
                </span>
                <span>{{ $item->label }}</span>
            </a>
        @endforeach
        
        {{-- Handle the case where we have exactly 3 or 4 items and NO menu --}}
        @if(!$hasMenu && $mainItems->count() > 4) {{-- unreachable but for safety --}}
        @endif
    @endif
</nav>

<script>
(() => {
    const menuBtn = document.getElementById('site-mobile-nav-toggle');
    const bottomMenuBtn = document.getElementById('bottom-bar-menu-toggle');
    const drawer = document.getElementById('site-mobile-drawer');

    function toggleMenu() {
        const isOpen = document.body.classList.toggle('mobile-nav-open');
        if (menuBtn) menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        
        // Header icons
        const hamburger = document.getElementById('hamburger-icon');
        const close = document.getElementById('close-icon');
        if (hamburger && close) {
            if (isOpen) {
                hamburger.classList.add('hidden');
                close.classList.remove('hidden');
            } else {
                hamburger.classList.remove('hidden');
                close.classList.add('hidden');
            }
        }

        // Bottom bar icon swap
        if (bottomMenuBtn) {
            const iconSpan = bottomMenuBtn.querySelector('span:first-child');
            if (iconSpan) {
                if (isOpen) {
                    iconSpan.classList.remove('bg-white-100', 'text-white-700');
                    iconSpan.classList.add('bg-green-600', 'text-white');
                    iconSpan.innerHTML = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
                } else {
                    iconSpan.classList.remove('bg-green-600', 'text-white');
                    iconSpan.classList.add('bg-white-100', 'text-white-700');
                    iconSpan.innerHTML = '<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>';
                }
            }
        }
    }

    if (menuBtn) menuBtn.addEventListener('click', toggleMenu);
    if (bottomMenuBtn) bottomMenuBtn.addEventListener('click', toggleMenu);

    if (drawer) {
        drawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (document.body.classList.contains('mobile-nav-open')) {
                    toggleMenu();
                }
            });
        });
    }
})();
</script>

<script>
// ── Global Scroll Reveal ──
(() => {
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, observerOptions);

    // Apply reveal to sections and any element with .reveal class
    document.querySelectorAll('section, .reveal, .card-hover').forEach(el => {
        el.classList.add('reveal');
        observer.observe(el);
    });
})();

// ── Page loader dismiss ──
(() => {
    document.body.classList.add('is-ready');
    const loader = document.getElementById('page-loader');
    if (!loader) return;

    function hideLoader() {
        loader.classList.add('is-hidden');
        document.body.classList.remove('is-loading');
        setTimeout(() => loader.remove(), 600);
    }

    window.addEventListener('load', () => {
        setTimeout(hideLoader, 400);
    });
    setTimeout(hideLoader, 4000);
})();
</script>

@stack('scripts')
</body>
</html>
