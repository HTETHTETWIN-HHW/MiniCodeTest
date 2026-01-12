@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Products</h1>
    <a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition shadow-sm">
        <i class="fa-solid fa-plus mr-1"></i> Add Product
    </a>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden border border-gray-200">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categories</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($products as $product)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                <td class="px-6 py-4">
                    <div class="flex flex-wrap gap-1">
                        @foreach($product->categories as $cat)
                            <span class="inline-block bg-indigo-100 text-indigo-800 text-xs px-2 py-0.5 rounded-full">
                                {{ $cat->name }}
                            </span>
                        @endforeach
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">${{ number_format($product->price, 2) }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $product->stock }}</td>

                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end items-center space-x-3">
                        <a href="{{ route('products.show', $product->id) }}" class="text-blue-500 hover:text-blue-700 transition" title="View Details">
                            <i class="fa-solid fa-eye text-lg"></i>
                        </a>

                        <a href="{{ route('products.edit', $product->id) }}" class="text-indigo-500 hover:text-indigo-700 transition" title="Edit">
                            <i class="fa-solid fa-pen-to-square text-lg"></i>
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Delete" onclick="return confirm('Are you sure?')">
                                <i class="fa-solid fa-trash-can text-lg"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection