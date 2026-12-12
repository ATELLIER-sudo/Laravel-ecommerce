@extends('layouts.app')

@section('title', $product->name . ' — VoltGrid')

@section('content')
    <div class="mt-3 space-y-10">
        <!-- Breadcrumb -->
        <nav class="text-xs font-semibold text-slate-500 flex items-center gap-2">
            <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Storefront</a>
            <span>/</span>
            <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-slate-800">{{ $product->name }}</span>
        </nav>

        <!-- Product Detail Split Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 shadow-xs">
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-100 p-6 flex items-center justify-center min-h-[340px]">
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="max-h-[380px] max-w-full object-contain"
                >
            </div>

            <div class="lg:col-span-7 flex flex-col">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-indigo-50 text-indigo-700">
                        {{ $product->category->name }}
                    </span>
                    @if($product->stock > 0)
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                            In Stock ({{ $product->stock }} available)
                        </span>
                    @else
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-rose-100 text-rose-700">
                            Out of Stock
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $product->name }}</h1>

                <div class="mt-4 pb-4 border-b border-slate-100">
                    <span class="text-3xl font-extrabold text-indigo-600">₱{{ number_format((float) $product->price, 2) }}</span>
                </div>

                <div class="mt-5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Product Details</h2>
                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                </div>

                <!-- Add to Cart Form -->
                <div class="mt-7 pt-5 border-t border-slate-100 flex flex-wrap items-center gap-3">
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="flex items-center gap-3 flex-1 min-w-[240px]">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}"
                               class="w-20 h-11 px-3 rounded-xl border border-slate-300 text-center font-bold text-sm">
                        <button type="submit" @disabled($product->stock <= 0)
                                class="flex-1 h-11 rounded-xl font-bold text-sm transition {{ $product->stock > 0 ? 'bg-slate-900 hover:bg-indigo-600 text-white' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}">
                            {{ $product->stock > 0 ? 'Add to Shopping Cart' : 'Out of Stock' }}
                        </button>
                    </form>
                </div>

                <!-- CRUD Management Controls -->
                <div class="mt-4 flex items-center gap-3">
                    <a href="{{ route('products.edit', $product) }}"
                       class="px-4 py-2 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition">
                        Edit Product
                    </a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                          onsubmit="return confirm('Are you sure you want to permanently delete {{ addslashes($product->name) }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                            Delete Product
                        </button>
                    </form>
                    <span class="ml-auto text-[11px] text-slate-400">
                        Uploaded {{ $product->created_at->format('M d, Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <section>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-extrabold text-slate-900">More in {{ $product->category->name }}</h2>
                    <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="text-xs font-bold text-indigo-600 hover:underline">
                        View All &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($relatedProducts as $item)
                        <a href="{{ route('products.show', $item) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:shadow-md transition flex flex-col">
                            <div class="aspect-[4/3] bg-white flex items-center justify-center p-3 mb-3 border-b border-slate-100">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="max-h-full max-w-full object-contain">
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 line-clamp-1">{{ $item->name }}</h3>
                            <span class="text-sm font-extrabold text-indigo-600 mt-1">₱{{ number_format((float) $item->price, 2) }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
