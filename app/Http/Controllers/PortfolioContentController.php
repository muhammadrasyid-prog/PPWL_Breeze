<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PortfolioContentController extends Controller
{
    public function experiences(): View
    {
        $experiences = Cache::remember('portfolio.experiences', 3600, fn () =>
            Experience::orderBy('sort_order')->orderBy('id')->get());

        return view('experience', compact('experiences'));
    }

    public function educations(): View
    {
        $educations = Cache::remember('portfolio.educations', 3600, fn () =>
            Education::orderBy('sort_order')->orderBy('id')->get());

        return view('education', compact('educations'));
    }
}
