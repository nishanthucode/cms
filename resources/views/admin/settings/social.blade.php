@extends('admin.layouts.app')
@section('title','Social Media') @section('page-title','Social Media Links')
@section('content')
<form method="POST" action="{{ route('admin.settings.social.update') }}">
    @csrf
    <div class="card" style="padding:1.75rem; max-width:560px; display:flex; flex-direction:column; gap:1rem;">
        @foreach([
            ['facebook',  'Facebook',    '#1877f2', 'f'],
            ['instagram', 'Instagram',   '#e1306c', 'in'],
            ['linkedin',  'LinkedIn',    '#0a66c2', 'li'],
            ['twitter',   'Twitter / X', '#1da1f2', 'tw'],
            ['youtube',   'YouTube',     '#ff0000', 'yt'],
            ['whatsapp',  'WhatsApp',    '#25d366', 'wa'],
        ] as [$name, $label, $color, $abbr])
        <div style="display:flex; align-items:center; gap:.875rem;">
            <div style="width:36px; height:36px; border-radius:50%; background:{{ $color }}; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.7rem; font-weight:700; flex-shrink:0;">{{ strtoupper($abbr) }}</div>
            <div style="flex:1;">
                <label style="margin-bottom:.25rem; display:block;">{{ $label }}</label>
                <input type="text" name="{{ $name }}" value="{{ old($name, $setting->$name ?? '') }}" placeholder="{{ $label }} profile URL" style="width:100%; padding:.6rem .9rem;">
            </div>
        </div>
        @endforeach
        <div style="padding-top:.5rem; border-top:1px solid var(--border);">
            <button type="submit" class="btn-primary">Save Social Links</button>
        </div>
    </div>
</form>
@endsection