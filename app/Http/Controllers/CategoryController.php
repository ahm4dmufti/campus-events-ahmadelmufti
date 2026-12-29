<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * List all categories with their number of events.
     */
    public function index()
    {
        $categories = Category::withCount('events')->orderBy('name')->get();

        return view('categories.index', ['categories' => $categories]);
    }

    /**
     * Show the empty form for a new category.
     */
    public function create()
    {
        return view('categories.create', ['category' => new Category]);
    }

    /**
     * Save a new category.
     */
    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('categories.index')->with('success', 'Category added.');
    }

    /**
     * Show the rename form.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', ['category' => $category]);
    }

    /**
     * Save the new name.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    /**
     * Delete a category, but only if it has no events.
     */
    public function destroy(Category $category)
    {
        if ($category->events()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'This category has events, so it cannot be deleted.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
