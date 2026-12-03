@extends('products.layout')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Products List</h1>
        <a href="{{ route('products.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
            + Add Product
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        @forelse ($products as $product)
            <div class="flex items-center justify-between p-4 border-b border-slate-100 last:border-none">
                <div>
                    <h2 class="font-semibold text-lg">{{ $product->name }}</h2>
                    <p class="text-sm text-slate-600">₹{{ $product->price }}</p>
                    @if ($product->description)
                        <p class="text-sm text-slate-500 mt-1">{{ $product->description }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('products.edit', $product) }}"
                        class="px-3 py-1.5 text-sm bg-amber-100 text-amber-800 rounded-md hover:bg-amber-200">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                        onsubmit="return confirm('Delete karna hai?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-3 py-1.5 text-sm bg-red-100 text-red-700 rounded-md hover:bg-red-200 cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-6 text-center text-slate-500">Abhi koi product nahi hai. "+ Add Product" par click karo!</p>
        @endforelse
    </div>
@endsection