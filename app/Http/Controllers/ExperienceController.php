<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    public function index()
    {
        return view('experiences.index', [
            'experiences' => Experience::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create()
    {
        return view('experiences.create');
    }

    public function store(Request $request)
    {
        Experience::create($this->validated($request));
        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience)
    {
        return view('experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $experience->update($this->validated($request));
        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Pengalaman berhasil dihapus.');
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
