@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-md border border-gray-200">
    <h2 class="text-xl font-bold mb-6 text-gray-800">Create New Category</h2>
    
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
            <input type="text" name="name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200 @error('name') border-red-500 @enderror" placeholder="e.g. Electronics" value="{{ old('name') }}">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200" placeholder="Optional details...">{{ old('description') }}</textarea>
        </div>

        <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('categories.index') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium">Cancel</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200 shadow-sm">
                Save Category
            </button>
        </div>
    </form>
</div>
@endsection