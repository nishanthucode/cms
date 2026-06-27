@extends('admin.layouts.app')
@section('title', 'SEO Management')
@section('page-title', 'SEO Management')

@section('header-actions')
<a href="{{ route('admin.seo.sitemap') }}" class="btn-outline" style="padding:.5rem 1.1rem; font-size:.82rem;">
    🗺 Sitemap
</a>
<a href="{{ route('admin.seo.robots') }}" class="btn-outline" style="padding:.5rem 1.1rem; font-size:.82rem;">
    🤖 Robots.txt
</a>
@endsection

@section('content')

{{-- ── Tab Bar ─────────────────────────────────────── --}}
<div style="display:flex; flex-wrap:wrap; gap:.5rem; margin-bottom:1.5rem;">
    @foreach($pages as $page)
    @php
        $s = $settings[$page] ?? null;
        $filled = $s && $s->meta_title;
    @endphp
    <button onclick="showTab('{{ $page }}')"
            id="tab-{{ $page }}"
            style="padding:.45rem 1.1rem; border-radius:8px; font-size:.82rem; font-weight:600;
                   cursor:pointer; transition:all .18s; border:1.5px solid;
                   {{ $loop->first
                       ? 'background:var(--purple); color:#fff; border-color:var(--purple);'
                       : 'background:transparent; color:var(--ink3); border-color:var(--border);' }}
                   position:relative;">
        {{ ucfirst($page) }}
        @if($filled && $page !== 'about')
        <span style="position:absolute; top:3px; right:3px; width:7px; height:7px;
                     border-radius:50%; background:#22c55e; display:inline-block;"></span>
        @endif
    </button>
    @endforeach
</div>

{{-- ── Page Panels ─────────────────────────────────── --}}
@foreach($pages as $page)
@php $s = $settings[$page] ?? null; @endphp

<div id="panel-{{ $page }}" class="seo-panel" style="{{ $loop->first ? '' : 'display:none;' }}">

    @if(session('success') && $loop->first)
    <div class="alert-success" style="margin-bottom:1.25rem;">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.seo.update', $page) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; align-items:start;">

            {{-- ── Left: Meta Tags ── --}}
            <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">

                <div style="display:flex; align-items:center; gap:.75rem;">
                    <div style="width:34px; height:34px; border-radius:9px; background:var(--purple-lt);
                                display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
                        🔍
                    </div>
                    <div>
                        <p style="font-weight:700; font-size:.9rem; color:var(--ink);">{{ ucfirst($page) }} — Meta Tags</p>
                        <p style="font-size:.75rem; color:var(--ink3);">Controls how this page appears in search results</p>
                    </div>
                </div>

                {{-- Meta Title --}}
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.4rem;">
                        <label style="margin:0;">Meta Title</label>
                        <span style="font-size:.72rem; color:var(--ink3);">
                            <span id="mt-count-{{ $page }}">{{ strlen($s->meta_title ?? '') }}</span>/60
                        </span>
                    </div>
                    <input type="text" name="meta_title"
                           value="{{ old('meta_title', $s->meta_title ?? '') }}"
                           maxlength="60"
                           placeholder="Best title for search engines…"
                           oninput="document.getElementById('mt-count-{{ $page }}').textContent=this.value.length; updatePreview('{{ $page }}')">
                    {{-- Character bar --}}
                    <div style="height:3px; border-radius:99px; background:var(--border); margin-top:.4rem; overflow:hidden;">
                        <div id="mt-bar-{{ $page }}"
                             style="height:100%; border-radius:99px; transition:width .2s;
                                    background:{{ strlen($s->meta_title ?? '') > 50 ? '#f59e0b' : '#22c55e' }};
                                    width:{{ min(100, strlen($s->meta_title ?? '')/60*100) }}%;">
                        </div>
                    </div>
                    @error('meta_title')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                </div>

                {{-- Meta Description --}}
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.4rem;">
                        <label style="margin:0;">Meta Description</label>
                        <span style="font-size:.72rem; color:var(--ink3);">
                            <span id="md-count-{{ $page }}">{{ strlen($s->meta_description ?? '') }}</span>/160
                        </span>
                    </div>
                    <textarea name="meta_description" rows="3" maxlength="160"
                              placeholder="Compelling description that gets clicks…"
                              oninput="document.getElementById('md-count-{{ $page }}').textContent=this.value.length; updatePreview('{{ $page }}')"
                              style="resize:vertical;">{{ old('meta_description', $s->meta_description ?? '') }}</textarea>
                    <div style="height:3px; border-radius:99px; background:var(--border); margin-top:.4rem; overflow:hidden;">
                        <div id="md-bar-{{ $page }}"
                             style="height:100%; border-radius:99px; transition:width .2s;
                                    background:{{ strlen($s->meta_description ?? '') > 140 ? '#f59e0b' : '#22c55e' }};
                                    width:{{ min(100, strlen($s->meta_description ?? '')/160*100) }}%;">
                        </div>
                    </div>
                    @error('meta_description')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                </div>

                {{-- URL Slug --}}
                <div>
                    <label>URL Slug</label>
                    <div style="display:flex; align-items:center; border:1.5px solid var(--border);
                                border-radius:10px; overflow:hidden; margin-top:.4rem; background:var(--bg);">
                        <span style="padding:.6rem .875rem; background:var(--sidebar-bg);
                                     border-right:1.5px solid var(--border);
                                     font-size:.8rem; color:var(--ink3); white-space:nowrap; flex-shrink:0;">
                            {{ url('/') }}/
                        </span>
                        <input type="text" name="slug"
                               value="{{ old('slug', $s->slug ?? $page) }}"
                               placeholder="{{ $page }}"
                               style="border:none !important; border-radius:0 !important;
                                      background:transparent !important; flex:1; margin:0;">
                    </div>
                    @error('slug')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                </div>

                {{-- Google Preview --}}
                <div style="border:1.5px solid var(--border); border-radius:10px;
                            padding:1rem 1.1rem; background:var(--bg);">
                    <p style="font-size:.7rem; font-weight:700; color:var(--ink3);
                               text-transform:uppercase; letter-spacing:.06em; margin-bottom:.625rem;">
                        🔍 Google Preview
                    </p>
                    <p id="prev-title-{{ $page }}"
                       style="font-size:.95rem; color:#1a73e8; font-weight:500;
                              line-height:1.3; margin-bottom:.2rem; word-break:break-word;">
                        {{ $s->meta_title ?? ucfirst($page) . ' — ' . config('app.name') }}
                    </p>
                    <p style="font-size:.75rem; color:#22863a; margin-bottom:.2rem;">
                        {{ url('/' . ($s->slug ?? $page)) }}
                    </p>
                    <p id="prev-desc-{{ $page }}"
                       style="font-size:.8rem; color:#4d5156; line-height:1.5; word-break:break-word;">
                        {{ $s->meta_description ?? 'No description set. Add a meta description to improve click-through rate.' }}
                    </p>
                </div>

            </div>

            {{-- ── Right: Open Graph ── --}}
            <div style="display:flex; flex-direction:column; gap:1.25rem;">

                <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">

                    <div style="display:flex; align-items:center; gap:.75rem;">
                        <div style="width:34px; height:34px; border-radius:9px; background:#fef3c7;
                                    display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0;">
                            📣
                        </div>
                        <div>
                            <p style="font-weight:700; font-size:.9rem; color:var(--ink);">Open Graph</p>
                            <p style="font-size:.75rem; color:var(--ink3);">Controls Facebook, LinkedIn & WhatsApp previews</p>
                        </div>
                    </div>

                    <div>
                        <label>OG Title</label>
                        <input type="text" name="og_title"
                               value="{{ old('og_title', $s->og_title ?? '') }}"
                               placeholder="Title when shared on social media…"
                               style="margin-top:.4rem;">
                        @error('og_title')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label>OG Description</label>
                        <textarea name="og_description" rows="3"
                                  placeholder="Description when shared on social media…"
                                  style="resize:vertical; margin-top:.4rem;">{{ old('og_description', $s->og_description ?? '') }}</textarea>
                        @error('og_description')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label>OG Image <span style="font-weight:400; letter-spacing:0; text-transform:none; color:var(--ink3);">1200×630px recommended</span></label>
                        @if(!empty($s->og_image))
                        <img src="{{ Storage::url($s->og_image) }}"
                             style="width:100%; height:140px; object-fit:cover; border-radius:8px;
                                    border:1px solid var(--border); margin:.5rem 0;">
                        @endif
                        <input type="file" name="og_image" accept="image/*" style="margin-top:.4rem;">
                        @error('og_image')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                    </div>

                    {{-- Social Card Preview --}}
                    <div style="border:1.5px solid var(--border); border-radius:10px; overflow:hidden;">
                        <div style="background:#e4e6ea; height:90px; display:flex; align-items:center;
                                    justify-content:center; color:#65676b; font-size:.8rem;">
                            @if(!empty($s->og_image))
                            <img src="{{ Storage::url($s->og_image) }}"
                                 style="width:100%; height:90px; object-fit:cover;">
                            @else
                            📷 OG Image preview
                            @endif
                        </div>
                        <div style="padding:.75rem 1rem; background:#f0f2f5; border-top:1px solid #ced0d4;">
                            <p style="font-size:.72rem; color:#65676b; text-transform:uppercase;
                                      letter-spacing:.04em; margin-bottom:.2rem;">
                                {{ parse_url(url('/'), PHP_URL_HOST) }}
                            </p>
                            <p style="font-size:.85rem; font-weight:700; color:#1c1e21; line-height:1.3;">
                                {{ $s->og_title ?? $s->meta_title ?? ucfirst($page) }}
                            </p>
                            <p style="font-size:.78rem; color:#65676b; margin-top:.15rem; line-height:1.4;">
                                {{ Str::limit($s->og_description ?? $s->meta_description ?? 'No description set.', 80) }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Save Button --}}
                <button type="submit" class="btn-primary"
                        style="width:100%; padding:.8rem; font-size:.9rem;">
                    ✓ Save {{ ucfirst($page) }} SEO Settings
                </button>

                @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
                @endif

            </div>
        </div>
    </form>
</div>
@endforeach

@endsection

@push('scripts')
<script>
function showTab(page) {
    // Hide all panels
    document.querySelectorAll('.seo-panel').forEach(p => p.style.display = 'none');

    // Reset all tabs
    document.querySelectorAll('[id^="tab-"]').forEach(t => {
        t.style.background    = 'transparent';
        t.style.color         = 'var(--ink3)';
        t.style.borderColor   = 'var(--border)';
    });

    // Show active
    document.getElementById('panel-' + page).style.display = '';
    const tab = document.getElementById('tab-' + page);
    tab.style.background  = 'var(--purple)';
    tab.style.color       = '#fff';
    tab.style.borderColor = 'var(--purple)';
}

function updatePreview(page) {
    const titleInput = document.querySelector('#panel-' + page + ' input[name="meta_title"]');
    const descInput  = document.querySelector('#panel-' + page + ' textarea[name="meta_description"]');
    const prevTitle  = document.getElementById('prev-title-' + page);
    const prevDesc   = document.getElementById('prev-desc-'  + page);
    const mtBar      = document.getElementById('mt-bar-' + page);
    const mdBar      = document.getElementById('md-bar-' + page);

    if (titleInput && prevTitle) {
        prevTitle.textContent = titleInput.value || page.charAt(0).toUpperCase() + page.slice(1);
        const pct = Math.min(100, titleInput.value.length / 60 * 100);
        if (mtBar) {
            mtBar.style.width = pct + '%';
            mtBar.style.background = titleInput.value.length > 50 ? '#f59e0b' : '#22c55e';
        }
    }
    if (descInput && prevDesc) {
        prevDesc.textContent = descInput.value || 'No description set.';
        const pct = Math.min(100, descInput.value.length / 160 * 100);
        if (mdBar) {
            mdBar.style.width = pct + '%';
            mdBar.style.background = descInput.value.length > 140 ? '#f59e0b' : '#22c55e';
        }
    }
}
</script>
@endpush
