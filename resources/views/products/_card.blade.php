<a href="/products/{{ $product->slug }}" 
   class="product-card bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden group block">
    
    {{-- Discount Badge --}}
    @if($product->old_price && $product->old_price > $product->price)
        @php
            $discount = round((($product->old_price - $product->price) / $product->old_price) * 100);
        @endphp
        <div class="relative">
            <span class="absolute top-2 left-2 bg-accent-DEFAULT text-white text-xs font-bold px-2 py-0.5 rounded-full z-10">
                -{{ $discount }}%
            </span>
        </div>
    @endif

    {{-- Product Image --}}
    <div class="overflow-hidden bg-gray-50 p-4 flex items-center justify-center" style="height:150px">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" 
                 alt="{{ $product->name }}"
                 class="product-img max-h-full max-w-full object-contain"
                 loading="lazy">
        @else
            <i class="fas fa-laptop text-6xl text-gray-200"></i>
        @endif
    </div>

    {{-- Product Info --}}
    <div class="p-3">
        <p class="text-xs text-gray-400 mb-1">{{ $product->category->name ?? '' }}</p>
        <h3 class="text-sm font-semibold text-gray-800 leading-tight mb-2 line-clamp-2">
            {{ $product->name }}
        </h3>
        
        {{-- Price --}}
        <div class="mb-2">
            <span class="text-accent-DEFAULT font-extrabold">KShs {{ number_format($product->price) }}</span>
            @if($product->old_price)
                <span class="text-gray-400 text-xs line-through ml-1">KShs {{ number_format($product->old_price) }}</span>
            @endif
        </div>

        {{-- Add to cart button --}}
        <button 
            class="add-to-cart btn-primary w-full text-xs py-1.5 rounded-lg font-semibold"
            data-id="{{ $product->id }}"
            data-name="{{ $product->name }}"
            data-price="{{ $product->price }}"
            onclick="event.preventDefault(); addToCart(this)">
            <i class="fas fa-cart-plus mr-1"></i> Add to Cart
        </button>
    </div>
</a>
