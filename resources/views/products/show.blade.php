@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">

 <div class="flex justify-between items-center mb-6">
         <h1 class="text-2xl font-bold text-gray-800">Product Details</h1>
        <div class="space-x-2">
            <a href="{{ route('products.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg transition duration-200">
                Back to List
            </a>
            <a href="{{ route('products.edit', $product->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                Edit Product
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-8 border-b border-gray-100">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Product Name</h3>
                    <p class="text-lg text-gray-900 font-medium">{{ $product->name }}</p>
                </div>
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Category</h3>
                    <div class="flex flex-wrap gap-2 mb-6">
                        @foreach($product->categories as $category)
                            <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full border border-indigo-100">
                                {{ $category->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Price</h3>
                    <p class="text-lg text-gray-900 font-medium">{{ $product->price }}</p>
                </div>
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Available Stock</h3>
                    <p class="text-lg text-gray-900 font-medium">{{ $product->stock }}</p>
                </div>
                <div class="md:col-span-2">
                    <h3 class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>
            </div>
        </div>
        
        
    </div>
</div>
@endsection