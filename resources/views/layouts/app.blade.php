<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TechShop Kenya - Laptops, Phones & Electronics Nairobi')</title>
    <meta name="description" content="@yield('description', 'Buy laptops, smartphones, printers and electronics in Nairobi Kenya. Best prices, genuine products.')">
    
    {{-- Tailwind CSS CDN (replace with compiled in production) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#1e3a8a', light: '#2563eb', dark: '#1e40af' },
                        accent:  { DEFAULT: '#dc2626', light: '#ef4444', dark: '#b91c1c' },
                    },
                    fontFamily: { sans: ['Nunito', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    @stack('styles')
    
    <style>
        body { font-family: 'Nunito', sans-serif; }
        .nav-link { transition: color 0.2s; }
        .nav-link:hover { color: #dc2626; }
        .product-card:hover .product-img { transform: scale(1.05); }
        .product-img { transition: transform 0.3s ease; }
        .btn-primary { background: #dc2626; color: white; transition: background 0.2s; }
        .btn-primary:hover { background: #b91c1c; }
        .btn-outline { border: 2px solid #dc2626; color: #dc2626; transition: all 0.2s; }
        .btn-outline:hover { background: #dc2626; color: white; }
        /* Mobile bottom nav */
        .mobile-bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; z-index: 50; }
        /* Smooth dropdown */
        .dropdown-menu { display: none; }
        .dropdown:hover .dropdown-menu,
        .dropdown.open .dropdown-menu { display: block; }
        /* WhatsApp float */
        .whatsapp-float { position: fixed; bottom: 80px; left: 16px; z-index: 40; }
        @media (min-width: 768px) {
            .whatsapp-float { bottom: 24px; }
            .mobile-bottom-nav { display: none; }
        }
        /* Cart badge */
        .cart-badge { position: absolute; top: -8px; right: -8px; background: #dc2626; color: white; border-radius: 50%; width: 20px; height: 20px; font-size: 11px; display: flex; align-items: center; justify-content: center; }
        /* Scrollbar hide */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

{{-- TOP BAR --}}
<div class="bg-primary-DEFAULT text-white text-xs py-2 px-4 flex justify-between items-center">
    <a href="/about#location" class="flex items-center gap-1 hover:underline">
        <i class="fas fa-map-marker-alt"></i>
        <span class="hidden sm:inline">View Shop Location - Moi Avenue, Nairobi</span>
        <span class="sm:hidden">Our Location</span>
    </a>
    <a href="tel:0708740608" class="flex items-center gap-1 hover:underline font-semibold">
        <i class="fas fa-phone"></i> 0708 740 608
    </a>
</div>

{{-- MAIN HEADER --}}
<header class="bg-white shadow-md sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-3">
        
        {{-- Logo --}}
        <a href="/" class="flex-shrink-0">
            <div class="flex items-center gap-2">
                <div class="bg-primary-DEFAULT text-white rounded-lg p-2">
                    <i class="fas fa-laptop text-xl"></i>
                </div>
                <div class="hidden sm:block">
                    <div class="text-primary-DEFAULT font-extrabold text-lg leading-tight">TechShop</div>
                    <div class="text-accent-DEFAULT font-bold text-sm leading-tight">NAIROBI KENYA</div>
                </div>
            </div>
        </a>

        {{-- Search Bar --}}
        <form action="/search" method="GET" class="flex-1 flex gap-0">
            <input 
                type="text" 
                name="q" 
                placeholder="Search laptops, phones, printers..."
                value="{{ request('q') }}"
                class="flex-1 border-2 border-accent-DEFAULT rounded-l-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-accent-DEFAULT"
            >
            <button type="submit" class="bg-accent-DEFAULT text-white px-4 rounded-r-full hover:bg-accent-dark transition">
                <i class="fas fa-search"></i>
            </button>
        </form>

        {{-- Cart + Account --}}
        <div class="flex items-center gap-3 flex-shrink-0">
            <a href="/cart" class="relative hidden sm:flex items-center gap-1 text-gray-700 hover:text-accent-DEFAULT">
                <i class="fas fa-shopping-cart text-xl"></i>
                @if(session('cart_count', 0) > 0)
                    <span class="cart-badge">{{ session('cart_count') }}</span>
                @endif
                <span class="text-xs font-semibold">KShs {{ number_format(session('cart_total', 0)) }}</span>
            </a>
            @auth
                <a href="/account" class="hidden sm:flex items-center gap-1 text-gray-700 hover:text-accent-DEFAULT text-sm">
                    <i class="fas fa-user-circle text-xl"></i>
                </a>
            @else
                <a href="/login" class="hidden sm:block btn-outline text-xs px-3 py-1 rounded-full font-semibold">Login</a>
            @endauth
        </div>
    </div>

    {{-- DESKTOP NAVIGATION --}}
    <nav class="hidden md:block bg-gray-100 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 flex items-center gap-1">
            
            {{-- Categories Mega Menu --}}
            <div class="dropdown relative">
                <button class="flex items-center gap-2 bg-accent-DEFAULT text-white px-4 py-3 font-semibold text-sm">
                    <i class="fas fa-th-large"></i> Shop By Categories <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div class="dropdown-menu absolute left-0 top-full bg-white shadow-xl border border-gray-100 z-50 w-56">
                    @foreach($categories ?? [] as $cat)
                        <a href="/category/{{ $cat->slug }}" class="flex items-center justify-between px-4 py-3 hover:bg-gray-50 text-sm border-b border-gray-50">
                            {{ $cat->name }}
                            @if($cat->children_count > 0)
                                <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                            @endif
                        </a>
                    @endforeach
                    {{-- Fallback static links --}}
                    <a href="/category/hp-laptops" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">HP Laptops</a>
                    <a href="/category/lenovo-laptops" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">Lenovo Laptops</a>
                    <a href="/category/macbook-laptops" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">Macbook Laptops</a>
                    <a href="/category/dell-laptops" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">Dell Laptops</a>
                    <a href="/category/desktops-monitors" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">Desktops & Monitors</a>
                    <a href="/category/iphones" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">iPhones</a>
                    <a href="/category/smartphones" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">Smartphones</a>
                    <a href="/category/printers" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">Printers & Projectors</a>
                    <a href="/category/accessories" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm border-b">Accessories</a>
                    <a href="/category/tvs" class="flex items-center px-4 py-3 hover:bg-gray-50 text-sm">TVs & Home Theatres</a>
                </div>
            </div>

            <a href="/category/laptops" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700 flex items-center gap-1">
                Laptops <i class="fas fa-chevron-down text-xs"></i>
            </a>
            <a href="/category/accessories" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700">Accessories</a>
            <a href="/category/smartphones" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700">Phones</a>
            <a href="/category/iphones" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700">iPhones</a>
            <a href="/category/tvs" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700">TVs</a>
            <a href="/category/desktops-monitors" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700">Desktops & Monitors</a>
            <a href="/category/printers" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700">Printers</a>
            <a href="/category/networking" class="nav-link px-3 py-3 text-sm font-semibold text-gray-700">Networking</a>
        </div>
    </nav>
</header>

{{-- MAIN CONTENT --}}
<main class="pb-20 md:pb-0">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 text-sm flex items-center justify-between max-w-7xl mx-auto mt-4 rounded">
            <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    @endif

    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="bg-primary-DEFAULT text-white mt-12 hidden md:block">
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-2 md:grid-cols-4 gap-8">
        <div>
            <h3 class="font-bold text-lg mb-4 border-b border-blue-600 pb-2">Quick Links</h3>
            <ul class="space-y-2 text-sm text-blue-200">
                <li><a href="/category/storage" class="hover:text-white">Storage</a></li>
                <li><a href="/category/desktops-monitors" class="hover:text-white">Desktops</a></li>
                <li><a href="/category/monitors" class="hover:text-white">Monitors</a></li>
                <li><a href="/category/accessories" class="hover:text-white">Accessories</a></li>
                <li><a href="/category/printers" class="hover:text-white">Printers & Projectors</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-4 border-b border-blue-600 pb-2">Our Categories</h3>
            <ul class="space-y-2 text-sm text-blue-200">
                <li><a href="/category/hp-laptops" class="hover:text-white">HP Laptops</a></li>
                <li><a href="/category/dell-laptops" class="hover:text-white">Dell Laptops</a></li>
                <li><a href="/category/acer-laptops" class="hover:text-white">Acer Laptops</a></li>
                <li><a href="/category/lenovo-laptops" class="hover:text-white">Lenovo Laptops</a></li>
                <li><a href="/category/macbook-laptops" class="hover:text-white">Macbook Laptops</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-4 border-b border-blue-600 pb-2">My Account</h3>
            <ul class="space-y-2 text-sm text-blue-200">
                <li><a href="/orders" class="hover:text-white">Orders</a></li>
                <li><a href="/account" class="hover:text-white">My Account</a></li>
                <li><a href="/privacy-policy" class="hover:text-white">Privacy Policy</a></li>
                <li><a href="/account/details" class="hover:text-white">Account Details</a></li>
                <li><a href="/track-order" class="hover:text-white">Track Your Order</a></li>
                <li><a href="/refund-policy" class="hover:text-white">Refund & Returns Policy</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold text-lg mb-4 border-b border-blue-600 pb-2">Talk To Us Today</h3>
            <ul class="space-y-3 text-sm text-blue-200">
                <li>
                    <p class="text-white font-semibold mb-1">Phone:</p>
                    <a href="tel:0708740608" class="hover:text-white">0708 740 608</a><br>
                    <a href="tel:0718028214" class="hover:text-white">0718 028 214</a>
                </li>
                <li>
                    <p class="text-white font-semibold mb-1">Email:</p>
                    <a href="mailto:info@techshopkenya.co.ke" class="hover:text-white">info@techshopkenya.co.ke</a>
                </li>
                <li>
                    <p class="text-white font-semibold mb-1">Location:</p>
                    <span>Moi Avenue, Nairobi Kenya</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="border-t border-blue-700 py-4 px-4">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-blue-300">&copy; {{ date('Y') }} TechShop Kenya — All Rights Reserved</p>
            <div class="flex items-center gap-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/200px-Visa_Inc._logo.svg.png" alt="Visa" class="h-6 bg-white rounded px-1">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/200px-Mastercard-logo.svg.png" alt="Mastercard" class="h-6 bg-white rounded px-1">
                <span class="bg-green-600 text-white text-xs font-bold px-2 py-1 rounded">M-PESA</span>
            </div>
        </div>
    </div>
</footer>

{{-- MOBILE BOTTOM NAVIGATION --}}
<nav class="mobile-bottom-nav bg-white border-t border-gray-200 shadow-xl md:hidden">
    <div class="flex justify-around py-2">
        <a href="/" class="flex flex-col items-center gap-1 text-xs {{ request()->is('/') ? 'text-accent-DEFAULT' : 'text-gray-500' }}">
            <i class="fas fa-home text-xl"></i> Home
        </a>
        <button onclick="document.getElementById('mobile-categories').classList.toggle('hidden')" class="flex flex-col items-center gap-1 text-xs text-gray-500">
            <i class="fas fa-th-large text-xl"></i> Categories
        </button>
        <a href="/search" class="flex flex-col items-center gap-1 text-xs text-gray-500">
            <i class="fas fa-search text-xl"></i> Search
        </a>
        <a href="/cart" class="flex flex-col items-center gap-1 text-xs relative text-gray-500">
            <i class="fas fa-shopping-cart text-xl"></i>
            @if(session('cart_count', 0) > 0)
                <span class="cart-badge" style="top:-4px;right:4px">{{ session('cart_count') }}</span>
            @endif
            Cart
        </a>
        <a href="/account" class="flex flex-col items-center gap-1 text-xs text-gray-500">
            <i class="fas fa-user text-xl"></i> Account
        </a>
    </div>
</nav>

{{-- MOBILE CATEGORIES OVERLAY --}}
<div id="mobile-categories" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 md:hidden" onclick="this.classList.add('hidden')">
    <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl max-h-screen overflow-y-auto p-4" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-lg">Shop By Category</h2>
            <button onclick="document.getElementById('mobile-categories').classList.add('hidden')">
                <i class="fas fa-times text-gray-500"></i>
            </button>
        </div>
        <div class="grid grid-cols-2 gap-3">
            @foreach([
                ['icon'=>'fa-laptop','label'=>'HP Laptops','slug'=>'hp-laptops'],
                ['icon'=>'fa-laptop','label'=>'Lenovo Laptops','slug'=>'lenovo-laptops'],
                ['icon'=>'fa-apple-alt','label'=>'Macbooks','slug'=>'macbook-laptops'],
                ['icon'=>'fa-laptop-code','label'=>'Dell Laptops','slug'=>'dell-laptops'],
                ['icon'=>'fa-desktop','label'=>'Desktops','slug'=>'desktops-monitors'],
                ['icon'=>'fa-mobile-alt','label'=>'iPhones','slug'=>'iphones'],
                ['icon'=>'fa-mobile-alt','label'=>'Smartphones','slug'=>'smartphones'],
                ['icon'=>'fa-print','label'=>'Printers','slug'=>'printers'],
                ['icon'=>'fa-headphones','label'=>'Accessories','slug'=>'accessories'],
                ['icon'=>'fa-tv','label'=>'TVs','slug'=>'tvs'],
                ['icon'=>'fa-wifi','label'=>'Networking','slug'=>'networking'],
                ['icon'=>'fa-hdd','label'=>'Storage','slug'=>'storage'],
            ] as $cat)
                <a href="/category/{{ $cat['slug'] }}" class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl hover:bg-blue-50">
                    <i class="fas {{ $cat['icon'] }} text-accent-DEFAULT text-lg w-6 text-center"></i>
                    <span class="text-sm font-semibold">{{ $cat['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- WHATSAPP FLOATING BUTTON --}}
<a href="https://wa.me/254708740608?text=Hello,%20I%20want%20to%20inquire%20about%20your%20products" 
   target="_blank"
   class="whatsapp-float flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-full shadow-lg hover:bg-green-600 transition font-semibold text-sm">
    <i class="fab fa-whatsapp text-2xl"></i>
    <span class="hidden sm:inline">WhatsApp Us 24/7</span>
</a>

@stack('scripts')
<script>
    // Mobile dropdown toggle
    document.querySelectorAll('.dropdown-toggle').forEach(btn => {
        btn.addEventListener('click', e => {
            e.currentTarget.closest('.dropdown').classList.toggle('open');
        });
    });
    // Close dropdown on outside click
    document.addEventListener('click', e => {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('open'));
        }
    });
</script>
</body>
</html>
