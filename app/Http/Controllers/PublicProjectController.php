<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PublicProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            // 1. Search Text
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($w) use ($search) {
                    $w
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            // 2. Filter Category
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->whereHas('category', fn($w) => $w->where('slug', $request->category));
            })
            // 3. Filter Technology
            ->when($request->filled('technology'), function ($q) use ($request) {
                $q->whereHas('technologies', fn($w) => $w->where('slug', $request->technology));
            })
            // 4. FILTER DATE RANGE (Fitur Tambahan dari Tanggal sampai Tanggal)
            ->when($request->filled('date_from'), function ($q) use ($request) {
                $q->whereDate('project_date', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($q) use ($request) {
                $q->whereDate('project_date', '<=', $request->date_to);
            });

        // 5. Sorting
        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
                $query->orderBy('title', 'asc');
                break;
            case 'date_asc':
                $query->orderBy('project_date', 'asc');
                break;
            case 'date_desc':
                $query->orderBy('project_date', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $projects = $query->paginate(9)->withQueryString();
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get());
        $technologies = Technology::orderBy('name')->get();

        return view('projects.public-index', compact('projects', 'categories', 'technologies'));
    }

    // Menggunakan Route Model Binding berbasis slug (sesuai Modul 11 Slide 22-23)
    public function show(Project $project): View
    {
        // Jika project masih draft, munculkan 404
        abort_if($project->status !== 'published', 404);

        $project->load(['category', 'technologies', 'skills', 'images']);

        return view('projects.public-show', compact('project'));
    }
}
