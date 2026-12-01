<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SkillController extends Controller
{
    public function index()
    {
        return view('skills.index', ['skills' => Skill::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills,name',
            'level' => 'nullable|string|max:50',
        ]);
        Skill::create($validated);
        Cache::forget('portfolio.skills');
        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill)
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:skills,name,' . $skill->id,
            'level' => 'nullable|string|max:50',
        ]);
        $skill->update($validated);
        Cache::forget('portfolio.skills');
        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        Cache::forget('portfolio.skills');
        return back()->with('success', 'Skill berhasil dihapus.');
    }
}
