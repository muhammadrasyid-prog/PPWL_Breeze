<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\PublicProjectController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\AdminStatusController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\PortfolioContentController;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featured = Cache::remember('portfolio.featured', 1800, fn () =>
        Project::with('category')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get());

    $skills = Cache::remember('portfolio.skills', 3600, fn () =>
        Skill::orderBy('name')->get());

    return view('home', compact('featured', 'skills'));
})->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/experience', [PortfolioContentController::class, 'experiences'])->name('experience');
Route::get('/education', [PortfolioContentController::class, 'educations'])->name('education');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
Route::get('/projects', [PublicProjectController::class, 'index'])
    ->name('projects.public.index');
Route::get('/projects/{project:slug}', [PublicProjectController::class, 'show'])
    ->name('projects.public.show');

Route::middleware('auth')->group(function () {
    Route::get('/post/dashboard', [DashboardController::class, 'index'])
        ->middleware('admin')
        ->name('post.dashboard');

    Route::get('/post/profile-saya', function () {
        return view('profile-saya');
    })->name('profile.saya');
});

Route::prefix('post')
    ->name('post.')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/status', [AdminStatusController::class, 'index'])
            ->name('status');
        Route::post('/status/clear-cache', [AdminStatusController::class, 'clearCache'])
            ->name('status.clear-cache');

        Route::resource('projects', ProjectController::class);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('technologies', TechnologyController::class)->except(['show']);
        Route::resource('skills', SkillController::class)->except(['show']);
        Route::resource('experiences', ExperienceController::class)->except(['show']);
        Route::resource('educations', EducationController::class)->except(['show']);
        Route::post('/projects/{project}/gallery', [ProjectGalleryController::class, 'store'])
            ->name('projects.gallery.store');
        Route::put('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'update'])
            ->name('projects.gallery.update');
        Route::delete('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])
            ->name('projects.gallery.destroy');

        Route::get('/contacts', [ContactAdminController::class, 'index'])
            ->name('contacts.index');
        Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
            ->name('contacts.show');

        Route::get('/posts/trash', [PostController::class, 'trash'])
            ->name('posts.trash');
        Route::patch('/posts/{id}/restore', [PostController::class, 'restore'])
            ->name('posts.restore');
        Route::delete('/posts/{id}/force-delete', [PostController::class, 'forceDelete'])
            ->name('posts.forceDelete');
        Route::resource('posts', PostController::class);
    });

require __DIR__ . '/auth.php';
