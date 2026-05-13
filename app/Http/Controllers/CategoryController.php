<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. List all categories
    public function index()
{
    // withCount('products') automatically calculates how many products are in each category
    $categories = Category::withCount('products')->get();
    return view('categories.index', compact('categories'));
}

    // 2. Show the form to create a new category
    public function create()
    {
        return view('categories.create');
    }

    // 3. Save a new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($validated);
        return redirect()->route('categories.index')->with('success', 'Category added successfully!');
    }

    // 4. Show the form to edit
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // 5. Update the category
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($validated);
        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    // 6. Delete a category
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }
}