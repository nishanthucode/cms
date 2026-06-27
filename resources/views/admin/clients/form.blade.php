@extends('admin.layouts.app')
@section('title', isset($client) ? 'Edit Client' : 'Add Client')
@section('page-title', isset($client) ? 'Edit Client' : 'Add Client')

@section('content')
<form method="POST" action="{{ isset($client) ? route('admin.clients.update',$client) : route('admin.clients.store') }}" enctype="multipart/form-data">
    @csrf @if(isset($client)) @method('PUT') @endif

    <div style="display:grid; grid-template-columns:1fr 300px; gap:1.25rem; align-items:start;">

        {{-- Main --}}
        <div class="card" style="padding:1.75rem; display:flex; flex-direction:column; gap:1.25rem;">
            <p class="section-label">Client Details</p>

            <div>
                <label>Client Name *</label>
                <input type="text" name="name" value="{{ old('name', $client->name ?? '') }}" required>
            </div>

            <div>
                <label>Website URL</label>
                <input type="url" name="website_url"
                       value="{{ old('website_url', $client->website_url ?? '') }}"
                       placeholder="https://example.com">
            </div>

            <div>
                <label>Logo {{ isset($client) ? '' : '*' }}</label>
                @if(isset($client) && $client->logo_path)
                <div style="margin:.5rem 0;">
                    <img src="{{ Storage::url($client->logo_path) }}"
                         style="height:60px; max-width:180px; object-fit:contain; border:1px solid var(--border); border-radius:8px; padding:8px; background:#fff;">
                </div>
                @endif
                <input type="file" name="logo" accept="image/*"
                       style="margin-top:.35rem;" {{ isset($client) ? '' : 'required' }}>
                <p style="font-size:.72rem; color:var(--ink3); margin-top:.35rem;">Recommended: transparent PNG, min 200×80px</p>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="card" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
            <p class="section-label">Options</p>

            <div>
                <label>Display Order</label>
                <input type="number" name="display_order"
                       value="{{ old('display_order', $client->display_order ?? 1) }}" min="1"
                       style="margin-top:.35rem;">
            </div>

            <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; text-transform:none; letter-spacing:0; font-size:.85rem; font-weight:500; color:var(--ink2);">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $client->is_active ?? true) ? 'checked' : '' }}
                       style="width:16px; height:16px; flex-shrink:0;">
                Active / Visible
            </label>

            <button type="submit" class="btn-primary" style="width:100%; padding:.7rem;">
                {{ isset($client) ? 'Update Client' : 'Add Client' }}
            </button>
            <a href="{{ route('admin.clients.index') }}" class="btn-ghost" style="width:100%; text-align:center; padding:.6rem;">
                Cancel
            </a>
        </div>
    </div>
</form>
@endsection
