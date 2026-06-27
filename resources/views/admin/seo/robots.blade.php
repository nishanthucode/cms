@extends('admin.layouts.app')
@section('title', 'Robots.txt')
@section('page-title', 'Robots.txt')

@section('header-actions')
<a href="{{ route('admin.seo.index') }}" class="btn-ghost" style="padding:.5rem 1.1rem; font-size:.82rem;">
    ← Back to SEO
</a>
@endsection

@section('content')

@if(session('success'))
<div class="alert-success" style="margin-bottom:1.25rem;">{{ session('success') }}</div>
@endif

<div style="display:grid; grid-template-columns:1fr 300px; gap:1.25rem; align-items:start;">

    {{-- ── Editor ── --}}
    <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">

        <div style="display:flex; align-items:center; gap:.75rem;">
            <div style="width:34px; height:34px; border-radius:9px; background:var(--purple-lt);
                        display:flex; align-items:center; justify-content:center; font-size:1rem;">
                🤖
            </div>
            <div>
                <p style="font-weight:700; font-size:.9rem; color:var(--ink);">Edit robots.txt</p>
                <p style="font-size:.75rem; color:var(--ink3);">Controls which pages search engines can crawl</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.seo.robots.update') }}"
              style="display:flex; flex-direction:column; gap:1.25rem;">
            @csrf @method('PUT')

            <textarea name="content" rows="18" spellcheck="false"
                      style="font-family:monospace; font-size:.85rem; line-height:1.7;
                             resize:vertical; tab-size:4;">{{ $content }}</textarea>

            <div style="display:flex; gap:.875rem;">
                <button type="submit" class="btn-primary" style="padding:.65rem 1.75rem;">
                    ✓ Save robots.txt
                </button>
                <a href="/robots.txt" target="_blank" class="btn-ghost" style="padding:.6rem 1.25rem;">
                    View live ↗
                </a>
            </div>
        </form>
    </div>

    {{-- ── Sidebar ── --}}
    <div style="display:flex; flex-direction:column; gap:1.25rem;">

        {{-- Quick Presets --}}
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:.875rem;">
            <p class="section-label">Quick Presets</p>

            <button onclick="setPreset('allow')"
                    style="width:100%; padding:.6rem .875rem; border-radius:8px; border:1.5px solid var(--border);
                           background:var(--bg); font-size:.8rem; font-weight:600; color:var(--ink2);
                           cursor:pointer; text-align:left; transition:all .18s;"
                    onmouseover="this.style.borderColor='var(--purple)'; this.style.color='var(--purple)'"
                    onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--ink2)'">
                ✅ Allow all (default)
            </button>

            <button onclick="setPreset('block_admin')"
                    style="width:100%; padding:.6rem .875rem; border-radius:8px; border:1.5px solid var(--border);
                           background:var(--bg); font-size:.8rem; font-weight:600; color:var(--ink2);
                           cursor:pointer; text-align:left; transition:all .18s;"
                    onmouseover="this.style.borderColor='var(--purple)'; this.style.color='var(--purple)'"
                    onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--ink2)'">
                🔒 Block /admin & /login
            </button>

            <button onclick="setPreset('block_all')"
                    style="width:100%; padding:.6rem .875rem; border-radius:8px; border:1.5px solid #fca5a5;
                           background:#fef2f2; font-size:.8rem; font-weight:600; color:#dc2626;
                           cursor:pointer; text-align:left; transition:all .18s;"
                    onmouseover="this.style.background='#fecaca'"
                    onmouseout="this.style.background='#fef2f2'">
                🚫 Block all crawlers
            </button>
        </div>

        {{-- Syntax Guide --}}
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:.875rem;">
            <p class="section-label">Syntax Guide</p>

            @foreach([
                ['User-agent: *',         'Apply to all bots'],
                ['User-agent: Googlebot', 'Apply to Google only'],
                ['Disallow: /admin',      'Block /admin path'],
                ['Allow: /',              'Allow everything'],
                ['Sitemap: /sitemap.xml', 'Point to sitemap'],
            ] as [$code, $desc])
            <div style="display:flex; flex-direction:column; gap:.2rem;">
                <code style="font-size:.75rem; background:var(--bg); padding:.2rem .5rem;
                              border-radius:5px; color:var(--purple); font-weight:600; display:block;">
                    {{ $code }}
                </code>
                <span style="font-size:.72rem; color:var(--ink3); padding-left:.25rem;">{{ $desc }}</span>
            </div>
            @endforeach
        </div>

        {{-- File info --}}
        <div class="card" style="padding:1.5rem;">
            <p class="section-label" style="margin-bottom:.75rem;">File Info</p>
            <div style="display:flex; flex-direction:column; gap:.5rem; font-size:.78rem; color:var(--ink2);">
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:var(--ink3);">Path</span>
                    <code style="font-size:.72rem; color:var(--ink2);">public/robots.txt</code>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:var(--ink3);">Status</span>
                    @if(file_exists(public_path('robots.txt')))
                    <span style="color:#22c55e; font-weight:600;">✓ Exists</span>
                    @else
                    <span style="color:#f59e0b; font-weight:600;">⚠ Not found</span>
                    @endif
                </div>
                @if(file_exists(public_path('robots.txt')))
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:var(--ink3);">Last saved</span>
                    <span>{{ date('d M Y H:i', filemtime(public_path('robots.txt'))) }}</span>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
const presets = {
    allow: `User-agent: *\nAllow: /\n\nSitemap: {{ url('/sitemap.xml') }}`,
    block_admin: `User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin/\nDisallow: /login\n\nSitemap: {{ url('/sitemap.xml') }}`,
    block_all: `User-agent: *\nDisallow: /`
};
function setPreset(key) {
    if (confirm('Replace current robots.txt content with this preset?')) {
        document.querySelector('textarea[name="content"]').value = presets[key];
    }
}
</script>
@endpush
