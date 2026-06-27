@extends('admin.layouts.app')
@section('title', 'Sitemap')
@section('page-title', 'Sitemap')

@section('header-actions')
<a href="{{ route('admin.seo.index') }}" class="btn-ghost" style="padding:.5rem 1.1rem; font-size:.82rem;">
    ← Back to SEO
</a>
@endsection

@section('content')

@if(session('success'))
<div class="alert-success" style="margin-bottom:1.25rem;">{{ session('success') }}</div>
@endif

<div style="display:grid; grid-template-columns:1fr 320px; gap:1.25rem; align-items:start;">

    {{-- ── URL Table ── --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        {{-- Static Pages --}}
        <div class="card" style="padding:1.75rem;">
            <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:1.25rem;">
                <div style="width:34px; height:34px; border-radius:9px; background:var(--purple-lt);
                            display:flex; align-items:center; justify-content:center; font-size:1rem;">
                    📄
                </div>
                <div>
                    <p style="font-weight:700; font-size:.9rem; color:var(--ink);">Static Pages</p>
                    <p style="font-size:.75rem; color:var(--ink3);">{{ count($staticPages) }} pages</p>
                </div>
            </div>

            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1.5px solid var(--border);">
                        <th style="text-align:left; padding:.5rem .75rem; font-size:.72rem; font-weight:700;
                                   color:var(--ink3); text-transform:uppercase; letter-spacing:.06em;">URL</th>
                        <th style="text-align:center; padding:.5rem .75rem; font-size:.72rem; font-weight:700;
                                   color:var(--ink3); text-transform:uppercase; letter-spacing:.06em; width:100px;">Priority</th>
                        <th style="text-align:center; padding:.5rem .75rem; font-size:.72rem; font-weight:700;
                                   color:var(--ink3); text-transform:uppercase; letter-spacing:.06em; width:120px;">Change Freq</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staticPages as $p)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:.625rem .75rem; font-size:.82rem; color:var(--purple);">
                            <a href="{{ $p['url'] }}" target="_blank"
                               style="color:var(--purple); text-decoration:none; font-weight:500;">
                                {{ $p['url'] }}
                            </a>
                        </td>
                        <td style="padding:.625rem .75rem; text-align:center;">
                            <span style="font-size:.78rem; font-weight:700;
                                         color:{{ $p['priority'] >= 0.9 ? '#22c55e' : ($p['priority'] >= 0.7 ? '#f59e0b' : 'var(--ink3)') }};">
                                {{ $p['priority'] }}
                            </span>
                        </td>
                        <td style="padding:.625rem .75rem; text-align:center;">
                            <span class="badge badge-blue">{{ $p['changefreq'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Blog Posts --}}
        @if($blogs->count())
        <div class="card" style="padding:1.75rem;">
            <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:1.25rem;">
                <div style="width:34px; height:34px; border-radius:9px; background:#fef3c7;
                            display:flex; align-items:center; justify-content:center; font-size:1rem;">
                    ✍️
                </div>
                <div>
                    <p style="font-weight:700; font-size:.9rem; color:var(--ink);">Blog Posts</p>
                    <p style="font-size:.75rem; color:var(--ink3);">{{ $blogs->count() }} published posts</p>
                </div>
            </div>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1.5px solid var(--border);">
                        <th style="text-align:left; padding:.5rem .75rem; font-size:.72rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.06em;">URL</th>
                        <th style="text-align:right; padding:.5rem .75rem; font-size:.72rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.06em; width:140px;">Last Modified</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs as $post)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:.55rem .75rem; font-size:.82rem;">
                            <a href="{{ url('/blog/'.$post->slug) }}" target="_blank"
                               style="color:var(--purple); text-decoration:none; font-weight:500;">
                                {{ url('/blog/'.$post->slug) }}
                            </a>
                        </td>
                        <td style="padding:.55rem .75rem; font-size:.78rem; color:var(--ink3); text-align:right;">
                            {{ $post->updated_at->format('d M Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Products --}}
        @if($products->count())
        <div class="card" style="padding:1.75rem;">
            <div style="display:flex; align-items:center; gap:.75rem; margin-bottom:1.25rem;">
                <div style="width:34px; height:34px; border-radius:9px; background:#d1fae5;
                            display:flex; align-items:center; justify-content:center; font-size:1rem;">
                    📦
                </div>
                <div>
                    <p style="font-weight:700; font-size:.9rem; color:var(--ink);">Products</p>
                    <p style="font-size:.75rem; color:var(--ink3);">{{ $products->count() }} active products</p>
                </div>
            </div>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1.5px solid var(--border);">
                        <th style="text-align:left; padding:.5rem .75rem; font-size:.72rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.06em;">URL</th>
                        <th style="text-align:right; padding:.5rem .75rem; font-size:.72rem; font-weight:700; color:var(--ink3); text-transform:uppercase; letter-spacing:.06em; width:140px;">Last Modified</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:.55rem .75rem; font-size:.82rem;">
                            <a href="{{ url('/products/'.$product->slug) }}" target="_blank"
                               style="color:var(--purple); text-decoration:none; font-weight:500;">
                                {{ url('/products/'.$product->slug) }}
                            </a>
                        </td>
                        <td style="padding:.55rem .75rem; font-size:.78rem; color:var(--ink3); text-align:right;">
                            {{ $product->updated_at->format('d M Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div>

    {{-- ── Sidebar ── --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        {{-- Generate Button --}}
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
            <div style="display:flex; align-items:center; gap:.75rem;">
                <div style="width:34px; height:34px; border-radius:9px; background:var(--purple-lt);
                            display:flex; align-items:center; justify-content:center; font-size:1rem;">
                    ⚙️
                </div>
                <p style="font-weight:700; font-size:.88rem; color:var(--ink);">Generate Sitemap</p>
            </div>
            <p style="font-size:.8rem; color:var(--ink3); line-height:1.6;">
                Writes a fresh <code style="background:var(--bg); padding:.1rem .35rem; border-radius:4px; font-size:.78rem;">sitemap.xml</code>
                to your public folder. Submit to Google Search Console after generating.
            </p>
            <form method="POST" action="{{ route('admin.seo.generate-sitemap') }}">
                @csrf
                <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                    🚀 Generate sitemap.xml
                </button>
            </form>
            @if(file_exists(public_path('sitemap.xml')))
            <div style="padding:.75rem; border-radius:8px; background:var(--purple-lt);
                        border:1px solid var(--purple-mid);">
                <p style="font-size:.78rem; font-weight:600; color:var(--purple); margin-bottom:.2rem;">
                    ✓ sitemap.xml exists
                </p>
                <p style="font-size:.72rem; color:var(--ink3);">
                    Last modified: {{ date('d M Y H:i', filemtime(public_path('sitemap.xml'))) }}
                </p>
                <a href="/sitemap.xml" target="_blank"
                   style="font-size:.75rem; color:var(--purple); font-weight:600; display:block; margin-top:.35rem;">
                    View sitemap.xml ↗
                </a>
            </div>
            @endif
        </div>

        {{-- Stats --}}
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:.875rem;">
            <p class="section-label">URL Count</p>
            @php
                $total = count($staticPages) + $blogs->count() + $products->count() + $services->count() + $projects->count();
            @endphp
            @foreach([
                ['📄','Static Pages', count($staticPages), 'purple'],
                ['✍️','Blog Posts',   $blogs->count(),    'blue'],
                ['📦','Products',     $products->count(), 'green'],
                ['🔧','Services',     $services->count(), 'teal'],
                ['🏗','Projects',     $projects->count(), 'orange'],
            ] as [$icon,$label,$count,$color])
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <span style="font-size:.82rem; color:var(--ink2);">{{ $icon }} {{ $label }}</span>
                <span class="badge badge-{{ $color }}">{{ $count }}</span>
            </div>
            @endforeach
            <div style="border-top:1px solid var(--border); padding-top:.75rem;
                        display:flex; align-items:center; justify-content:space-between;">
                <span style="font-size:.85rem; font-weight:700; color:var(--ink);">Total URLs</span>
                <span style="font-size:.85rem; font-weight:700; color:var(--purple);">{{ $total }}</span>
            </div>
        </div>

        {{-- Google Search Console tip --}}
        <div class="card" style="padding:1.5rem; background:linear-gradient(135deg, #fef9c3, #fef3c7);
                                  border:1px solid #fde68a;">
            <p style="font-weight:700; font-size:.85rem; color:#92400e; margin-bottom:.5rem;">
                💡 Submit to Google
            </p>
            <p style="font-size:.78rem; color:#a16207; line-height:1.6;">
                After generating, go to <strong>Google Search Console</strong> → Sitemaps → add
                <code style="background:rgba(0,0,0,.08); padding:.1rem .3rem; border-radius:3px;">{{ url('/sitemap.xml') }}</code>
            </p>
        </div>

    </div>
</div>

@endsection
