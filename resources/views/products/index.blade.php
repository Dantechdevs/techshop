@extends('layouts.app')

@section('title', ($category->name ?? 'All Products') . ' - TechShop Kenya')

@section('content')
<div class="max-w-7xl mx-auto px-2 md:px-4 mt-4">
    
    {{-- BREADCRUMB --}}
    <nav class="text-xs text-gray-500 mb-4 flex items-center gap-1">
        <a href="/" class="hover:text-accent-DEFAULT">Home</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-700 font-semibold">{{ $category->name ?? 'All Products' }}</span>
    </nav>

    {{-- CATEGORY HEADER --}}
    <div class="bg-accent-DEFAULT text-white rounded-lg px-4 py-3 mb-4 flex items-center justify-between">
        <h1 class="font-extrabold text-lg">{{ strtoupper($category->name ?? 'ALL PRODUCTS') }}</h1>
        <span class="text-sm opacity-80">{{ $products->total() ?? 0 }} products</span>
    </div>

    <div class="flex gap-4">

        {{-- FILTER SIDEBAR (desktop) --}}
        <aside class="hidden md:block w-56 flex-shrink-0 space-y-4">
            
            <form id="filter-form" method="GET">
                {{-- Price Filter --}}
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm">
                    <h3 class="font-bold text-sm mb-3">Price Range</h3>
                    <div class="space-y-2">
                        @foreach([
                            ['Under KShs 20,000','0-20000'],
                            ['KShs 20,000 - 50,000','20000-50000'],
                            ['KShs 50,000 - 100,000','50000-100000'],
                            ['KShs 100,000 - 200,000','100000-200000'],
                            ['Over KShs 200,000','200000+'],
                        ] as [$label, $val])
                            <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-accent-DEFAULT">
                                <input type="radio" name="price" value="{{ $val }}" 
                                       {{ request('price') === $val ? 'checked' : '' }}
                                       class="accent-red-600"> {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Brand Filter --}}
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm">
                    <h3 class="font-bold text-sm mb-3">Brand</h3>
                    <div class="space-y-2">
                        @foreach(['HP', 'Dell', 'Lenovo', 'Acer', 'Apple', 'Samsung', 'Canon', 'Kyocera', 'Epson'] as $brand)
                            <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-accent-DEFAULT">
                                <input type="checkbox" name="brands[]" value="{{ $brand }}"
                                       {{ in_array($brand, request('brands', [])) ? 'checked' : '' }}
                                       class="accent-red-600"> {{ $brand }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full py-2 rounded-lg font-bold text-sm">Apply Filters</button>
                <a href="{{ request()->url() }}" class="block text-center text-xs text-gray-500 mt-1 hover:text-accent-DEFAULT">Clear Filters</a>
            </form>
        </aside>

        {{-- PRODUCTS GRID --}}
        <div class="flex-1">

            {{-- Sort + Mobile Filter Bar --}}
            <div class="flex items-center justify-between mb-4 gap-2">
                <button onclick="document.getElementById('mobile-filter').classList.toggle('hidden')" 
                        class="md:hidden flex items-center gap-2 bg-white border border-gray-200 px-3 py-2 rounded-lg text-sm font-semibold">
                    <i class="fas fa-sliders-h"></i> Filters
                </button>
                <select name="sort" onchange="window.location.search='?sort='+this.value"
                        class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white ml-auto">
                    <option value="latest">Latest</option>
                    <option value="price-asc" {{ request('sort') === 'price-asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price-desc" {{ request('sort') === 'price-desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="popular">Most Popular</option>
                </select>
            </div>

            {{-- PRODUCT CARDS --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @forelse($products ?? [] as $product)
                    @include('products._card', compact('product'))
                @empty
                    {{-- Demo products for static view --}}
                    @foreach(range(1,12) as $i)
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden product-card">
                            <div class="bg-gray-50 p-4 flex items-center justify-center" style="height:150px">
                                <i class="fas fa-laptop text-6xl text-gray-200"></i>
                            </div>
                            <div class="p-3">
                                <p class="text-xs text-gray-400 mb-1">Laptops</p>
                                <h3 class="text-sm font-semibold text-gray-800 leading-tight mb-2 line-clamp-2">Sample Product {{ $i }}</h3>
                                <div class="mb-2">
                                    <span class="text-accent-DEFAULT font-extrabold">KShs {{ number_format(rand(15000,150000)) }}</span>
                                    <span class="text-gray-400 text-xs line-through ml-1">KShs {{ number_format(rand(160000,200000)) }}</span>
                                </div>
                                <button class="btn-primary w-full text-xs py-1.5 rounded-lg font-semibold">Add to Cart</button>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>

            {{-- PAGINATION --}}
            @if(isset($products) && $products->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- MOBILE FILTER DRAWER --}}
<div id="mobile-filter" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 md:hidden">
    <div class="absolute right-0 top-0 bottom-0 w-72 bg-white overflow-y-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-lg">Filters</h2>
            <button onclick="document.getElementById('mobile-filter').classList.add('hidden')">
                <i class="fas fa-times text-gray-500"></i>
            </button>
        </div>
        {{-- Same filter form for mobile --}}
        <form method="GET">
            <div class="mb-4">
                <h3 class="font-bold text-sm mb-2">Price Range</h3>
                @foreach([
                    ['Under KShs 20,000','0-20000'],
                    ['KShs 20,000 - 50,000','20000-50000'],
                    ['KShs 50,000 - 100,000','50000-100000'],
                    ['Over KShs 100,000','100000+'],
                ] as [$label, $val])
                    <label class="flex items-center gap-2 text-sm mb-2 cursor-pointer">
                        <input type="radio" name="price" value="{{ $val }}" class="accent-red-600"> {{ $label }}
                    </label>
                @endforeach
            </div>
            <div class="mb-4">
                <h3 class="font-bold text-sm mb-2">Brand</h3>
                @foreach(['HP', 'Dell', 'Lenovo', 'Acer', 'Apple', 'Samsung'] as $brand)
                    <label class="flex items-center gap-2 text-sm mb-2 cursor-pointer">
                        <input type="checkbox" name="brands[]" value="{{ $brand }}" class="accent-red-600"> {{ $brand }}
                    </label>
                @endforeach
            </div>
            <button type="submit" class="btn-primary w-full py-2 rounded-lg font-bold">Apply</button>
        </form>
    </div>
</div>

@endsection
