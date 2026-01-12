<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function getAllCategories($limit = 10)
    {
        return Category::withCount('products')->latest()->paginate($limit);
    }

    public function createCategory(array $data)
    {
        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data)
    {
        $category->update($data);
        return $category;
    }

    public function deleteCategory(Category $category)
    {
        return $category->delete();
    }
    public function getCategoryDetails(Category $category)
    {
        return $category->load('products');
    }
}