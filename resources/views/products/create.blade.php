@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow border border-gray-200">
    <h2 class="text-xl font-bold mb-6 text-gray-800">Create Product</h2>
    
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Name</label>
                <input type="text" name="name" class="w-full border border-gray-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="Product name">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700">Price</label>
                    <input type="number" step="0.01" name="price" class="w-full border border-gray-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="0.00">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1 text-gray-700">Stock</label>
                    <input type="number" name="stock" class="w-full border border-gray-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="0">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Categories</label>
                <select id="category-select" name="category_ids[]" multiple placeholder="Pick categories..." autocomplete="off" class="block w-full">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1 text-gray-700">Description</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg p-2 outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="Brief description..."></textarea>
            </div>

            <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100">
                <a href="{{ route('products.index') }}" class="px-4 py-2 text-gray-500 hover:text-gray-700 transition font-medium">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold shadow-sm transition">
                    Save Product
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        new TomSelect("#category-select", {
            plugins: ['remove_button'],
            maxItems: 10,
            persist: false,
            create: false,
        });
    });
</script>

<style>
    .ts-control {
        border-radius: 0.5rem !important; 
        padding: 0.5rem !important;
        border-color: #d1d5db !important; 
    }
    .ts-control .item {
        background-color: #e0e7ff !important; 
        color: #4338ca !important; 
        border-radius: 4px !important;
        border: none !important;
        font-weight: 500;
    }
    .ts-dropdown {
        border-radius: 0.5rem !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
    }
</style>
@endsection