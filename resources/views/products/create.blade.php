@extends('products.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Add New Product</h1>

    <form action="{{ route('products.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Product Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2">
            @error('price') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 cursor-pointer">
                Save Product
            </button>
            <a href="{{ route('products.index') }}" class="px-5 py-2 rounded-lg text-sm border border-slate-300">
                Cancel
            </a>
        </div>
    </form>
@endsection