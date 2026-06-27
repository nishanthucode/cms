@extends('admin.layouts.app')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
<div style="max-width:720px; margin:0 auto;">

    {{-- ── Header ── --}}
    <div style="margin-bottom:1.75rem;">
        <h2 style="font-size:1.4rem; font-weight:700; color:var(--ink); letter-spacing:-.02em; margin-bottom:.25rem;">
            Profile Management
        </h2>
        <p style="color:var(--ink3); font-size:.85rem;">
            Manage your account details and keep your password secure.
        </p>
    </div>


    {{-- ── Change Password Card ── --}}
    <div class="card" style="overflow:hidden;">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:.75rem;">
            <div style="
                width:32px; height:32px; border-radius:8px;
                background:#eef2ff; color:#6366f1;
                display:flex; align-items:center; justify-content:center; font-size:1rem;
            ">🔒</div>
            <div>
                <div style="font-size:.9rem; font-weight:700; color:var(--ink);">Change Password</div>
                <div style="font-size:.75rem; color:var(--ink3);">Choose a strong password to keep your account safe.</div>
            </div>
        </div>

        <div style="padding:1.75rem 1.5rem;">
            <form method="POST" action="{{ route('admin.profile.password') }}" id="change-password-form">
                @csrf
                @method('PUT')

                {{-- New Password --}}
                <div style="margin-bottom:1.25rem;">
                    <label for="new_password">New Password</label>
                    <div style="position:relative;">
                        <input
                            type="password"
                            id="new_password"
                            name="new_password"
                            placeholder="At least 8 characters"
                            autocomplete="new-password"
                            style="padding-right:2.75rem;"
                            oninput="checkStrength(this.value)"
                        >
                        <button type="button" onclick="togglePwd('new_password', this)" class="pwd-eye" tabindex="-1" title="Toggle visibility">
                            👁
                        </button>
                    </div>
                    {{-- Strength bar --}}
                    <div id="strength-bar-wrap" style="margin-top:.5rem; display:none;">
                        <div style="height:4px; border-radius:2px; background:var(--border); overflow:hidden;">
                            <div id="strength-bar" style="height:100%; width:0%; border-radius:2px; transition:width .3s, background .3s;"></div>
                        </div>
                        <div id="strength-label" style="font-size:.72rem; margin-top:.25rem; font-weight:600;"></div>
                    </div>
                    @error('new_password')
                        <div style="color:var(--red); font-size:.75rem; margin-top:.35rem;">✗ {{ $message }}</div>
                    @enderror
                </div>

                {{-- Tips --}}
                <div style="
                    background:var(--purple-lt);
                    border:1px solid var(--purple-mid);
                    border-radius:10px;
                    padding:.875rem 1rem;
                    margin-bottom:1.5rem;
                    display:flex; gap:.75rem; align-items:flex-start;
                ">
                    <span style="font-size:1.1rem; flex-shrink:0;">💡</span>
                    <div>
                        <div style="font-size:.78rem; font-weight:600; color:var(--purple-dk); margin-bottom:.25rem;">Password Tips</div>
                        <ul style="font-size:.75rem; color:var(--ink2); padding-left:1rem; margin:0; line-height:1.7;">
                            <li>Use at least 8 characters</li>
                            <li>Mix uppercase, lowercase, numbers &amp; symbols</li>
                            <li>Avoid using personal info or common words</li>
                        </ul>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
                    <button type="submit" class="btn-primary" id="save-btn">
                        🔑 Update Password
                    </button>
                    <button type="reset" class="btn-ghost" onclick="resetForm()">
                        ↺ Clear
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .pwd-eye {
        position:absolute;
        right:.75rem;
        top:50%;
        transform:translateY(-50%);
        background:none;
        border:none;
        cursor:pointer;
        padding:0;
        font-size:.95rem;
        opacity:.55;
        transition:opacity .18s;
        width:auto;
        line-height:1;
    }
    .pwd-eye:hover { opacity:1; }
    input.input-error {
        border-color: var(--red) !important;
        box-shadow: 0 0 0 3px rgba(239,68,68,.12) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    function togglePwd(id, btn) {
        const input = document.getElementById(id);
        if (input.type === 'password') {
            input.type = 'text';
            btn.style.opacity = '1';
        } else {
            input.type = 'password';
            btn.style.opacity = '.55';
        }
    }

    function checkStrength(val) {
        const wrap  = document.getElementById('strength-bar-wrap');
        const bar   = document.getElementById('strength-bar');
        const label = document.getElementById('strength-label');

        if (!val) { wrap.style.display = 'none'; return; }
        wrap.style.display = 'block';

        let score = 0;
        if (val.length >= 8)                    score++;
        if (val.length >= 12)                   score++;
        if (/[A-Z]/.test(val))                  score++;
        if (/[0-9]/.test(val))                  score++;
        if (/[^A-Za-z0-9]/.test(val))           score++;

        const levels = [
            { pct:'20%', color:'#ef4444', text:'Very Weak' },
            { pct:'40%', color:'#f97316', text:'Weak' },
            { pct:'60%', color:'#f59e0b', text:'Fair' },
            { pct:'80%', color:'#10b981', text:'Strong' },
            { pct:'100%', color:'#059669', text:'Very Strong' },
        ];

        const lvl = levels[Math.min(score, 4)];
        bar.style.width     = lvl.pct;
        bar.style.background= lvl.color;
        label.textContent   = lvl.text;
        label.style.color   = lvl.color;
    }

    function resetForm() {
        document.getElementById('strength-bar-wrap').style.display = 'none';
    }
</script>
@endpush
