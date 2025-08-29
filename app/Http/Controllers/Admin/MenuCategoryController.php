<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenuCategoryController extends Controller
{
    public function index()
    {
        $menuCategories = MenuCategory::select('id', 'category_name', 'description', 'display_order', 'is_active')->orderBy('display_order', 'ASC')->get();

        return Inertia::render('Category/Index', [
            'menuCategories' => $menuCategories
        ]);
    }

    public function create()
    {
        $menuCategoriesCount = MenuCategory::count();

        return Inertia::render('Category/Create', [
            'menuCategoriesCount' => $menuCategoriesCount
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:100',
            'description' => '',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        MenuCategory::create($validated);

        return redirect()->route('menuCategories.index')->with('success', 'Category added successfully');
    }

    public function edit(Int $id)
    {
        $menuCategory = MenuCategory::findOrFail($id);
        $menuCategoriesCount = MenuCategory::count();

        return Inertia::render('Category/Edit', [
            'menuCategory' => $menuCategory,
            'menuCategoriesCount' => $menuCategoriesCount
        ]);
    }

    public function update(Request $request, Int $id)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:100',
            'description' => '',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ]);

        $menuCategory = MenuCategory::findOrFail($id);

        $menuCategory->update($validated);

        return redirect()->route('menuCategories.index')->with('success', 'Category updated successfully');
    }

    public function destroy(Int $id)
    {
        $menuCategory = MenuCategory::findOrFail($id);
        $menuCategory->delete();

        return redirect()->route('menuCategories.index')->with('success', 'Category added successfully');
    }
}
