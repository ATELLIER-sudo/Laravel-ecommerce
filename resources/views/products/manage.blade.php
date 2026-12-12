@extends('layouts.app')

@section('title', 'Inventory Manager — VoltGrid')

@section('content')
    <div class="mt-3 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Inventory Manager</h1>
                <p class="text-sm text-slate-500">Manage all uploaded products, images, pricing, and stock levels.</p>
            </div>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow-sm transition">
                + Upload New Product
            </a>
        </div>

        <!-- Dashboard Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <span class="text-xs font-bold uppercase text-slate-500">Total Products</span>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($stats['total_products']) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <span class="text-xs font-bold uppercase text-slate-500">Categories</span>
                <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $stats['total_categories'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <span class="text-xs font-bold uppercase text-slate-500">Total Units in Stock</span>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($stats['total_stock']) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <span class="text-xs font-bold uppercase text-slate-500">Out of Stock</span>
                <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $stats['out_of_stock'] }}</p>
            </div>
        </div>

        <!-- Quick Table Filter -->
        <form method="GET" action="{{ route('products.manage') }}" class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap gap-3">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Filter table by product name..."
                   class="flex-1 min-w-[200px] h-10 px-3.5 rounded-xl border border-slate-300 text-sm outline-none focus:border-indigo-500">
            <select name="category" class="h-10 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                        {{ $category->name }} ({{ $category->products_count }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="h-10 px-4 rounded-xl bg-slate-900 text-white text-sm font-bold">Filter</button>
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('products.manage') }}" class="h-10 px-4 inline-flex items-center rounded-xl border border-slate-300 text-xs font-bold text-slate-600">Reset</a>
            @endif
        </form>

        <!-- Product Management Table -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-xs font-bold uppercase text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="p-3.5">Image</th>
                            <th class="p-3.5">Product Name</th>
                            <th class="p-3.5">Category</th>
                            <th class="p-3.5">Price</th>
                            <th class="p-3.5">Stock</th>
                            <th class="p-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-50/70">
                                <td class="p-3">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                         class="w-12 h-12 object-contain rounded-lg bg-white border border-slate-200 p-1">
                                </td>
                                <td class="p-3 font-bold text-slate-900">
                                    <a href="{{ route('products.show', $product) }}" class="hover:text-indigo-600">{{ $product->name }}</a>
                                </td>
                                <td class="p-3">
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="p-3 font-mono font-bold text-slate-800">₱{{ number_format((float) $product->price, 2) }}</td>
                                <td class="p-3">
                                    @if($product->stock <= 0)
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">Out of Stock</span>
                                    @else
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">{{ $product->stock }}</span>
                                    @endif
                                </td>
                                <td class="p-3 text-right whitespace-nowrap space-x-3 text-xs font-bold">
                                    <a href="{{ route('products.show', $product) }}" class="text-slate-600 hover:underline">View</a>
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline"
                                          onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400">No products uploaded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $products->links() }}
        </div>
    </div>
@endsection
