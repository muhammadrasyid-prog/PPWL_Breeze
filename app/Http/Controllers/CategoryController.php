<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Category::withCount('projects')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:categories,name']);
        Category::create($validated);
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');
        return redirect()->route('post.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:categories,name,' . $category->id]);
        $category->update($validated);
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');
        return redirect()->route('post.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
