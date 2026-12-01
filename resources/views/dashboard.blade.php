@extends('post.layouts.app')

@section('title', 'Dashboard Admin | Portfolio')
@section('page-heading', 'Dashboard')

@section('content')
    <section class="mx-auto max-w-7xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-wide text-blue-700">
                    Admin
                </p>
                <h1 class="mt-2 text-3xl font-bold text-slate-950">
                    Dashboard
                </h1>
                <p class="mt-2 text-slate-600">
                    Ringkasan data portfolio kamu.
                </p>
            </div>
            <a href="{{ route('post.status') }}"
                class="inline-flex w-fit items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                Status cache &amp; queue
            </a>
        </div>

        <h2 class="mt-8 text-lg font-bold text-slate-950">Ringkasan Portfolio</h2>
        <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Total Project" :value="$totalProjects" />
            <x-stat-card label="Total Category" :value="$totalCategories" />
            <x-stat-card label="Total Technology" :value="$totalTechnologies" />
            <x-stat-card label="Total Skill" :value="$totalSkills" />
            <x-stat-card label="Total Messages" :value="$totalMessages" color="text-emerald-600" />
    <x-stat-card label="Unread Messages" :value="$unreadMessages" color="text-red-600" />
        </div>

        <h2 class="mt-10 text-lg font-bold text-slate-950">Status Project</h2>
        <div class="mt-4 grid gap-6 sm:grid-cols-2">
            <x-stat-card label="Published" :value="$publishedProjects" />
            <x-stat-card label="Draft" :value="$draftProjects" />
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-2">
            <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Project per Kategori</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($categoriesWithProjects as $category)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-700">{{ $category->name }}</span>
                            <span class="rounded-full bg-blue-50 px-2.5 py-1 font-semibold text-blue-700">
                                {{ $category->projects_count }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600">Belum ada kategori.</p>
                    @endforelse
                </div>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Skill Teratas</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($topSkills as $skill)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-700">{{ $skill->name }}</span>
                            <span class="text-slate-500">{{ $skill->level ?: 'Belum diatur' }}</span>
                        </div>
                        <div class="text-xs text-slate-400">{{ $skill->projects_count }} project</div>
                    @empty
                        <p class="text-sm text-slate-600">Belum ada skill.</p>
                    @endforelse
                </div>
            </article>
        </div>

        <div class="mt-10">
            <h2 class="text-xl font-bold text-slate-950">5 Project Terbaru</h2>

            <div class="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($latestProjects as $project)
                    <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-blue-700">
                            {{ $project->category?->name ?? 'Tanpa kategori' }}
                        </p>
                        <h3 class="mt-2 text-lg font-bold text-slate-950">
                            {{ $project->title }}
                        </h3>
                        <p class="mt-2 line-clamp-3 text-sm text-slate-600">
                            {{ $project->description }}
                        </p>
                    </article>
                @empty
                    <p class="text-slate-600">Belum ada project.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
