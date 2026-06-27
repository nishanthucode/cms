<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — CMS</title>
    <link rel="icon" type="image/png" href="/favicon.png?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --purple:       #6366f1;
            --purple-dk:    #4f46e5;
            --purple-lt:    #eef2ff;
            --purple-mid:   #c7d2fe;
            --bg:           #f8f9fd;
            --white:        #ffffff;
            --ink:          #1e293b;
            --ink2:         #475569;
            --ink3:         #94a3b8;
            --border:       #e2e8f0;
            --sidebar-w:    260px;
            --topbar-h:     64px;
            --radius:       12px;
            --shadow:       0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            --shadow-md:    0 4px 24px rgba(99,102,241,.15);
            /* Status colors */
            --green:        #10b981;  --green-lt: #d1fae5;
            --yellow:       #f59e0b;  --yellow-lt:#fef3c7;
            --red:          #ef4444;  --red-lt:   #fee2e2;
            --blue:         #3b82f6;  --blue-lt:  #dbeafe;
            --orange:       #f97316;  --orange-lt:#ffedd5;
            --teal:         #14b8a6;  --teal-lt:  #ccfbf1;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--ink);
            font-size: 14px;
            line-height: 1.5;
            overflow-x: hidden;
            overflow-wrap: anywhere;
        }

        a { text-decoration: none; color: inherit; }

        /* ══════════════════════════════════════════
           SIDEBAR
        ══════════════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--white);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-logo {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .logo-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .logo-text {
            font-size: 1rem;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .logo-sub {
            font-size: .65rem;
            color: var(--ink3);
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        /* User card in sidebar */
        .sidebar-user {
            margin: 1rem 1rem .25rem;
            background: var(--purple-lt);
            border-radius: var(--radius);
            padding: .875rem 1rem;
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: .8rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-name {
            font-size: .82rem;
            font-weight: 600;
            color: var(--ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: .68rem;
            color: var(--purple);
            text-transform: capitalize;
            font-weight: 500;
        }

        /* Nav sections */
        .nav-section {
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink3);
            padding: 1.1rem 1.5rem .35rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem 1rem;
            margin: .1rem .75rem;
            border-radius: 10px;
            font-size: .83rem;
            font-weight: 500;
            color: var(--ink2);
            transition: all .18s ease;
            cursor: pointer;
        }

        .nav-item:hover {
            background: var(--purple-lt);
            color: var(--purple);
        }

        .nav-item.active {
            background: var(--purple-lt);
            color: var(--purple);
            font-weight: 600;
        }

        .nav-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            flex-shrink: 0;
            transition: all .18s;
        }

        /* Each nav item gets a unique icon color */
        .nav-item.active .nav-icon,
        .nav-item:hover .nav-icon {
            box-shadow: 0 4px 10px rgba(99,102,241,.25);
        }

        .ic-purple  { background: #eef2ff; color: #6366f1; }
        .ic-blue    { background: #dbeafe; color: #3b82f6; }
        .ic-green   { background: #d1fae5; color: #10b981; }
        .ic-yellow  { background: #fef3c7; color: #f59e0b; }
        .ic-red     { background: #fee2e2; color: #ef4444; }
        .ic-orange  { background: #ffedd5; color: #f97316; }
        .ic-teal    { background: #ccfbf1; color: #14b8a6; }
        .ic-pink    { background: #fce7f3; color: #ec4899; }
        .ic-indigo  { background: #e0e7ff; color: #6366f1; }
        .ic-cyan    { background: #cffafe; color: #06b6d4; }

        /* Sidebar logout */
        .sidebar-footer {
            padding: .75rem;
            border-top: 1px solid var(--border);
            margin-top: auto;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: .65rem;
            width: 100%;
            padding: .6rem 1rem;
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 500;
            color: var(--red);
            background: #fff5f5;
            border: none;
            cursor: pointer;
            transition: background .18s;
        }
        .btn-logout:hover { background: var(--red-lt); }

        /* ══════════════════════════════════════════
           MAIN AREA
        ══════════════════════════════════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -.02em;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        /* Search bar in topbar */
        .topbar-search {
            display: flex;
            align-items: center;
            gap: .5rem;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: .45rem .875rem;
            font-size: .82rem;
            color: var(--ink3);
            min-width: 200px;
        }

        /* Topbar action buttons */
        .topbar-btn {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: var(--bg);
            border: 1.5px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            font-size: .9rem;
            color: var(--ink2);
            transition: all .18s;
        }
        .topbar-btn:hover { background: var(--purple-lt); border-color: var(--purple-mid); color: var(--purple); }
        .topbar-btn-active { background: var(--purple-lt) !important; border-color: var(--purple-mid) !important; color: var(--purple) !important; }

        .sidebar-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--bg);
            border: 1.5px solid var(--border);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.25rem;
            color: var(--ink2);
            transition: all .18s;
        }

        /* ══════════════════════════════════════════
           CONTENT
        ══════════════════════════════════════════ */
        main {
            flex: 1;
            padding: 1.5rem;
        }

        /* ══════════════════════════════════════════
           CARDS
        ══════════════════════════════════════════ */
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .card-hover {
            transition: box-shadow .2s, transform .2s;
        }
        .card-hover:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
            transform: translateY(-2px);
        }

        /* ══════════════════════════════════════════
           BUTTONS
        ══════════════════════════════════════════ */
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: .82rem;
            padding: .6rem 1.25rem;
            cursor: pointer;
            transition: opacity .18s, transform .15s, box-shadow .18s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 4px 14px rgba(99,102,241,.3);
            white-space: nowrap;
        }
        .btn-primary:hover {
            opacity: .92;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(99,102,241,.4);
        }

        .btn-outline {
            background: transparent;
            color: var(--purple);
            border: 1.5px solid var(--purple-mid);
            border-radius: 10px;
            font-weight: 500;
            font-size: .82rem;
            padding: .58rem 1.2rem;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
        }
        .btn-outline:hover { background: var(--purple-lt); }

        .btn-ghost {
            background: var(--bg);
            color: var(--ink2);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: .8rem;
            padding: .5rem 1rem;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
        }
        .btn-ghost:hover { border-color: var(--purple-mid); color: var(--purple); background: var(--purple-lt); }

        /* ══════════════════════════════════════════
           FORM INPUTS
        ══════════════════════════════════════════ */
        label {
            font-size: .75rem;
            font-weight: 600;
            color: var(--ink2);
            letter-spacing: .01em;
            display: block;
            margin-bottom: .35rem;
        }

        input, textarea, select {
            background: var(--bg) !important;
            border: 1.5px solid var(--border) !important;
            color: var(--ink) !important;
            border-radius: 10px;
            font-size: .85rem;
            font-family: 'Inter', sans-serif;
            transition: border-color .18s, box-shadow .18s;
            width: 100%;
            padding: .6rem .9rem;
        }

        input:focus, textarea:focus, select:focus {
            border-color: var(--purple) !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12) !important;
            background: #fff !important;
        }

        input::placeholder, textarea::placeholder { color: var(--ink3); }

        /* ══════════════════════════════════════════
           TABLES
        ══════════════════════════════════════════ */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 0 -1.5rem;
            padding: 0 1.5rem;
        }

        table { border-collapse: collapse; width: 100%; min-width: 600px; }

        thead tr {
            background: var(--bg);
            border-bottom: 2px solid var(--border);
        }

        th {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--ink3);
            padding: .75rem 1.25rem;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #fafbff; }

        td { padding: .875rem 1.25rem; font-size: .85rem; color: var(--ink2); white-space: nowrap; }
        td select { width: max-content !important; min-width: 110px; }

        /* ══════════════════════════════════════════
           BADGES
        ══════════════════════════════════════════ */
        .badge {
            display: inline-flex;
            align-items: center;
            font-size: .7rem;
            font-weight: 600;
            padding: .25rem .7rem;
            border-radius: 20px;
            letter-spacing: .02em;
            white-space: nowrap;
        }
        .badge-green  { background: var(--green-lt);  color: #065f46; }
        .badge-red    { background: var(--red-lt);    color: #991b1b; }
        .badge-yellow { background: var(--yellow-lt); color: #92400e; }
        .badge-blue   { background: var(--blue-lt);   color: #1e40af; }
        .badge-gray   { background: #f1f5f9;          color: var(--ink3); }
        .badge-purple { background: var(--purple-lt); color: var(--purple-dk); }

        /* ══════════════════════════════════════════
           MISC UTILITIES
        ══════════════════════════════════════════ */
        .section-label {
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink3);
        }

        .alert-success {
            background: var(--green-lt);
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .84rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1rem;
        }

        .alert-error {
            background: var(--red-lt);
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .84rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        /* Table action links */
        a.table-action {
            color: var(--purple);
            font-size: .8rem;
            font-weight: 500;
            text-decoration: none;
            padding: .25rem .6rem;
            border-radius: 6px;
            transition: background .15s;
        }
        a.table-action:hover { background: var(--purple-lt); }

        button.table-action-del {
            background: none;
            border: none;
            color: var(--ink3);
            font-size: .8rem;
            font-weight: 500;
            cursor: pointer;
            padding: .25rem .6rem;
            border-radius: 6px;
            transition: all .15s;
            font-family: 'Inter', sans-serif;
        }
        button.table-action-del:hover { background: var(--red-lt); color: var(--red); }

        /* Stat cards */
        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .stat-number {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.2;
            letter-spacing: -.03em;
        }

        .stat-label {
            font-size: .75rem;
            font-weight: 600;
            color: var(--ink3);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-top: .4rem;
        }

        .stat-icon {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            opacity: 0.8;
        }

        /* Page fade-in */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        main > * { animation: fadeUp .28s ease forwards; }

        /* Scrollbar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--ink3); }

        /* Divider */
        hr { border: none; border-top: 1px solid var(--border); }

        /* ══════════════════════════════════════════
           PAGINATION
        ══════════════════════════════════════════ */
        nav[role="navigation"] {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.85rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        nav[role="navigation"] p {
            display: none;
        }
        nav[role="navigation"] div > span.relative.z-0.inline-flex,
        nav[role="navigation"] .flex {
            display: inline-flex;
            border-radius: var(--radius);
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid var(--border);
        }
        nav[role="navigation"] a,
        nav[role="navigation"] span {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 0.85rem;
            text-decoration: none;
            color: var(--ink2);
            background-color: var(--white);
            border-right: 1px solid var(--border);
            min-width: 38px;
            font-weight: 500;
        }
        nav[role="navigation"] a:hover {
            background-color: var(--purple-lt);
            color: var(--purple);
        }
        nav[role="navigation"] span:last-child,
        nav[role="navigation"] a:last-child {
            border-right: none;
        }
        /* Active page indicator */
        nav[role="navigation"] span[aria-current="page"] > span {
            background-color: var(--purple-lt);
            color: var(--purple);
            font-weight: 600;
            border-right: none;
        }
        nav[role="navigation"] svg {
            width: 1.15rem;
            height: 1.15rem;
        }
        /* Hide duplicate mobile pagination */
        nav[role="navigation"] .flex.justify-between.flex-1 {
            display: none !important;
        }
        nav[role="navigation"] div.hidden {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            align-items: center;
        }

        @media (min-width: 640px) {
            nav[role="navigation"] div.hidden {
                flex-direction: row;
                justify-content: space-between;
                width: 100%;
            }
        }

        /* ══════════════════════════════════════════
           MOBILE RESPONSIVENESS
        ══════════════════════════════════════════ */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(2px);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        body.sidebar-open .overlay {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 1024px) {
            :root {
                --sidebar-w: 260px;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .main-wrap {
                margin-left: 0;
                width: 100%;
                max-width: 100vw;
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
                box-shadow: 20px 0 50px rgba(0,0,0,0.1);
            }

            .sidebar-toggle {
                display: flex !important;
            }

            .topbar {
                padding: 0 1rem;
            }

            .topbar-search {
                display: none; /* Hide search on mobile */
            }
            
            #live-preview-btn {
                display: none; /* Hide Live Preview text button on tablet/mobile */
            }

            main {
                padding: 1rem;
                width: 100%;
                max-width: 100vw;
                overflow-x: hidden;
            }

            .topbar-title {
                font-size: 1.1rem;
            }

            .header-actions {
                display: flex;
                align-items: center;
                justify-content: flex-end;
                flex-wrap: wrap;
                gap: .5rem;
            }

            .header-actions > * {
                flex: 0 0 auto;
            }

            main [style*="grid-template-columns"] {
                grid-template-columns: minmax(0, 1fr) !important;
                gap: .9rem !important;
            }

            main [style*="display:flex; align-items:center; justify-content:space-between;"] {
                flex-wrap: wrap;
                gap: .75rem;
            }

            .card:has(table) {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                padding: .55rem .75rem;
                min-height: var(--topbar-h);
                height: auto;
            }

            .topbar-right .topbar-btn:not([title="Notifications"]) {
                display: none;
            }
            
            .header-actions {
                display: flex;
            }
            
            .header-actions > span {
                display: none !important;
            }

            .topbar-title {
                font-size: 1rem;
                max-width: 120px;
            }

            .header-actions .btn-primary,
            .header-actions .btn-outline,
            .header-actions .btn-ghost {
                padding: .45rem .7rem;
                font-size: .72rem;
            }

            .btn-primary {
                padding: .5rem .8rem;
                font-size: .75rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="">

<div class="overlay" onclick="toggleSidebar()"></div>

{{-- ════════════════════════════════════════════════════ --}}
{{-- SIDEBAR                                              --}}
{{-- ════════════════════════════════════════════════════ --}}
<aside class="sidebar" id="sidebar">

    {{-- Logo --}}
    <!-- <div class="sidebar-logo">
        <div class="logo-icon">C</div>
        <div style="flex:1;">
            <div class="logo-text"></div>
            <div class="logo-sub">Admin Dashboard</div>
        </div>
        <div class="sidebar-toggle" onclick="toggleSidebar()" style="border:none; background:none; font-size:1.5rem; color:var(--ink3); cursor:pointer;" id="sidebar-close-btn">
            &times;
        </div>
    </div> -->

    {{-- User --}}
    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div style="min-width:0;">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ auth()->user()->role === 'super_admin' ? 'Admin' : ucfirst(auth()->user()->role) }}</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav style="flex:1; padding:.5rem 0 1rem;">

        <div class="nav-section">Main</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon ic-purple">⊞</span>
            Dashboard
        </a>

        <div class="nav-section">Content</div>

        @foreach([
            ['admin.about.index',        'ic-purple', 'ℹ', 'About Us'],
            ['admin.sliders.index',      'ic-blue',   '▤', 'Hero Sliders'],
            ['admin.hero-nav-items.index','ic-indigo','▥', 'Navbar'],
            ['admin.logos.index',        'ic-teal',   '◉', 'Logos'],
            ['admin.services.index',     'ic-orange', '◈', 'Services'],
            ['admin.products.index',     'ic-green',  '▣', 'Products'],
            ['admin.blog.index',         'ic-pink',   '✦', 'Blog Posts'],
            ['admin.gallery.index',      'ic-cyan',   '⊡', 'Gallery'],
            ['admin.clients.index',      'ic-indigo', '◆', 'Clients'],
            ['admin.projects.index',     'ic-yellow', '◧', 'Projects'],
            ['admin.testimonials.index', 'ic-purple', '★', 'Testimonials'],
            ['admin.footer.index',       'ic-indigo', '↡', 'Footer Navigation'],
        ] as [$route, $ic, $icon, $label])
        <a href="{{ route($route) }}"
           class="nav-item {{ request()->routeIs(str_replace('.index', '', $route).'*') ? 'active' : '' }}">
            <span class="nav-icon {{ $ic }}">{{ $icon }}</span>
            {{ $label }}
        </a>
        @endforeach

        <div class="nav-section">Operations</div>
        <a href="{{ route('admin.careers.index') }}"
           class="nav-item {{ request()->routeIs('admin.careers*') ? 'active' : '' }}">
            <span class="nav-icon ic-blue">◎</span> Careers
        </a>
        <a href="{{ route('admin.enquiries.index') }}"
           class="nav-item {{ request()->routeIs('admin.enquiries*') ? 'active' : '' }}">
            <span class="nav-icon ic-red">◉</span> Enquiries
        </a>

        <div class="nav-section">Settings</div>
        <a href="{{ route('admin.settings.contact') }}"
           class="nav-item {{ request()->routeIs('admin.settings.contact*') ? 'active' : '' }}">
            <span class="nav-icon ic-teal">⚙</span> Contact & Maps
        </a>
        <a href="{{ route('admin.settings.social') }}"
           class="nav-item {{ request()->routeIs('admin.settings.social*') ? 'active' : '' }}">
            <span class="nav-icon ic-pink">⊕</span> Social Media
        </a>

        @if(auth()->user()->isSuperAdmin())
        <div class="nav-section">Advanced</div>
        <!-- <a href="{{ route('admin.users.index') }}"
           class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <span class="nav-icon ic-indigo">👥</span> Users & Access
        </a> -->
        <a href="{{ route('admin.seo.index') }}"
           class="nav-item {{ request()->routeIs('admin.seo*') ? 'active' : '' }}">
            <span class="nav-icon ic-orange">⌖</span> SEO
        </a>
        <a href="{{ route('admin.backup.index') }}"
           class="nav-item {{ request()->routeIs('admin.backup*') ? 'active' : '' }}">
            <span class="nav-icon ic-green">💾</span> Backup
        </a>
        @endif
    </nav>

    {{-- Logout --}}
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <span>⏻</span> Logout
            </button>
        </form>
    </div>
</aside>

{{-- ════════════════════════════════════════════════════ --}}
{{-- MAIN                                                 --}}
{{-- ════════════════════════════════════════════════════ --}}
<div class="main-wrap" id="main-content">

    {{-- Topbar --}}
    <header class="topbar">
        <div class="topbar-left">
            <div class="sidebar-toggle" onclick="toggleSidebar()">
                ☰
            </div>
            <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
        </div>
        
        <div class="topbar-right">
            <div class="header-actions">
                @yield('header-actions')
            </div>
            <a href="{{ route('home') }}" id="live-preview-btn" target="_blank" rel="noopener noreferrer" class="btn-primary" style="margin-left:6px;" title="Open frontend website">
                Live Preview
            </a>
            <a href="{{ route('admin.profile.index') }}"
               title="My Profile"
               class="topbar-btn {{ request()->routeIs('admin.profile*') ? 'topbar-btn-active' : '' }}"
               style="margin-left:6px; text-decoration:none;">
                👤
            </a>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success') || session('error') || $errors->any())
    <div style="padding:1rem 1.5rem 0;">
        @if(session('success'))
        <div class="alert-success">✓ &nbsp;{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert-error">✗ &nbsp;{{ session('error') }}</div>
        @endif
        @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $e)<div>✗ {{ $e }}</div>@endforeach
        </div>
        @endif
    </div>
    @endif

    {{-- Page Content --}}
    <main>
        @yield('content')
    </main>

</div>

<script>
    function toggleSidebar() {
        document.body.classList.toggle('sidebar-open');
    }

    // Close sidebar on navigation on mobile
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                document.body.classList.remove('sidebar-open');
            }
        });
    });

    // Handle initial state and window resizing
    function handleResize() {
        if (window.innerWidth > 1024) {
            document.body.classList.remove('sidebar-open');
        }
    }

    window.addEventListener('resize', handleResize);
</script>

@stack('scripts')
</body>
</html>
