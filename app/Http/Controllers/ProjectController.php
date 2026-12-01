<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Project::with('category');

        // Filter Search
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;

            $q->where(function ($w) use ($search) {
                $w
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        });

        // Filter Status
        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $projects = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create', [
            'categories' => Category::orderBy('name')->get(),
            'skills' => Skill::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
        // return redirect()->route('projects.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:projects,title',
            'category_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'technologies' => 'nullable|array',
            'technologies.*' => 'integer|exists:technologies,id',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        $technologyIds = $validated['technologies'] ?? [];
        $skillIds = $validated['skills'] ?? [];
        unset($validated['technologies']);
        unset($validated['skills']);

        $project = Project::create($validated);
        $project->technologies()->sync($technologyIds);
        $project->skills()->sync($skillIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = array(
            'id' => 'projects',
            'project' => Project::find($id)
        );
        return view('projects.show')->with($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('projects.edit', [
            'project' => Project::findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
            'skills' => Skill::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('projects', 'title')->ignore($project->id)],
            'category_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'technologies' => 'nullable|array',
            'technologies.*' => 'integer|exists:technologies,id',
            'skills' => 'nullable|array',
            'skills.*' => 'integer|exists:skills,id',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }

            $validated['slug'] = Str::slug($validated['title']);

            $validated['thumbnail'] = $request
                ->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $technologyIds = $validated['technologies'] ?? [];
        $skillIds = $validated['skills'] ?? [];
        unset($validated['technologies']);
        unset($validated['skills']);

        $project->update($validated);
        $project->technologies()->sync($technologyIds);
        $project->skills()->sync($skillIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::with('images')->findOrFail($id);

        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->technologies()->detach();
        $project->skills()->detach();
        $project->delete();

        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')->with('success', 'Project berhasil dihapus.');
    }
}
