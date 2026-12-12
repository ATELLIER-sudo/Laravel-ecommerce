# VoltGrid — Laravel 11 E-Commerce Storefront (CRUD + Image Upload)

**IT-WD3 Practical Examination** — A full-featured Laravel 11 E-Commerce web application for tech & gadgets featuring complete **CRUD** (Create, Read, Update, Delete), real **Image Upload** stored in `storage/app/public/products/`, SQLite database persistence, pagination, live search, category filtering, price sorting, inventory dashboard, and a session-based shopping cart.

## Features Implemented
- **Database Schema (`categories` & `products`):** Foreign key relationship (`category_id`), `name`, `description`, `price` (decimal), `stock` (integer), and `image` (stored relative public storage path).
- **Create (`POST /products`):** Multipart image upload form (`enctype="multipart/form-data"` + `@csrf`), strict validation (`jpg, jpeg, png, webp`), live client-side image preview, saved via Laravel `public` disk.
- **Read (`GET /`, `/products`, `/products/{id}`, `/manage`):** Responsive storefront catalog with 16 items/page pagination, keyword search, category filter pills/dropdown, price & name sorting, stock status badges, product detail page with related products, and an Inventory Manager dashboard table.
- **Update (`PUT /products/{id}`):** Pre-filled edit form with current photo preview and optional image replacement (automatically deletes the previous image file when replaced).
- **Delete (`DELETE /products/{id}`):** Removes the database record and cleans up the stored image file from disk.
- **Bonus Shopping Cart (`/cart`):** Add to cart, update quantities, remove items, clear cart, and place demo orders.
- **112 Real Products Uploaded:** 112 real tech & gadget products with verified real product images across 6 categories (*Smartphones, Laptops & Tablets, Audio & Headphones, Smartwatches & Wearables, Cameras & Drones, Accessories & Peripherals*).

## Quick Start
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate
php artisan serve
```

Verify product count via Tinker:
```bash
php artisan tinker --execute="echo 'Total Products: ' . App\Models\Product::count() . PHP_EOL . 'With Images: ' . App\Models\Product::whereNotNull('image')->count();"
```
