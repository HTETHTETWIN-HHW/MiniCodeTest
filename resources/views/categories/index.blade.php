@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Categories</h1>
    <a href="{{ route('categories.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 shadow-sm">
        + Add Category
    </a>
</div>

<div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
    @forelse($categories as $category)
    <tr>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $category->id }}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $category->name }}</td>
        <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($category->description, 50) }}</td>
        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
            <div class="flex justify-end space-x-4">
                <a href="{{ route('categories.show', $category->id) }}" class="text-blue-500 hover:text-blue-700 transition" title="View">
                    <i class="fa-solid fa-eye text-lg"></i>
                </a>

                <a href="{{ route('categories.edit', $category->id) }}" class="text-indigo-500 hover:text-indigo-700 transition" title="Edit">
                    <i class="fa-solid fa-pen-to-square text-lg"></i>
                </a>

                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Delete" onclick="return confirm('Are you sure?')">
                        <i class="fa-solid fa-trash-can text-lg"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">No categories found.</td>
    </tr>
    @endforelse
</tbody>
    </table>
</div>
<div class="mt-4">
    {{ $categories->links() }}
</div>
@endsection