<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'This operation is not allowed for non-admin users.');

        return view('categories.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'This operation is not allowed for non-admin users.');

        $validated = $request->validate([
            'category' => 'required|string|max:100|unique:categories,category',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'This operation is not allowed for non-admin users.');

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'This operation is not allowed for non-admin users.');

        $validated = $request->validate([
            'category' => 'required|string|max:100|unique:categories,category,' . $category->id,
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'This operation is not allowed for non-admin users.');

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}