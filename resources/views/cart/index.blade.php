@extends('layouts.app')
@section('title', 'Shopping Cart - TechShop Kenya')

@section('content')
<div class="max-w-7xl mx-auto px-2 md:px-4 mt-4 pb-4">
    <h1 class="text-2xl font-extrabold text-gray-800 mb-6">Shopping Cart</h1>

    @if(empty($cartItems))
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-12 text-center">
            <i class="fas fa-shopping-cart text-7xl text-gray-200 mb-4 block"></i>
            <h2 class="text-xl font-bold text-gray-600 mb-2">Your cart is empty</h2>
            <p class="text-gray-400 text-sm mb-6">Add some products to continue shopping</p>
            <a href="/products" class="btn-primary px-8 py-3 rounded-full font-bold inline-block">Browse Products</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- CART ITEMS --}}
            <div class="lg:col-span-2 space-y-3">
                @foreach($cartItems as $item)
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex gap-4 cart-item" data-id="{{ $item['id'] }}">
                        <div class="w-20 h-20 flex-shrink-0 bg-gray-50 rounded-lg flex items-center justify-center overflow-hidden">
                            <img src="{{ $item['image'] ?? 'https://placehold.co/80x80/f8fafc/94a3b8?text=Product' }}"
                                 alt="{{ $item['name'] }}"
                                 class="max-w-full max-h-full object-contain">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold text-gray-800 leading-tight mb-1 line-clamp-2">{{ $item['name'] }}</h3>
                            <p class="text-accent-DEFAULT font-extrabold text-sm mb-2">KShs {{ number_format($item['price']) }}</p>
                            
                            <div class="flex items-center gap-3">
                                {{-- Qty --}}
                                <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                                    <button class="qty-btn minus px-2 py-1 bg-gray-50 hover:bg-gray-100 text-sm" data-action="minus">-</button>
                                    <span class="qty-display px-2 text-sm font-semibold">{{ $item['quantity'] }}</span>
                                    <button class="qty-btn plus px-2 py-1 bg-gray-50 hover:bg-gray-100 text-sm" data-action="plus">+</button>
                                </div>
                                <button class="remove-item text-xs text-red-400 hover:text-red-600">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="font-extrabold text-gray-800 item-total">KShs {{ number_format($item['price'] * $item['quantity']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ORDER SUMMARY --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 sticky top-24">
                    <h2 class="font-extrabold text-lg mb-4 pb-3 border-b border-gray-100">Order Summary</h2>
                    
                    <div class="space-y-2 text-sm mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-semibold" id="subtotal">KShs {{ number_format($subtotal ?? 0) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Delivery</span>
                            <span class="font-semibold text-green-600">Free (Nairobi CBD)</span>
                        </div>
                        <div class="flex justify-between text-base font-extrabold border-t pt-2 mt-2">
                            <span>Total</span>
                            <span class="text-accent-DEFAULT" id="total">KShs {{ number_format($subtotal ?? 0) }}</span>
                        </div>
                    </div>

                    {{-- Coupon --}}
                    <div class="flex gap-2 mb-4">
                        <input type="text" placeholder="Coupon code" 
                               class="flex-1 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-accent-DEFAULT">
                        <button class="btn-outline px-3 py-2 rounded-lg text-sm font-semibold">Apply</button>
                    </div>

                    <a href="/checkout" class="btn-primary block text-center py-3 rounded-xl font-extrabold text-sm mb-3">
                        Proceed to Checkout →
                    </a>

                    {{-- M-Pesa note --}}
                    <p class="text-xs text-gray-400 text-center">
                        <i class="fas fa-lock text-green-500 mr-1"></i>
                        Secure checkout • M-Pesa & Card accepted
                    </p>

                    {{-- Pay icons --}}
                    <div class="flex justify-center gap-2 mt-3">
                        <span class="bg-green-600 text-white text-xs font-bold px-2 py-1 rounded">M-PESA</span>
                        <span class="border text-xs px-2 py-1 rounded font-bold text-blue-700">VISA</span>
                        <span class="border text-xs px-2 py-1 rounded font-bold text-red-700">MC</span>
                    </div>

                    <a href="/products" class="block text-center text-xs text-gray-400 hover:text-accent-DEFAULT mt-3">
                        ← Continue Shopping
                    </a>
                </div>
            </div>
        </div>

        {{-- WhatsApp Order --}}
        <div class="mt-6 bg-green-50 border border-green-200 rounded-xl p-4 flex items-center gap-4">
            <i class="fab fa-whatsapp text-4xl text-green-500"></i>
            <div>
                <p class="font-bold text-gray-800">Prefer to order via WhatsApp?</p>
                <p class="text-sm text-gray-500">Chat with us and we'll process your order instantly</p>
            </div>
            <a href="https://wa.me/254708740608" target="_blank"
               class="ml-auto bg-green-500 text-white px-5 py-2 rounded-full font-bold text-sm hover:bg-green-600 transition whitespace-nowrap">
                Chat Now
            </a>
        </div>
    @endif
</div>
@endsection
