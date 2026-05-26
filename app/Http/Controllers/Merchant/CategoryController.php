<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menuItems')->orderBy('name', 'asc')->get();
        return view('merchant.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('merchant.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ]);

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('merchant.categories.index')->with('success', 'Stall culinary category created successfully!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('merchant.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        $category->slug = Str::slug($request->name);
        $category->save();

        return redirect()->route('merchant.categories.index')->with('success', 'Stall culinary category updated successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->menuItems()->count() > 0) {
            return redirect()->route('merchant.categories.index')->with('error', 'Cannot delete this category. It contains published dishes.');
        }

        $category->delete();
        return redirect()->route('merchant.categories.index')->with('success', 'Stall culinary category deleted successfully!');
    }
}
