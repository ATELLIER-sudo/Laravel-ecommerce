<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VoltGrid — Tech & Gadgets E-Commerce')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col antialiased">
    @php
        $cartCount = array_sum(session('cart', []));
    @endphp

    <!-- Sticky VoltGrid Store Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-xl bg-slate-900 group-hover:bg-indigo-600 transition flex items-center justify-center text-white shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-slate-900">VoltGrid</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Tech &amp; Gadgets</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-1 text-sm font-semibold">
                <a href="{{ route('products.index') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('home', 'products.index', 'products.show') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    Storefront
                </a>
                <a href="{{ route('products.manage') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('products.manage') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    Inventory Manager
                </a>
                <a href="{{ route('products.create') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('products.create') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    + Upload Product
                </a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold px-3.5 py-2 rounded-lg shadow-sm transition">
                    <span>+ Add Product</span>
                </a>
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-bold px-3.5 py-2 rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span class="hidden sm:inline">Cart</span>
                    <span class="bg-white/20 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 pt-4">
        @if(session('success'))
            <div class="mb-4 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm font-semibold">
                <span>{{ session('error') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Page Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 pb-14">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p><strong class="text-slate-800">VoltGrid</strong> &copy; {{ date('Y') }} &bull; Laravel 11 E-Commerce CRUD + Image Upload</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Catalog</a>
                <a href="{{ route('products.manage') }}" class="hover:text-indigo-600">Manage Inventory</a>
                <a href="{{ route('products.create') }}" class="hover:text-indigo-600">Upload Product</a>
            </div>
        </div>
    </footer>
</body>
</html>
