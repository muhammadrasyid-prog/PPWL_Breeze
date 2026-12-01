<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
{
    public function index()
    {
        return view('educations.index', [
            'educations' => Education::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return view('educations.create');
    }

    public function store(Request $request)
    {
        Education::create($this->validated($request));
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    public function edit(Education $education)
    {
        return view('educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $education->update($this->validated($request));
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')->with('success', 'Pendidikan berhasil diperbarui.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        Cache::forget('portfolio.educations');

        return back()->with('success', 'Pendidikan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'period' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ]);
    }
}
