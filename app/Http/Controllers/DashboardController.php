<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalProjects' => Project::count(),
            'publishedProjects' => Project::where('status', 'published')->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            'totalMessages' => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),
            'topSkills' => Skill::withCount('projects')
                ->orderByDesc('projects_count')
                ->orderByRaw(
                    "CASE level WHEN 'Advanced' THEN 1 WHEN 'Intermediate' THEN 2 ELSE 3 END"
                )
                ->orderBy('name')
                ->take(5)
                ->get(),
            'categoriesWithProjects' => Category::withCount('projects')
                ->orderByDesc('projects_count')
                ->get(),
            'latestProjects' => Project::with('category')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
