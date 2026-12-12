@extends('layouts.app')

@section('title', 'Shopping Cart — VoltGrid')

@section('content')
    <div class="mt-3 max-w-5xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Your Shopping Cart</h1>
                <p class="text-sm text-slate-500">Review your selected gadgets before placing a demo order.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">
                &larr; Continue Shopping
            </a>
        </div>

        @if(count($items) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-8 space-y-3">
                    @foreach($items as $entry)
                        @php $p = $entry['product']; @endphp
                        <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-4">
                            <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}"
                                 class="w-20 h-20 object-contain rounded-xl bg-white border p-1.5 shrink-0">
                            <div class="flex-1 min-w-0">
                                <span class="text-[11px] font-bold uppercase text-indigo-600">{{ $p->category->name }}</span>
                                <a href="{{ route('products.show', $p) }}" class="block font-bold text-slate-900 hover:text-indigo-600 truncate">
                                    {{ $p->name }}
                                </a>
                                <span class="text-sm font-bold text-slate-700">₱{{ number_format((float) $p->price, 2) }} each</span>
                            </div>

                            <form method="POST" action="{{ route('cart.update', $p) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $entry['quantity'] }}" min="1" max="{{ max(1, $p->stock) }}"
                                       class="w-16 h-9 px-2 rounded-lg border border-slate-300 text-center text-sm font-bold">
                                <button type="submit" class="h-9 px-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">
                                    Update
                                </button>
                            </form>

                            <div class="text-right shrink-0">
                                <p class="font-extrabold text-slate-900">₱{{ number_format($entry['line_total'], 2) }}</p>
                                <form method="POST" action="{{ route('cart.remove', $p) }}" class="mt-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Remove</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                    <h2 class="text-lg font-extrabold text-slate-900">Order Summary</h2>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Shipping</span>
                            <span class="font-bold text-emerald-600">FREE</span>
                        </div>
                        <div class="flex justify-between text-base font-extrabold text-slate-900 pt-3 border-t border-slate-100">
                            <span>Total</span>
                            <span>₱{{ number_format($subtotal, 2) }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('cart.checkout') }}">
                        @csrf
                        <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition">
                            Place Demo Order
                        </button>
                    </form>

                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 hover:bg-slate-50">
                            Clear Cart
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                <h2 class="text-lg font-bold text-slate-900">Your cart is empty</h2>
                <p class="text-sm text-slate-500 mt-1 mb-5">Browse our gadgets catalog and add items to your cart.</p>
                <a href="{{ route('products.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold">
                    Browse Storefront
                </a>
            </div>
        @endif
    </div>
@endsection
