@php
    $siteLogo = \Illuminate\Support\Facades\Schema::hasTable('logos')
        ? \App\Models\Logo::where('is_active', true)->latest('updated_at')->latest('id')->first()
        : null;
@endphp

@if($siteLogo && $siteLogo->logo_path)
    <img src="{{ Storage::url($siteLogo->logo_path) }}" alt="{{ $siteLogo->alt_text ?: config('app.name') }}" {{ $attributes->merge(['class' => 'object-contain']) }}>
@else
    <span {{ $attributes->merge(['class' => 'text-3xl font-black tracking-tight text-gray-900']) }}>{{ config('app.name') }}<span class="text-[#1dbf73]">.</span></span>
@endif

