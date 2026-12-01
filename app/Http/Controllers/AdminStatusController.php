<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminStatusController extends Controller
{
    private const PORTFOLIO_CACHE_KEYS = [
        'portfolio.featured',
        'portfolio.skills',
        'portfolio.categories',
        'portfolio.experiences',
        'portfolio.educations',
    ];

    public function index()
    {
        $cacheStatuses = collect(self::PORTFOLIO_CACHE_KEYS)
            ->mapWithKeys(fn (string $key) => [$key => Cache::has($key)]);

        return view('admin.status', [
            'cacheStatuses' => $cacheStatuses,
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache()
    {
        foreach (self::PORTFOLIO_CACHE_KEYS as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Cache portfolio berhasil dibersihkan.');
    }
}
