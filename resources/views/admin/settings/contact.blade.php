@extends('admin.layouts.app')
@section('title','Contact Settings') @section('page-title','Contact & Map Settings')
@section('content')
<form method="POST" action="{{ route('admin.settings.contact.update') }}">
    @csrf
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.1rem;">
            <p class="section-label">Contact Details</p>
            <div>
                <label>Address</label>
                <textarea name="address" rows="3" style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">{{ old('address', $setting->address ?? '') }}</textarea>
                @error('address')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div>
                    <label>Primary Phone</label>
                    <input type="text" name="phone_primary" value="{{ old('phone_primary', $setting->phone_primary ?? '') }}" oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '')" maxlength="20" style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
                    @error('phone_primary')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label>Secondary Phone</label>
                    <input type="text" name="phone_secondary" value="{{ old('phone_secondary', $setting->phone_secondary ?? '') }}" oninput="this.value = this.value.replace(/[^0-9+\-\s()]/g, '')" maxlength="20" style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
                    @error('phone_secondary')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                </div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div>
                    <label>Primary Email</label>
                    <input type="email" name="email_primary" value="{{ old('email_primary', $setting->email_primary ?? '') }}" style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
                    @error('email_primary')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label>Secondary Email</label>
                    <input type="email" name="email_secondary" value="{{ old('email_secondary', $setting->email_secondary ?? '') }}" style="width:100%; padding:.6rem .9rem; margin-top:.35rem;">
                    @error('email_secondary')<p style="color:var(--red); font-size:.75rem; margin-top:.35rem;">{{ $message }}</p>@enderror
                </div>
            </div>
            <div style="padding-top:.5rem;">
                <button type="submit" class="btn-primary">Save Settings</button>
            </div>
        </div>
        <div class="card" style="padding:1.5rem;">
            <p class="section-label" style="margin-bottom:.75rem;">Google Map Embed Code</p>
            <textarea name="map_embed_code" rows="12" placeholder='<iframe src="..."></iframe>' style="width:100%; padding:.6rem .9rem; font-family:monospace; font-size:.78rem;">{{ old('map_embed_code', $setting->map_embed_code ?? '') }}</textarea>
            <p style="font-size:.72rem; color:var(--ink3); margin-top:.4rem;">Paste the full &lt;iframe&gt; code from Google Maps → Share → Embed</p>
        </div>
    </div>
</form>
@endsection