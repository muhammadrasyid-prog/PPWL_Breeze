@extends('post.layouts.app')

@section('title', 'Proyek Saya | Portfolio')

@section('content')
    <section class="mx-auto max-w-6xl px-6 py-12 lg:px-8 lg:py-16">

        {{-- Header --}}
        <div class="border-l-2 border-blue-600 pl-6">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-4xl font-bold tracking-tight text-slate-950">
                        Proyek Saya
                    </h1>

                    <p class="mt-3 text-lg text-slate-600">
                        Beberapa proyek yang sedang saya kerjakan.
                    </p>
                </div>

                <a href="{{ route('post.projects.create') }}"
                    class="inline-flex w-fit items-center rounded-md bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                    + Tambah Proyek
                </a>
            </div>
        </div>

        {{-- Filter --}}
        <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-4">
            <form method="GET"
                action="{{ route('post.projects.index') }}"
                class="flex flex-col gap-4 lg:flex-row lg:items-end">

                {{-- Search --}}
                <div class="flex-1">
                    <label for="search" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Cari Project
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari berdasarkan judul atau deskripsi..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- Status --}}
                <div class="w-full lg:w-48">
                    <label for="status" class="mb-1.5 block text-sm font-medium text-slate-700">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="" {{ !request('status') ? 'selected' : '' }}>
                            Semua Status
                        </option>

                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>
                            Published
                        </option>

                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                </div>

                {{-- Button --}}
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Filter
                    </button>

                    @if(request()->filled('search') || request()->filled('status'))
                        <a
                            href="{{ route('post.projects.index') }}"
                            class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        {{-- Result Info --}}
        <div class="mt-8 flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500">
                    Menampilkan
                    <span class="font-semibold text-slate-700">
                        {{ $projects->count() }}
                    </span>
                    dari
                    <span class="font-semibold text-slate-700">
                        {{ $projects->total() }}
                    </span>
                    project
                </p>
            </div>

            @if(request()->filled('search') || request()->filled('status'))
                <p class="text-sm text-slate-500">
                    Filter sedang aktif
                </p>
            @endif
        </div>

        {{-- Project List --}}
        <div class="mt-5 grid grid-cols-1 gap-6 md:grid-cols-2">

            @forelse ($projects as $project)

                <article
                    class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                    {{-- Project Image --}}
                    <a href="{{ route('post.projects.show', $project->id) }}"
                        class="block">

                        @if ($project->thumbnail || $project->image)

                            @php
                                $projectImage = $project->thumbnail ?: $project->image;
                            @endphp

                            <div class="overflow-hidden bg-slate-100">
                                <img
                                    src="{{ str_starts_with($projectImage, 'http') ? $projectImage : asset('storage/' . $projectImage) }}"
                                    alt="{{ $project->title }}"
                                    class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-105"
                                    loading="lazy">
                            </div>

                        @else

                            <div class="flex aspect-[16/10] w-full items-center justify-center bg-slate-100">
                                <span class="text-sm text-slate-400">
                                    Tidak ada gambar
                                </span>
                            </div>

                        @endif

                        {{-- Project Content --}}
                        <div class="p-5">

                            <div class="flex items-start justify-between gap-4">
                                <h2 class="text-lg font-semibold text-slate-950 sm:text-xl">
                                    {{ $project->title }}
                                </h2>

                                {{-- Status --}}
                                <span
                                    class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold
                                    {{ $project->status === 'published'
                                        ? 'bg-emerald-50 text-emerald-700'
                                        : 'bg-amber-50 text-amber-700' }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </div>

                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">
                                {{ $project->description }}
                            </p>

                            {{-- Tech Stack --}}
                            @if ($project->tech_stack)
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach (explode(',', $project->tech_stack) as $tech)
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                            {{ trim($tech) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Technologies --}}
                            @if ($project->technologies->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($project->technologies as $technology)
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                            {{ $technology->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Skills --}}
                            @if ($project->skills->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($project->skills as $skill)
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                                            {{ $skill->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Detail --}}
                            <span class="mt-5 inline-flex items-center gap-1 text-sm font-medium text-blue-600">
                                Lihat detail

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4 transition group-hover:translate-x-1"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>

                        </div>
                    </a>

                    {{-- Action --}}
                    <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-5 py-3">

                        <span class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Aksi Project
                        </span>

                        <a
                            href="{{ route('post.projects.edit', $project) }}"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-semibold text-blue-700 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.862 3.487a2.25 2.25 0 0 1 3.182 3.182L8.25 18.463 3 19.5l1.037-5.25L16.862 3.487Z" />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m15 5 3 3" />
                            </svg>

                            <span>Edit Project</span>
                        </a>

                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                    <p class="text-sm font-medium text-slate-700">
                        Belum ada data project.
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Silakan tambahkan project baru untuk mulai mengisi portfolio.
                    </p>

                    <a
                        href="{{ route('post.projects.create') }}"
                        class="mt-5 inline-flex rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        + Tambah Project
                    </a>
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if ($projects->hasPages())
            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        @endif

    </section>
@endsection