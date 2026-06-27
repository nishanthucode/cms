@extends('layouts.app')
@section('title', $product->name)

@push('styles')
<style>
    .product-showcase {
        max-width: 1280px;
        /* margin: 4rem auto; */
        padding: 0 1.5rem;
    }
    .product-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: start;
    }
    
    /* Image Gallery */
    .gallery-container {
        position: sticky;
        top: 6rem;
    }
    .main-image-wrapper {
        background: #fdfdfd;
        border: 1px solid #f0f0f0;
        border-radius: 20px;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 1; /* Make it square */
        box-shadow: 0 4px 30px rgba(0,0,0,0.02);
        transition: transform 0.3s ease;
    }
    .main-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: opacity 0.3s ease;
        animation: zoomIn 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .thumbnails {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        animation: fadeUp 0.8s ease 0.2s forwards;
        opacity: 0;
    }
    .thumb-item {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        border: 2px solid transparent;
        overflow: hidden;
        cursor: pointer;
        background: #fdfdfd;
        transition: all 0.2s ease;
    }
    .thumb-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .thumb-item.active {
        border-color: #1cb16b;
        box-shadow: 0 4px 15px rgba(28, 177, 107, 0.2);
    }
    .thumb-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Product Info */
    .info-container {
        padding: 1rem 0;
        animation: fadeRight 0.8s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
        opacity: 0;
    }
    .meta-badge {
        display: inline-block;
        background: rgba(28, 177, 107, 0.1);
        color: #1cb16b;
        font-size: 0.85rem;
        font-weight: 700;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .product-title {
        font-size: 2.8rem;
        font-weight: 900;
        color: #1a1a1a;
        line-height: 1.1;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }
    .product-price {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1cb16b;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .product-description {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #555;
        margin-bottom: 0.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #eee;
    }
    .action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        background: #1a1a1a;
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
        padding: 1.25rem 2rem;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        width: 100%;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .action-btn:hover {
        background: #1cb16b;
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(28, 177, 107, 0.3);
    }


    /* Animations */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeRight {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes zoomIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    @media (max-width: 900px) {
        .product-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .gallery-container {
            position: static;
        }
        .product-title {
            font-size: 2.2rem;
        }
        .main-image-wrapper {
            padding: 0.75rem;
        }
    }
</style>
<script>
    function changeMainImage(url, element) {
        const mainImg = document.getElementById('main-image');
        mainImg.style.opacity = '0';
        setTimeout(() => {
            mainImg.src = url;
            mainImg.style.opacity = '1';
        }, 150);

        // Update active state
        document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('active'));
        element.classList.add('active');
    }
</script>
@endpush

@section('content')
<div class="product-showcase">
    <div class="product-grid">
        
        {{-- Images Gallery --}}
        <div class="gallery-container">
            @php $imgs = $product->images; $main = $imgs->first(); @endphp
            @if($main)
            <div class="main-image-wrapper">
                <img id="main-image" src="{{ Storage::url($main->image_path) }}" class="main-image" alt="{{ $product->name }}">
            </div>
            
            @if($imgs->count() > 1)
            <div class="thumbnails">
                @foreach($imgs as $index => $img)
                <div class="thumb-item {{ $index === 0 ? 'active' : '' }}" 
                     onclick="changeMainImage('{{ Storage::url($img->image_path) }}', this)">
                    <img src="{{ Storage::url($img->image_path) }}" class="thumb-image" alt="Thumbnail">
                </div>
                @endforeach
            </div>
            @endif
            @else
            <div class="main-image-wrapper">
                <div style="font-size: 5rem; color: #ccc;">📦</div>
            </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div class="info-container">
            @if($product->category)
            <span class="meta-badge">{{ $product->category->name }}</span>
            @endif
            
            <h1 class="product-title">{{ $product->name }}</h1>
            
            @if($product->price)
            <div class="product-price">
                ${{ number_format($product->price, 2) }}
            </div>
            @endif
            
            <div class="product-description">
                {!! nl2br(e($product->description)) !!}
            </div>
            
            <a href="{{ route('contact') }}" class="action-btn">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                Enquire About This Product
            </a>
            
            <div style="margin-top: 2rem; display: flex; align-items: center; gap: 1rem; color: #888; font-size: 0.9rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Secure and trusted products
            </div>
        </div>

    </div>

</div>
@endsection
