<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    public function index()
    {
        return view('technologies.index', ['technologies' => Technology::withCount('projects')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('technologies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:technologies,name']);
        Technology::create($validated);
        return redirect()->route('post.technologies.index')->with('success', 'Teknologi berhasil ditambahkan.');
    }

    public function edit(Technology $technology)
    {
        return view('technologies.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology)
    {
        $validated = $request->validate(['name' => 'required|string|max:255|unique:technologies,name,' . $technology->id]);
        $technology->update($validated);
        return redirect()->route('post.technologies.index')->with('success', 'Teknologi berhasil diperbarui.');
    }

    public function destroy(Technology $technology)
    {
        $technology->delete();
        return back()->with('success', 'Teknologi berhasil dihapus.');
    }
}
