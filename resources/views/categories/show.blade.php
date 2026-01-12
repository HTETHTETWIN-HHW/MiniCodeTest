@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Category Details</h1>
        <div class="space-x-2">
            <a href="{{ route('categories.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-lg transition duration-200">
                Back to List
            </a>
            <a href="{{ route('categories.edit', $category->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                Edit Category
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="p-8 border-b border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Category Name</h3>
                    <p class="text-lg text-gray-900 font-medium">{{ $category->name }}</p>
                </div>
                <div class="md:col-span-2">
                    <h3 class="text-xs uppercase tracking-wider text-gray-400 font-semibold mb-1">Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $category->description }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 p-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Products in this Category</h3>
            
            @if(count($category->products) > 0)
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($category->products as $product)
                        <li class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm flex justify-between items-center">
                            <span class="font-medium text-gray-900">{{ $product->name }}</span>
                            <span class="text-sm text-gray-500">${{ $product->price }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center py-6 border-2 border-dashed border-gray-300 rounded-lg">
                    <p class="text-gray-500 italic">No products currently assigned to this category.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection