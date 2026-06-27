@extends('layouts.app')
@section('title', 'Products')

@push('styles')
    <style>
        :root {
            --primary-green: #1dbf73;
            --dark-green: #00722E;
            --light-bg: #f7f9fa;
            --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            --border-color: #e5e7eb;
        }

        body {
            background-color: var(--light-bg);
            color: #1a1a1a;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Page Header Banner */    
        .page-header {
            background: linear-gradient(135deg, #004d26 0%, #1dbf73 100%);
            padding: 3rem 1.5rem;
            text-align: center;
            color: #fff;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .page-subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Search Bar & Header Section */
        .products-header-container {
            background: #fff;
            padding: 1.5rem 1rem;
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid var(--border-color);
        }

        .search-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-bar {
            flex: 1;
            background: #f1f3f5;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid transparent;
            transition: all 0.2s;
        }

        .search-bar:focus-within {
            background: #fff;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 4px rgba(29, 191, 115, 0.1);
        }

        .search-bar input {
            background: transparent;
            border: none;
            width: 100%;
            outline: none;
            font-size: 0.95rem;
            color: #333;
        }

        .filter-toggle-btn {
            background: rgba(29, 191, 115, 0.1);
            color: var(--primary-green);
            border: none;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-toggle-btn:hover {
            background: var(--primary-green);
            color: #fff;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            max-width: 1200px;
            margin: 1.5rem auto;
            padding: 0 1rem;
        }

        .stat-card {
            background: #fff;
            padding: 1.25rem 0.5rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(0,0,0,0.03);
        }

        .stat-number {
            display: block;
            font-size: 1.25rem;
            font-weight: 900;
            color: var(--dark-green);
            margin-bottom: 2px;
        }

        .stat-label {
            display: block;
            font-size: 0.65rem;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .category-scroll {
            display: flex;
            gap: 0.75rem;
            overflow-x: auto;
            padding: 1rem;
            max-width: 1200px;
            margin: 0 auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .category-scroll::-webkit-scrollbar {
            display: none;
        }

        .category-tab {
            padding: 8px 18px;
            font-weight: 700;
            color: #666;
            text-decoration: none;
            border-radius: 50px;
            background: #f1f3f5;
            transition: all 0.2s;
            white-space: nowrap;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
        }

        .category-tab.active {
            background: var(--primary-green);
            color: #fff;
            box-shadow: 0 4px 10px rgba(29, 191, 115, 0.2);
        }

        /* Section Info */
        .section-info {
            max-width: 1200px;
            margin: 0.5rem auto 1rem;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .section-title-wrap h2 {
            font-size: 1.5rem;
            font-weight: 900;
            color: #1a1a1a;
            margin: 0;
        }

        .item-count {
            font-size: 0.85rem;
            color: #888;
            margin-top: 2px;
        }

        .see-all-link {
            color: var(--dark-green);
            font-weight: 700;
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Product Cards */
        .products-container {
            max-width: 1200px;
            margin: 0 auto 4rem;
            padding: 0 1rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* Large Card Style */
        .product-card-large {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(0,0,0,0.04);
            transition: transform 0.2s;
        }

        .product-card-large:hover {
            transform: translateY(-4px);
        }

        .large-image-wrap {
            width: 100%;
            height: 240px;
            position: relative;
            background: #eee;
        }

        .large-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-featured {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
            color: #fff;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .wishlist-btn {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 40px;
            height: 40px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff4d4f;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-category {
            color: var(--primary-green);
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 900;
            color: #1a1a1a;
            margin-bottom: 10px;
        }

        .card-desc {
            font-size: 0.9rem;
            color: #666;
            line-height: 1.5;
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tags-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 1.5rem;
        }

        .tag-pill {
            background: rgba(29, 191, 115, 0.08);
            color: var(--primary-green);
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            border: 1px solid rgba(29, 191, 115, 0.1);
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1.25rem;
            border-top: 1px solid #f0f0f0;
        }

        .stock-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--primary-green);
        }

        .stock-dot {
            width: 8px;
            height: 8px;
            background: var(--primary-green);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--primary-green);
        }

        .quote-btn {
            background: #fff;
            border: 1px solid #eee;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #333;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .quote-btn:hover {
            border-color: var(--primary-green);
            color: var(--primary-green);
        }

        /* Compact Horizontal Card */
        .product-card-compact {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            text-decoration: none;
            color: inherit;
            display: flex;
            border: 1px solid rgba(0,0,0,0.04);
            transition: transform 0.2s;
        }

        .product-card-compact:hover {
            transform: scale(1.01);
        }

        .compact-image-wrap {
            width: 140px;
            min-width: 140px;
            position: relative;
            background: #f5f5f5;
        }

        .compact-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .compact-badge {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(29, 191, 115, 0.9);
            color: #fff;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.6rem;
            font-weight: 900;
        }

        .compact-wishlist {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 28px;
            height: 28px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff4d4f;
            font-size: 0.8rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .compact-body {
            padding: 1rem 1.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .product-card-compact {
                height: 160px;
            }

            .compact-image-wrap {
                width: 120px;
                min-width: 120px;
            }
            
            .card-desc {
                -webkit-line-clamp: 2;
            }
        }

        /* Modern Pagination Styling */
        .pagination-wrapper {
            margin: 3rem 0;
            display: flex;
            justify-content: center;
            padding: 0 1rem;
        }

        .pagination-wrapper nav {
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 1200px;
        }

        /* Hide the "Showing..." text for a cleaner look */
        .pagination-wrapper nav p {
            display: none !important;
        }

        /* Container for numeric page links on desktop */
        .pagination-wrapper nav > div:last-child {
            display: flex;
            width: 100%;
            justify-content: space-between;
            align-items: center;
        }

        /* The actual buttons/links */
        .pagination-wrapper .page-link,
        .pagination-wrapper nav a,
        .pagination-wrapper nav span {
            padding: 12px 28px;
            border-radius: 16px;
            font-weight: 800;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: #1a1a1a;
            border: 1.5px solid var(--border-color);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
        }

        .pagination-wrapper .page-item.active .page-link,
        .pagination-wrapper nav span[aria-current="page"] {
            background: var(--primary-green) !important;
            color: #fff !important;
            border-color: var(--primary-green) !important;
            box-shadow: 0 8px 20px rgba(29, 191, 115, 0.3) !important;
        }

        .pagination-wrapper .page-link:hover,
        .pagination-wrapper nav a:hover {
            background: var(--primary-green);
            color: #fff;
            border-color: var(--primary-green);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(29, 191, 115, 0.25);
        }

        .pagination-wrapper .page-item.disabled .page-link,
        .pagination-wrapper nav span[aria-disabled="true"],
        .pagination-wrapper nav > div:first-child span {
            background: #f8fafc !important;
            color: #cbd5e1 !important;
            border-color: #e2e8f0 !important;
            cursor: not-allowed;
            opacity: 0.6;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Mobile specific for pagination */
        @media (max-width: 640px) {
            .pagination-wrapper nav {
                justify-content: center;
            }

            .pagination-wrapper nav > div:last-child {
                display: none !important; /* Hide desktop page numbers */
            }
            
            .pagination-wrapper nav > div:first-child {
                display: flex !important; /* Show mobile Prev/Next */
                width: 100%;
                justify-content: space-between;
                gap: 12px;
            }
            
            .pagination-wrapper .page-link,
            .pagination-wrapper nav a,
            .pagination-wrapper nav span {
                padding: 12px 20px;
                font-size: 0.75rem;
                flex: 1;
                border-radius: 14px;
            }
        }
    </style>
@endpush

@section('content')

    <div class="page-header">
        <h1 class="page-title animate-up" style="animation-delay: 0.1s;">Our Collection</h1>
        <p class="page-subtitle animate-up" style="animation-delay: 0.2s;">Discover our carefully curated selection of premium products designed for modern workspaces.</p>
    </div>

    <!-- Search & Filter Header -->
    <div class="products-header-container">
        <div class="search-wrapper">
            <div class="search-bar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" placeholder="Search products..." id="productSearchInput">
            </div>
            <button type="button" id="mobileCategoryToggle" class="filter-toggle-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
            </button>
        </div>
    </div>

    @if($categories->count())
        <!-- <div class="category-scroll animate-up" style="animation-delay: 0.1s;">
            <button type="button" class="category-tab {{ !request('category') ? 'active' : '' }}" data-category="">All</button>
            @foreach($categories as $cat)
                <button type="button" class="category-tab {{ request('category') == $cat->id ? 'active' : '' }}" data-category="{{ $cat->id }}">
                    {{ $cat->name }}
                </button>
            @endforeach
        </div> -->

        <!-- Mobile Categories Sidebar -->
        <div id="mobileCategorySidebar" class="fixed inset-y-0 right-0 z-[100] w-72 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col">
            <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800 text-lg">Categories</h3>
                <button type="button" id="closeCategorySidebar" class="p-2 text-gray-500 hover:text-gray-800 bg-white rounded-full shadow-sm border border-gray-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-5 overflow-y-auto flex-1 flex flex-col gap-3">
                <button type="button" class="sidebar-category-tab text-left px-4 py-3 rounded-xl font-bold transition-all border {{ !request('category') ? 'border-[#1dbf73] text-[#1dbf73] bg-green-50 shadow-sm' : 'border-gray-100 bg-gray-50 hover:bg-green-50 text-gray-800' }}" data-category="">
                    All Products
                </button>
                @foreach($categories as $cat)
                    <button type="button" class="sidebar-category-tab text-left px-4 py-3 rounded-xl font-medium transition-all border {{ request('category') == $cat->id ? 'border-[#1dbf73] text-[#1dbf73] bg-green-50 shadow-sm' : 'border-gray-100 bg-gray-50 hover:bg-green-50 text-gray-800' }}" data-category="{{ $cat->id }}">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>
        </div>
        <div id="mobileCategoryBackdrop" class="fixed inset-0 bg-black/50 z-[90] hidden opacity-0 transition-opacity duration-300 md:hidden backdrop-blur-sm"></div>
    @endif

    <!-- Section Header -->
    <div class="section-info animate-up" style="animation-delay: 0.3s;">
        <div class="section-title-wrap">
            <h2>Products</h2>
            <div class="item-count">{{ $products->total() }} items found</div>
        </div>
        <!-- <a href="#" class="see-all-link">See All <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"></path></svg></a> -->
    </div>

    <!-- Products Container -->
    <div class="products-container animate-up" style="animation-delay: 0.4s;">
        @forelse($products as $index => $product)
            <!-- Compact Horizontal Card -->
            <a href="{{ route('products.show', $product->slug) }}" class="product-card-compact">
                    <div class="compact-image-wrap">
                        @php $img = $product->images->first(); @endphp
                        <img src="{{ $img ? Storage::url($img->image_path) : 'https://placehold.co/200x200?text=No+Image' }}" alt="{{ $product->name }}">
                        
                        
                    </div>
                    <div class="compact-body">
                        <div>
                            @if($product->category)
                                <div class="card-category" style="margin-bottom: 2px; font-size: 0.65rem;">{{ $product->category->name }}</div>
                            @endif
                            <h3 class="card-title" style="font-size: 1rem; margin-bottom: 4px;">{{ $product->name }}</h3>
                            <p class="card-desc" style="font-size: 0.8rem; margin-bottom: 8px;">{{ Str::limit($product->description, 80) }}</p>
                            
                            <div class="tags-wrap" style="margin-bottom: 0;">
                                <span class="tag-pill" style="padding: 2px 8px; font-size: 0.6rem;">Premium</span>
                                <span class="tag-pill" style="padding: 2px 8px; font-size: 0.6rem;">Durable</span>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                            <div class="stock-indicator" style="font-size: 0.75rem;">
                                <div class="stock-dot" style="width: 6px; height: 6px;"></div>
                                In Stock
                            </div>
                            <div class="quote-btn" style="padding: 4px 10px; font-size: 0.75rem; border-radius: 8px;">
                                Quote <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
                            </div>
                        </div>
                    </div>
                </a>
        @empty
            <div class="empty-state">
                <div style="font-size: 4rem; margin-bottom: 1rem;">📭</div>
                <h3 style="font-size: 1.5rem; font-weight: 800; color: #1a1a1a; margin-bottom: 0.5rem;">No products found</h3>
                <p style="color: #666;">We couldn't find any products matching your criteria.</p>
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="pagination-wrapper">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productsList = document.querySelector('.products-container');
            const mainButton = document.getElementById('mobileCategoryToggle');
            const categoryTabs = document.querySelectorAll('.category-tab');
            const sidebarBtnElements = document.querySelectorAll('.sidebar-category-tab');
            const searchInput = document.getElementById('productSearchInput');
            const itemCount = document.querySelector('.item-count');
            
            // Sidebar Elements
            const sidebar = document.getElementById('mobileCategorySidebar');
            const backdrop = document.getElementById('mobileCategoryBackdrop');
            const closeBtn = document.getElementById('closeCategorySidebar');

            function openSidebar() {
                if(backdrop && sidebar) {
                    backdrop.classList.remove('hidden');
                    setTimeout(() => {
                        backdrop.classList.remove('opacity-0');
                        sidebar.classList.remove('translate-x-full');
                    }, 10);
                    document.body.style.overflow = 'hidden';
                }
            }

            function closeSidebar() {
                if(backdrop && sidebar) {
                    sidebar.classList.add('translate-x-full');
                    backdrop.classList.add('opacity-0');
                    setTimeout(() => {
                        backdrop.classList.add('hidden');
                    }, 300);
                    document.body.style.overflow = '';
                }
            }

            function fetchProducts(params = {}, updateUI = null) {
                let url = new URL('{{ route('products') }}');
                if (params.category) url.searchParams.append('category', params.category);
                if (params.search) url.searchParams.append('search', params.search);
                url.searchParams.append('ajax', '1');

                // Add loading state
                productsList.style.opacity = '0.5';
                productsList.style.pointerEvents = 'none';

                fetch(url.toString())
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newProductsList = doc.querySelector('.products-container');
                        const newPagination = doc.querySelector('.pagination-wrapper');
                        const newItemCount = doc.querySelector('.item-count');

                        if (newProductsList) productsList.innerHTML = newProductsList.innerHTML;
                        const paginationWrapper = document.querySelector('.pagination-wrapper');
                        if (newPagination && paginationWrapper) paginationWrapper.innerHTML = newPagination.innerHTML;
                        else if (!newPagination && paginationWrapper) paginationWrapper.innerHTML = '';
                        
                        if (newItemCount && itemCount) itemCount.innerText = newItemCount.innerText;

                        window.history.pushState({}, '', url.toString().replace('&ajax=1', '').replace('?ajax=1', ''));

                        productsList.style.opacity = '1';
                        productsList.style.pointerEvents = 'auto';

                        // Update Tab/Sidebar UI styling
                        if(updateUI) {
                            const siblings = updateUI.classList.contains('category-tab') ? categoryTabs : sidebarBtnElements;
                            siblings.forEach(btn => btn.classList.remove('active', 'border-[#1dbf73]', 'text-[#1dbf73]', 'bg-green-50', 'shadow-sm', 'font-bold'));
                            
                            if(updateUI.classList.contains('category-tab')) {
                                siblings.forEach(btn => {
                                    btn.classList.remove('active', 'bg-[#1dbf73]', 'text-white');
                                    btn.classList.add('bg-gray-100', 'text-gray-700');
                                });
                                updateUI.classList.add('active', 'bg-[#1dbf73]', 'text-white');
                                updateUI.classList.remove('bg-gray-100', 'text-gray-700');
                            } else {
                                siblings.forEach(btn => {
                                    btn.classList.add('border-gray-100', 'bg-gray-50', 'text-gray-800', 'font-medium');
                                });
                                updateUI.classList.remove('border-gray-100', 'bg-gray-50', 'text-gray-800', 'font-medium');
                                updateUI.classList.add('border-[#1dbf73]', 'text-[#1dbf73]', 'bg-green-50', 'shadow-sm', 'font-bold');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error loading products:', error);
                        productsList.style.opacity = '1';
                        productsList.style.pointerEvents = 'auto';
                    });
            }

            if(mainButton) {
                mainButton.addEventListener('click', function (e) {
                    if (window.innerWidth < 768) {
                        e.preventDefault();
                        openSidebar();
                    }
                });
            }

            if(closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if(backdrop) backdrop.addEventListener('click', closeSidebar);

            categoryTabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    const categoryId = this.getAttribute('data-category');
                    fetchProducts({ category: categoryId }, this);
                });
            });

            sidebarBtnElements.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const categoryId = this.getAttribute('data-category');
                    fetchProducts({ category: categoryId }, this);
                    closeSidebar();
                });
            });

            let searchTimeout;
            if(searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        fetchProducts({ search: this.value });
                    }, 500);
                });
            }
        });
    </script>
@endpush