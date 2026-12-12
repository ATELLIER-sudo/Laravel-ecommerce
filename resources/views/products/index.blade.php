@extends('layouts.app')

@section('title', 'VoltGrid — Tech & Gadgets Storefront')

@section('content')
    <!-- Compact Storefront Banner + Live Inventory KPIs -->
    <section class="mt-2 mb-6 bg-slate-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-sm">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 px-3 py-1 rounded-full mb-3">
                Official Tech Catalog &bull; Laravel 11 CRUD
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">VoltGrid Gadgets &amp; Electronics Store</h1>
            <p class="mt-2 text-sm text-slate-300">
                Browse authentic smartphones, laptops, audio gear, wearables, cameras, and accessories. Full Create, Read, Update, Delete &amp; Image Upload powered by Laravel 11.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-3 shrink-0">
            <div class="bg-white/10 border border-white/10 rounded-xl px-4 py-3 text-center">
                <span class="block text-xl sm:text-2xl font-extrabold text-white">{{ number_format($stats['total_products']) }}</span>
                <span class="text-[11px] text-slate-300 font-medium">Products</span>
            </div>
            <div class="bg-white/10 border border-white/10 rounded-xl px-4 py-3 text-center">
                <span class="block text-xl sm:text-2xl font-extrabold text-indigo-300">{{ $stats['total_categories'] }}</span>
                <span class="text-[11px] text-slate-300 font-medium">Categories</span>
            </div>
            <div class="bg-white/10 border border-white/10 rounded-xl px-4 py-3 text-center">
                <span class="block text-xl sm:text-2xl font-extrabold text-emerald-300">{{ $stats['in_stock'] }}</span>
                <span class="text-[11px] text-slate-300 font-medium">In Stock</span>
            </div>
        </div>
    </section>

    <!-- Search, Category Filter & Sorting Bar -->
    <section class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 mb-6 shadow-xs space-y-4">
        <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search gadget name, brand, or description..."
                    class="w-full h-10 pl-4 pr-3 rounded-xl border border-slate-300 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none"
                >
            </div>

            <div class="md:col-span-3">
                <select name="category" class="w-full h-10 px-3 rounded-xl border border-slate-300 text-sm bg-white focus:border-indigo-500 outline-none">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }} ({{ $category->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="sort" class="w-full h-10 px-3 rounded-xl border border-slate-300 text-sm bg-white focus:border-indigo-500 outline-none">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest First</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                    <option value="name_asc" @selected(request('sort') === 'name_asc')>Name: A to Z</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 h-10 bg-slate-900 hover:bg-indigo-600 text-white text-sm font-bold rounded-xl transition">
                    Apply
                </button>
                @if(request()->hasAny(['search', 'category', 'sort', 'stock_status']))
                    <a href="{{ route('products.index') }}" class="h-10 px-3 inline-flex items-center justify-center rounded-xl border border-slate-300 text-xs font-bold text-slate-600 hover:bg-slate-100">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Quick Category Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <a href="{{ route('products.index', array_filter(['search' => request('search'), 'sort' => request('sort')])) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap border transition {{ !request('category') ? 'bg-slate-900 text-white border-slate-900' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-slate-400' }}">
                All Products ({{ $stats['total_products'] }})
            </a>
            @foreach($categories as $category)
                <a href="{{ route('products.index', array_filter(['category' => $category->id, 'search' => request('search'), 'sort' => request('sort')])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap border transition {{ (string) request('category') === (string) $category->id ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-slate-400' }}">
                    {{ $category->name }} ({{ $category->products_count }})
                </a>
            @endforeach
        </div>
    </section>

    <!-- Results Meta -->
    <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-slate-600 font-medium">
            Showing <strong class="text-slate-900">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong> of <strong class="text-slate-900">{{ $products->total() }}</strong> products
        </p>
        <a href="{{ route('products.manage') }}" class="text-xs font-bold text-indigo-600 hover:underline">
            Switch to Table View &rarr;
        </a>
    </div>

    <!-- Storefront Product Grid -->
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($products as $product)
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col hover:shadow-md hover:border-slate-300 transition group">
                    <a href="{{ route('products.show', $product) }}" class="relative bg-white aspect-[4/3] p-4 flex items-center justify-center border-b border-slate-100 overflow-hidden">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                            class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-300"
                        >

                        @if($product->stock <= 0)
                            <span class="absolute top-3 left-3 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full bg-rose-100 text-rose-700">
                                Out of Stock
                            </span>
                        @elseif($product->stock <= 5)
                            <span class="absolute top-3 left-3 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">
                                Low Stock ({{ $product->stock }})
                            </span>
                        @else
                            <span class="absolute top-3 left-3 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">
                                {{ $product->stock }} in stock
                            </span>
                        @endif
                    </a>

                    <div class="p-4 flex flex-col flex-1">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600 mb-1">
                            {{ $product->category->name }}
                        </span>

                        <a href="{{ route('products.show', $product) }}" class="font-bold text-slate-900 text-sm leading-snug hover:text-indigo-600 line-clamp-2 mb-1.5">
                            {{ $product->name }}
                        </a>

                        <p class="text-xs text-slate-500 line-clamp-2 mb-4">
                            {{ $product->description }}
                        </p>

                        <div class="mt-auto pt-3 border-t border-slate-100 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-extrabold text-slate-900">₱{{ number_format((float) $product->price, 2) }}</span>
                                <div class="flex items-center gap-2 text-xs font-bold">
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('products.show', $product) }}"
                                   class="h-9 inline-flex items-center justify-center rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                    Details
                                </a>
                                <form method="POST" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <button type="submit" @disabled($product->stock <= 0)
                                            class="w-full h-9 rounded-xl text-xs font-bold transition {{ $product->stock > 0 ? 'bg-slate-900 hover:bg-indigo-600 text-white' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}">
                                        {{ $product->stock > 0 ? '+ Cart' : 'Sold Out' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
            <h2 class="text-lg font-bold text-slate-900">No products found</h2>
            <p class="text-sm text-slate-500 mt-1 mb-5">Try another search term or upload a new tech product.</p>
            <div class="flex justify-center gap-3">
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Clear Filters</a>
                <a href="{{ route('products.create') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-bold">+ Upload Product</a>
            </div>
        </div>
    @endif
@endsection
