# TechShop Kenya — Laravel E-Commerce Website

A fully mobile-responsive electronics e-commerce website for Nairobi Kenya, built with Laravel 11 and Tailwind CSS.  
Inspired by laptopsnairobi.co.ke.

---

## ✅ Features

- 📱 **Mobile-first** responsive design with bottom navigation bar
- 🛍️ **Product catalog** with categories, brands, price filters
- 🛒 **Shopping cart** (session-based, works for guests)
- 🔍 **Search** with keyword, brand, price filtering
- 💬 **WhatsApp integration** for direct orders
- 📦 **Order management** with M-Pesa payment support
- 🏷️ **Discount badges** and sale pricing
- ✅ **Auth** — login, register, account dashboard
- 🖨️ Categories: Laptops, Phones, iPhones, Printers, Accessories, TVs, Networking

---

## 🚀 Setup Instructions

### 1. Requirements
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 18+

### 2. Install Laravel
```bash
composer create-project laravel/laravel techshop-kenya
cd techshop-kenya
```

### 3. Copy project files
Copy all folders from this package into your Laravel project root, overwriting where prompted.

### 4. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME="TechShop Kenya"
APP_URL=https://yourdomain.co.ke

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=techshop_kenya
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Install Tailwind CSS (production build)
```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
npm run build
```

### 6. Run migrations & seed
```bash
php artisan migrate
php artisan db:seed          # seeds sample categories + products
php artisan storage:link     # enable product image uploads
```

### 7. Start server
```bash
php artisan serve
```

---

## 📁 Project Structure

```
techshop-kenya/
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php        ← Homepage with featured products
│   │   ├── ProductController.php     ← Listing, detail, search
│   │   ├── CategoryController.php    ← Category pages
│   │   ├── CartController.php        ← Session cart (add/update/remove)
│   │   ├── CheckoutController.php    ← Checkout + M-Pesa STK push
│   │   ├── OrderController.php       ← Order tracking & history
│   │   └── AuthController.php        ← Login / register
│   └── Models/
│       ├── Product.php
│       ├── Category.php
│       ├── Order.php
│       └── OrderItem.php
├── resources/views/
│   ├── layouts/app.blade.php         ← Main layout (header, footer, mobile nav)
│   ├── home/index.blade.php          ← Homepage
│   ├── products/
│   │   ├── index.blade.php           ← Product listing with filters
│   │   ├── show.blade.php            ← Single product detail
│   │   └── _card.blade.php           ← Reusable product card
│   ├── cart/index.blade.php          ← Cart page
│   └── checkout/index.blade.php      ← Checkout page
├── routes/web.php                    ← All routes
└── database/migrations/              ← DB schema
```

---

## 📱 Mobile Features

- **Bottom navigation bar**: Home, Categories, Search, Cart, Account
- **Slide-up categories drawer** with all product categories
- **Floating WhatsApp button** for 24/7 support
- **Horizontal scrolling** product rows for phones/accessories
- **Touch-friendly** buttons (minimum 44px tap targets)
- **Sticky header** with search bar always accessible

---

## 💳 M-Pesa Integration

Add to `.env`:
```env
MPESA_CONSUMER_KEY=your_key
MPESA_CONSUMER_SECRET=your_secret
MPESA_SHORTCODE=174379
MPESA_PASSKEY=your_passkey
MPESA_CALLBACK_URL=https://yourdomain.co.ke/mpesa/callback
MPESA_ENV=sandbox   # change to 'production' when live
```

Install Daraja package:
```bash
composer require safaricom/mpesa-php-sdk
```

---

## 🎨 Customization

### Brand colors (in layouts/app.blade.php)
```js
colors: {
    primary: { DEFAULT: '#1e3a8a' },  // Blue (nav, footer)
    accent:  { DEFAULT: '#dc2626' },  // Red  (buttons, prices)
}
```

### Add your logo
Replace the icon in `layouts/app.blade.php` with:
```html
<img src="{{ asset('images/logo.png') }}" alt="Your Shop" class="h-10">
```

---

## 🏪 Product Management

Use Laravel admin panel or add `laravel-admin` / `filament`:
```bash
composer require filament/filament
php artisan filament:install --panels
```

Then create resources for Product, Category, Order management.

---

## 📧 Support

For setup assistance: Contact your developer  
WhatsApp: +254 712 328 150
