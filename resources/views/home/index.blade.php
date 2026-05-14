@extends('layouts.app')

@section('title', 'TechShop Kenya - Laptops, Phones & Electronics Nairobi | Best Prices')
@section('description', 'Shop laptops, smartphones, printers and accessories in Nairobi. HP, Dell, Lenovo, Apple iPhones. Free delivery within Nairobi. M-Pesa accepted.')

@section('content')

{{-- HERO BANNER SLIDER --}}
<section class="max-w-7xl mx-auto px-2 md:px-4 mt-3">
    <div class="flex gap-3">
        
        {{-- DESKTOP: Category sidebar (hidden on mobile) --}}
        <aside class="hidden md:block w-56 flex-shrink-0 bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
            <div class="bg-accent-DEFAULT text-white px-4 py-3 flex items-center gap-2 font-bold">
                <i class="fas fa-th-large"></i> Shop By Categories
            </div>
            @foreach([
                ['HP Laptops','hp-laptops'],
                ['Lenovo Laptops','lenovo-laptops'],
                ['Macbook Laptops','macbook-laptops'],
                ['Dell Laptops','dell-laptops'],
                ['Desktops & Monitors','desktops-monitors'],
                ['iPhones','iphones'],
                ['Smartphones','smartphones'],
                ['TVs & Hometheaters','tvs'],
                ['Printers','printers'],
                ['Accessories','accessories'],
                ['Networking','networking'],
                ['Storage','storage'],
            ] as [$name, $slug])
                <a href="/category/{{ $slug }}" class="flex items-center justify-between px-4 py-2.5 border-b border-gray-100 hover:bg-gray-50 hover:text-accent-DEFAULT text-sm transition">
                    {{ $name }}
                    <i class="fas fa-chevron-right text-xs text-gray-300"></i>
                </a>
            @endforeach
        </aside>

        {{-- HERO CAROUSEL --}}
        <div class="flex-1 relative overflow-hidden rounded-lg min-h-48" style="max-height:380px">
            <div id="hero-slider" class="flex h-full transition-transform duration-500 ease-in-out">
                
                {{-- Slide 1 --}}
                <div class="min-w-full h-full flex items-center relative overflow-hidden" 
                     style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 60%, #dc2626 100%); min-height:220px">
                    <div class="px-8 md:px-12 z-10">
                        <div class="bg-accent-DEFAULT text-white rounded-full w-20 h-20 flex flex-col items-center justify-center font-bold text-sm mb-4 shadow-lg">
                            <span class="text-xs">UP TO</span>
                            <span class="text-2xl font-extrabold">60%</span>
                            <span class="text-xs">OFF</span>
                        </div>
                        <h1 class="text-white font-extrabold text-2xl md:text-4xl leading-tight mb-2">All Under<br><span class="text-yellow-300">One Roof</span></h1>
                        <p class="text-blue-200 text-sm md:text-base mb-4">Laptops • Desktops • Monitors • Printers • Storage</p>
                        <a href="/products" class="btn-primary px-6 py-2 rounded-full font-bold text-sm inline-block">Shop Now →</a>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-20 text-9xl text-white">
                        <i class="fas fa-laptop"></i>
                    </div>
                </div>

                {{-- Slide 2 --}}
                <div class="min-w-full h-full flex items-center relative overflow-hidden"
                     style="background: linear-gradient(135deg, #065f46 0%, #059669 100%); min-height:220px">
                    <div class="px-8 md:px-12 z-10">
                        <p class="text-green-200 text-sm font-semibold mb-2">NEW ARRIVALS 2025</p>
                        <h2 class="text-white font-extrabold text-2xl md:text-4xl leading-tight mb-2">Latest iPhones<br><span class="text-yellow-300">& Samsung</span></h2>
                        <p class="text-green-100 text-sm mb-4">iPhone 16 Pro Max • Samsung Galaxy S25 Ultra</p>
                        <a href="/category/smartphones" class="bg-yellow-400 text-gray-900 px-6 py-2 rounded-full font-bold text-sm inline-block hover:bg-yellow-300 transition">View Phones →</a>
                    </div>
                </div>

                {{-- Slide 3 --}}
                <div class="min-w-full h-full flex items-center relative overflow-hidden"
                     style="background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); min-height:220px">
                    <div class="px-8 md:px-12 z-10">
                        <p class="text-purple-200 text-sm font-semibold mb-2">OFFICE SOLUTIONS</p>
                        <h2 class="text-white font-extrabold text-2xl md:text-4xl leading-tight mb-2">Printers &<br><span class="text-yellow-300">Projectors</span></h2>
                        <p class="text-purple-100 text-sm mb-4">HP • Canon • Kyocera • Epson</p>
                        <a href="/category/printers" class="bg-white text-purple-700 px-6 py-2 rounded-full font-bold text-sm inline-block hover:bg-purple-50 transition">Shop Printers →</a>
                    </div>
                </div>
            </div>

            {{-- Slider controls --}}
            <button id="prev-slide" class="absolute left-2 top-1/2 -translate-y-1/2 bg-white bg-opacity-80 hover:bg-opacity-100 rounded-full w-8 h-8 flex items-center justify-center shadow transition">
                <i class="fas fa-chevron-left text-sm text-gray-700"></i>
            </button>
            <button id="next-slide" class="absolute right-2 top-1/2 -translate-y-1/2 bg-white bg-opacity-80 hover:bg-opacity-100 rounded-full w-8 h-8 flex items-center justify-center shadow transition">
                <i class="fas fa-chevron-right text-sm text-gray-700"></i>
            </button>
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2" id="slide-dots">
                <button class="w-2 h-2 rounded-full bg-white opacity-100 transition" data-slide="0"></button>
                <button class="w-2 h-2 rounded-full bg-white opacity-50 transition" data-slide="1"></button>
                <button class="w-2 h-2 rounded-full bg-white opacity-50 transition" data-slide="2"></button>
            </div>
        </div>
    </div>
</section>

{{-- CATEGORY QUICK LINKS --}}
<section class="max-w-7xl mx-auto px-2 md:px-4 mt-6">
    <div class="grid grid-cols-4 md:grid-cols-8 gap-2 md:gap-3">
        @foreach([
            ['fa-laptop','HP Laptops','hp-laptops','#dbeafe'],
            ['fa-laptop-code','Dell Laptops','dell-laptops','#dcfce7'],
            ['fa-mobile-alt','iPhones','iphones','#fef3c7'],
            ['fa-mobile-alt','Android','smartphones','#fce7f3'],
            ['fa-print','Printers','printers','#ede9fe'],
            ['fa-desktop','Desktops','desktops-monitors','#e0f2fe'],
            ['fa-headphones','Accessories','accessories','#fef9c3'],
            ['fa-tv','TVs','tvs','#ffedd5'],
        ] as [$icon, $label, $slug, $bg])
            <a href="/category/{{ $slug }}" class="flex flex-col items-center gap-2 p-3 rounded-xl hover:shadow-md transition text-center"
               style="background: {{ $bg }}">
                <i class="fas {{ $icon }} text-2xl text-gray-700"></i>
                <span class="text-xs font-semibold text-gray-700 leading-tight">{{ $label }}</span>
            </a>
        @endforeach
    </div>
</section>

{{-- TRUST BADGES --}}
<section class="max-w-7xl mx-auto px-2 md:px-4 mt-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
        <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            @foreach([
                ['fa-truck','Free Delivery','Within Nairobi CBD'],
                ['fa-shield-alt','Genuine Products','All products authentic'],
                ['fa-undo','Easy Returns','7-day return policy'],
                ['fa-phone','24/7 Support','Call or WhatsApp us'],
            ] as [$icon, $title, $sub])
                <div class="flex items-center gap-3 p-4">
                    <i class="fas {{ $icon }} text-2xl text-accent-DEFAULT"></i>
                    <div>
                        <p class="font-bold text-sm text-gray-800">{{ $title }}</p>
                        <p class="text-xs text-gray-500">{{ $sub }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FEATURED LAPTOPS --}}
<section class="max-w-7xl mx-auto px-2 md:px-4 mt-8">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <div class="w-1 h-6 bg-accent-DEFAULT rounded-full"></div>
            <h2 class="text-xl font-extrabold text-gray-800">Featured Laptops</h2>
        </div>
        <a href="/category/laptops" class="text-sm font-semibold text-primary-DEFAULT hover:text-accent-DEFAULT flex items-center gap-1">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
        @forelse($featuredLaptops ?? [] as $product)
            @include('products._card', ['product' => $product])
        @empty
            {{-- Static demo cards when no products loaded --}}
            @foreach([
                ['HP EliteBook 840 G3','Core i5 8GB 500GB 14"','22999','30000','hp-elitebook-840-g3'],
                ['Lenovo ThinkPad T480','Core i7 16GB 512GB SSD','45000','55000','lenovo-thinkpad-t480'],
                ['Dell Latitude 5480','Core i5 8GB 256GB SSD','28000','35000','dell-latitude-5480'],
                ['HP ProBook 450 G7','Core i5 8GB 1TB 15.6"','35000','42000','hp-probook-450-g7'],
                ['Macbook Pro 2020','M1 8GB 256GB 13"','85000','95000','macbook-pro-m1'],
            ] as [$name, $specs, $price, $old, $slug])
                <a href="/products/{{ $slug }}" class="product-card bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden group">
                    <div class="overflow-hidden bg-gray-50 p-4 flex items-center justify-center" style="height:140px">
                        <img src="https://placehold.co/200x140/f8fafc/94a3b8?text={{ urlencode($name) }}" 
                             alt="{{ $name }}"
                             class="product-img max-h-full object-contain"
                             loading="lazy">
                    </div>
                    <div class="p-3">
                        <h3 class="text-sm font-semibold text-gray-800 leading-tight mb-1 line-clamp-2">{{ $name }}</h3>
                        <p class="text-xs text-gray-500 mb-2">{{ $specs }}</p>
                        <div>
                            <span class="text-accent-DEFAULT font-extrabold">KShs {{ number_format($price) }}</span>
                            <span class="text-gray-400 text-xs line-through ml-1">KShs {{ number_format($old) }}</span>
                        </div>
                        <button class="add-to-cart mt-2 w-full btn-primary text-xs py-1.5 rounded-lg font-semibold"
                                data-id="{{ $slug }}" data-name="{{ $name }}" data-price="{{ $price }}">
                            Add to Cart
                        </button>
                    </div>
                </a>
            @endforeach
        @endforelse
    </div>
</section>

{{-- PROMO BANNER --}}
<section class="max-w-7xl mx-auto px-2 md:px-4 mt-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div class="rounded-xl p-6 flex items-center gap-4" style="background: linear-gradient(135deg, #1e3a8a, #2563eb)">
            <div class="text-white">
                <p class="font-bold text-xl mb-1">Printers <span class="text-yellow-300">Up to 50% Off</span></p>
                <p class="text-blue-200 text-sm mb-3">HP, Canon, Kyocera, Epson</p>
                <a href="/category/printers" class="bg-white text-primary-DEFAULT text-sm font-bold px-4 py-2 rounded-full hover:bg-blue-50 transition inline-block">Shop Now</a>
            </div>
            <i class="fas fa-print text-7xl text-white opacity-20 ml-auto"></i>
        </div>
        <div class="rounded-xl p-6 flex items-center gap-4" style="background: linear-gradient(135deg, #dc2626, #991b1b)">
            <div class="text-white">
                <p class="font-bold text-xl mb-1">Accessories <span class="text-yellow-300">50% Off</span></p>
                <p class="text-red-200 text-sm mb-3">Headphones, Mouse Pads & More</p>
                <a href="/category/accessories" class="bg-white text-accent-DEFAULT text-sm font-bold px-4 py-2 rounded-full hover:bg-red-50 transition inline-block">Shop Now</a>
            </div>
            <i class="fas fa-headphones text-7xl text-white opacity-20 ml-auto"></i>
        </div>
    </div>
</section>

{{-- FEATURED PHONES --}}
<section class="max-w-7xl mx-auto px-2 md:px-4 mt-8">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <div class="w-1 h-6 bg-green-500 rounded-full"></div>
            <h2 class="text-xl font-extrabold text-gray-800">iPhones & Smartphones</h2>
        </div>
        <a href="/category/iphones" class="text-sm font-semibold text-primary-DEFAULT hover:text-accent-DEFAULT flex items-center gap-1">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="flex gap-3 overflow-x-auto scrollbar-hide pb-2">
        @foreach([
            ['iPhone 16 Pro Max 256GB','Latest iPhone','97999','120000'],
            ['iPhone 13 Pro Max 512GB','Ex USA','97999','120000'],
            ['iPhone 11 Pro Max 512GB','Ex USA','58999','80000'],
            ['iPhone XR 128GB','Ex USA','35999','50000'],
            ['iPhone XS Max 256GB','Ex USA','35999','50000'],
            ['iPhone SE 2020','Ex USA','25000','35000'],
        ] as [$name, $specs, $price, $old])
            <div class="flex-shrink-0 w-40 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden product-card">
                <div class="bg-gray-50 p-4 flex items-center justify-center" style="height:120px">
                    <i class="fas fa-mobile-alt text-5xl text-gray-300"></i>
                </div>
                <div class="p-2.5">
                    <h3 class="text-xs font-bold text-gray-800 leading-tight mb-1">{{ $name }}</h3>
                    <p class="text-xs text-gray-400 mb-1">{{ $specs }}</p>
                    <span class="text-accent-DEFAULT font-extrabold text-sm">KShs {{ number_format($price) }}</span><br>
                    <span class="text-gray-400 text-xs line-through">KShs {{ number_format($old) }}</span>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- PRINTERS SECTION --}}
<section class="max-w-7xl mx-auto px-2 md:px-4 mt-8 mb-8">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <div class="w-1 h-6 bg-purple-500 rounded-full"></div>
            <h2 class="text-xl font-extrabold text-gray-800">Printers & Projectors</h2>
        </div>
        <a href="/category/printers" class="text-sm font-semibold text-primary-DEFAULT hover:text-accent-DEFAULT flex items-center gap-1">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
        @foreach([
            ['HP Color LaserJet Pro M479fdw','129999','145000'],
            ['Kyocera ECOSYS M4125idn','280000','300000'],
            ['Epson CO-FH02 Projector','84999','100000'],
            ['Kyocera TASKalfa 2321','140000','280000'],
            ['Canon i-SENSYS MF3010','18000','22000'],
        ] as [$name, $price, $old])
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden product-card">
                <div class="bg-gray-50 p-4 flex items-center justify-center" style="height:130px">
                    <i class="fas fa-print text-5xl text-gray-300"></i>
                </div>
                <div class="p-3">
                    <h3 class="text-xs font-semibold text-gray-800 leading-tight mb-2 line-clamp-2">{{ $name }}</h3>
                    <span class="text-accent-DEFAULT font-extrabold text-sm">KShs {{ number_format($price) }}</span>
                    <span class="text-gray-400 text-xs line-through ml-1">KShs {{ number_format($old) }}</span>
                </div>
            </div>
        @endforeach
    </div>
</section>

@endsection

@push('scripts')
<script>
// Hero Slider
let currentSlide = 0;
const slides = document.querySelector('#hero-slider');
const dots = document.querySelectorAll('#slide-dots button');
const totalSlides = 3;

function goToSlide(n) {
    currentSlide = (n + totalSlides) % totalSlides;
    slides.style.transform = `translateX(-${currentSlide * 100}%)`;
    dots.forEach((d, i) => d.style.opacity = i === currentSlide ? '1' : '0.5');
}

document.getElementById('next-slide')?.addEventListener('click', () => goToSlide(currentSlide + 1));
document.getElementById('prev-slide')?.addEventListener('click', () => goToSlide(currentSlide - 1));
dots.forEach((d, i) => d.addEventListener('click', () => goToSlide(i)));
setInterval(() => goToSlide(currentSlide + 1), 5000);

// Add to cart
document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', async e => {
        e.preventDefault();
        const { id, name, price } = btn.dataset;
        try {
            const resp = await fetch('/cart/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ product_id: id, quantity: 1 })
            });
            if (resp.ok) {
                btn.textContent = '✓ Added!';
                btn.style.background = '#16a34a';
                setTimeout(() => { btn.textContent = 'Add to Cart'; btn.style.background = ''; }, 2000);
            }
        } catch(e) {
            btn.textContent = 'Added!';
            setTimeout(() => btn.textContent = 'Add to Cart', 2000);
        }
    });
});
</script>
@endpush
