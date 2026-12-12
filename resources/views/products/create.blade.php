@extends('layouts.app')

@section('title', 'Upload New Product — VoltGrid')

@section('content')
    <div class="max-w-3xl mx-auto mt-3">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <a href="{{ route('products.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">&larr; Back to Storefront</a>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Upload New Product</h1>
                <p class="text-sm text-slate-500">Add a real gadget with its product photo directly into the VoltGrid database.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                <p class="font-bold mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Product Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           placeholder="e.g., Apple iPhone 16 Pro Max 256GB"
                           class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Category *</label>
                    <select id="category_id" name="category_id" required
                            class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm bg-white focus:border-indigo-500 outline-none">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Price (₱) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price') }}" required
                               placeholder="49990.00"
                               class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:border-indigo-500 outline-none">
                    </div>
                    <div>
                        <label for="stock" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Stock *</label>
                        <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', 10) }}" required
                               placeholder="15"
                               class="w-full h-11 px-3.5 rounded-xl border border-slate-300 text-sm focus:border-indigo-500 outline-none">
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Product Description *</label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="Enter key specs, features, and warranty details..."
                              class="w-full p-3.5 rounded-xl border border-slate-300 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Product Image (JPG, PNG, WEBP — max 4MB) *</label>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" required
                           onchange="previewSelectedImage(event)"
                           class="w-full p-2.5 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-indigo-600">
                    <div id="previewBox" class="hidden mt-3 p-3 rounded-xl border border-slate-200 bg-slate-50 flex items-center gap-4">
                        <img id="previewImg" src="" alt="Preview" class="w-20 h-20 object-contain rounded-lg bg-white border p-1">
                        <span class="text-xs text-slate-600 font-medium">Selected image preview ready for upload</span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition">
                    + Upload Product
                </button>
            </div>
        </form>
    </div>

    <script>
        function previewSelectedImage(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('previewBox').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection
