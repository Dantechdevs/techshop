@extends('layouts.app')

@section('title', ($product->name ?? 'Product') . ' - TechShop Kenya')
@section('description', $product->meta_description ?? $product->description)

@section('content')
<div class="max-w-7xl mx-auto px-2 md:px-4 mt-4">

    {{-- Breadcrumb --}}
    <nav class="text-xs text-gray-500 mb-4 flex items-center gap-1 flex-wrap">
        <a href="/" class="hover:text-accent-DEFAULT">Home</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="/category/{{ $product->category->slug ?? '#' }}" class="hover:text-accent-DEFAULT">
            {{ $product->category->name ?? 'Products' }}
        </a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-700 font-semibold line-clamp-1">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- PRODUCT IMAGES --}}
        <div>
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 flex items-center justify-center mb-3" style="min-height:300px">
                <img id="main-image"
                     src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/400x300/f8fafc/94a3b8?text='.urlencode($product->name) }}"
                     alt="{{ $product->name }}"
                     class="max-w-full max-h-72 object-contain">
            </div>
            {{-- Thumbnails --}}
            @if($product->images && count($product->images) > 1)
                <div class="flex gap-2 overflow-x-auto pb-2">
                    @foreach($product->images as $img)
                        <button onclick="document.getElementById('main-image').src='{{ asset('storage/'.$img) }}'"
                                class="w-16 h-16 border-2 border-gray-200 rounded-lg overflow-hidden hover:border-accent-DEFAULT transition flex-shrink-0">
                            <img src="{{ asset('storage/'.$img) }}" alt="" class="w-full h-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- PRODUCT DETAILS --}}
        <div>
            <p class="text-xs text-gray-500 mb-1">{{ $product->brand ?? '' }} | SKU: {{ $product->sku ?? 'N/A' }}</p>
            <h1 class="text-xl md:text-2xl font-extrabold text-gray-900 mb-3">{{ $product->name }}</h1>

            {{-- Price --}}
            <div class="flex items-baseline gap-3 mb-4">
                <span class="text-3xl font-extrabold text-accent-DEFAULT">KShs {{ number_format($product->price) }}</span>
                @if($product->old_price)
                    <span class="text-gray-400 text-lg line-through">KShs {{ number_format($product->old_price) }}</span>
                    <span class="bg-accent-DEFAULT text-white text-xs font-bold px-2 py-1 rounded-full">
                        SAVE KShs {{ number_format($product->old_price - $product->price) }}
                    </span>
                @endif
            </div>

            {{-- Stock Status --}}
            <div class="mb-4">
                @if($product->stock > 0)
                    <span class="text-green-600 font-semibold text-sm flex items-center gap-1">
                        <i class="fas fa-check-circle"></i> In Stock ({{ $product->stock }} available)
                    </span>
                @else
                    <span class="text-red-500 font-semibold text-sm flex items-center gap-1">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </span>
                @endif
            </div>

            {{-- Short Description --}}
            @if($product->short_description)
                <p class="text-gray-600 text-sm mb-4">{{ $product->short_description }}</p>
            @endif

            {{-- Quantity + Add to Cart --}}
            <div class="flex items-center gap-3 mb-4">
                <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                    <button id="qty-minus" class="px-3 py-2 bg-gray-50 hover:bg-gray-100 font-bold text-lg">-</button>
                    <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock ?? 99 }}"
                           class="w-12 text-center border-0 py-2 focus:outline-none font-semibold text-sm">
                    <button id="qty-plus" class="px-3 py-2 bg-gray-50 hover:bg-gray-100 font-bold text-lg">+</button>
                </div>
                <button id="add-to-cart-btn"
                        class="btn-primary flex-1 py-3 rounded-xl font-extrabold text-sm flex items-center justify-center gap-2"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ $product->price }}">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            </div>

            {{-- Buy via WhatsApp --}}
            <a href="https://wa.me/254708740608?text=Hi,%20I%20want%20to%20order:%20{{ urlencode($product->name) }}%20at%20KShs%20{{ $product->price }}"
               target="_blank"
               class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-bold text-sm transition mb-4">
                <i class="fab fa-whatsapp text-xl"></i> Order via WhatsApp
            </a>

            {{-- Trust badges --}}
            <div class="grid grid-cols-3 gap-2 text-center border-t border-gray-100 pt-4">
                <div class="text-xs text-gray-500">
                    <i class="fas fa-truck text-accent-DEFAULT text-lg mb-1 block"></i>
                    Free Delivery<br>Nairobi CBD
                </div>
                <div class="text-xs text-gray-500">
                    <i class="fas fa-shield-alt text-accent-DEFAULT text-lg mb-1 block"></i>
                    Genuine<br>Products
                </div>
                <div class="text-xs text-gray-500">
                    <i class="fas fa-undo text-accent-DEFAULT text-lg mb-1 block"></i>
                    7-Day<br>Returns
                </div>
            </div>
        </div>
    </div>

    {{-- PRODUCT TABS --}}
    <div class="mt-8 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex border-b border-gray-100 overflow-x-auto">
            @foreach(['Description', 'Specifications', 'Reviews'] as $tab)
                <button class="tab-btn px-5 py-3 text-sm font-semibold text-gray-500 hover:text-accent-DEFAULT whitespace-nowrap border-b-2 border-transparent"
                        data-tab="{{ strtolower($tab) }}"
                        onclick="showTab(this)">
                    {{ $tab }}
                </button>
            @endforeach
        </div>
        <div id="tab-description" class="tab-content p-5 text-sm text-gray-700 leading-relaxed">
            {!! $product->description ?? '<p>Full product description coming soon.</p>' !!}
        </div>
        <div id="tab-specifications" class="tab-content hidden p-5">
            @if($product->specifications)
                <table class="w-full text-sm">
                    @foreach($product->specifications as $key => $val)
                        <tr class="border-b border-gray-50">
                            <td class="py-2 pr-4 font-semibold text-gray-700 w-1/3">{{ $key }}</td>
                            <td class="py-2 text-gray-600">{{ $val }}</td>
                        </tr>
                    @endforeach
                </table>
            @else
                <p class="text-gray-500">Specifications not available.</p>
            @endif
        </div>
        <div id="tab-reviews" class="tab-content hidden p-5">
            <p class="text-gray-500 text-sm">No reviews yet. Be the first to review this product.</p>
        </div>
    </div>

    {{-- RELATED PRODUCTS --}}
    @if(isset($relatedProducts) && $relatedProducts->count())
        <section class="mt-10">
            <h2 class="text-xl font-extrabold text-gray-800 mb-4">Related Products</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
                @foreach($relatedProducts as $related)
                    @include('products._card', ['product' => $related])
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection

@push('scripts')
<script>
// Qty controls
document.getElementById('qty-minus')?.addEventListener('click', () => {
    const q = document.getElementById('quantity');
    if (parseInt(q.value) > 1) q.value = parseInt(q.value) - 1;
});
document.getElementById('qty-plus')?.addEventListener('click', () => {
    const q = document.getElementById('quantity');
    q.value = parseInt(q.value) + 1;
});

// Tabs
function showTab(btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('border-accent-DEFAULT','text-accent-DEFAULT'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
    btn.classList.add('border-accent-DEFAULT','text-accent-DEFAULT');
    document.getElementById('tab-' + btn.dataset.tab)?.classList.remove('hidden');
}
document.querySelector('.tab-btn')?.click();

// Add to cart
document.getElementById('add-to-cart-btn')?.addEventListener('click', async function() {
    const qty = document.getElementById('quantity').value;
    const btn = this;
    try {
        const resp = await fetch('/cart/add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ product_id: btn.dataset.id, quantity: parseInt(qty) })
        });
        if (resp.ok) {
            btn.innerHTML = '<i class="fas fa-check"></i> Added to Cart!';
            btn.style.background = '#16a34a';
            setTimeout(() => { btn.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Cart'; btn.style.background = ''; }, 3000);
        }
    } catch(e) { console.error(e); }
});
</script>
@endpush
