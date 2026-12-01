@extends('layouts.app')

@section('title', 'Projects | Portfolio')

@section('content')
    <section class="mx-auto max-w-6xl px-6 py-12 lg:px-8">
        <!-- Header -->
        <div class="border-l-2 border-blue-600 pl-6">
            <p class="text-sm font-medium uppercase tracking-wide text-blue-700">Portfolio</p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-950">Projects</h1>
            <p class="mt-3 text-lg text-slate-600">Kumpulan project yang sudah dipublikasikan.</p>
        </div>

       {{-- FORM SEARCH, FILTER CATEGORY, FILTER TECHNOLOGY & SORTING --}}
<form method="GET" action="{{ route('projects.public.index') }}"
    class="mt-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">

    {{-- BARIS 1 --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

        {{-- Search --}}
        <div>
            <label for="search" class="block text-sm font-medium text-slate-800">
                Cari Project
            </label>

            <input
                type="text"
                name="search"
                id="search"
                value="{{ request('search') }}"
                placeholder="Judul / deskripsi..."
                class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
        </div>

        {{-- Kategori --}}
        <div>
            <label for="category" class="block text-sm font-medium text-slate-800">
                Kategori
            </label>

            <select
                name="category"
                id="category"
                class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
                <option value="">Semua Kategori</option>

                @foreach ($categories as $c)
                    <option
                        value="{{ $c->slug }}"
                        {{ request('category') == $c->slug ? 'selected' : '' }}
                    >
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Teknologi --}}
        <div>
            <label for="technology" class="block text-sm font-medium text-slate-800">
                Teknologi
            </label>

            <select
                name="technology"
                id="technology"
                class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
                <option value="">Semua Teknologi</option>

                @foreach ($technologies as $t)
                    <option
                        value="{{ $t->slug }}"
                        {{ request('technology') == $t->slug ? 'selected' : '' }}
                    >
                        {{ $t->name }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>


    {{-- BARIS 2 --}}
    <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

        {{-- Dari Tanggal --}}
        <div>
            <label for="date_from" class="block text-sm font-medium text-slate-800">
                Dari Tanggal
            </label>

            <input
                type="date"
                name="date_from"
                id="date_from"
                value="{{ request('date_from') }}"
                class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
        </div>

        {{-- Sampai Tanggal --}}
        <div>
            <label for="date_to" class="block text-sm font-medium text-slate-800">
                Sampai Tanggal
            </label>

            <input
                type="date"
                name="date_to"
                id="date_to"
                value="{{ request('date_to') }}"
                class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
        </div>

        {{-- URUTKAN --}}
        <div>
            <label for="sort" class="block text-sm font-medium text-slate-800">
                Urutkan
            </label>

            <select
                name="sort"
                id="sort"
                class="mt-2 block w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            >
                {{-- DEFAULT --}}
                <option value="" {{ !request('sort') ? 'selected' : '' }}>
                    Urutkan: Terbaru
                </option>

                <option
                    value="terlama"
                    {{ request('sort') === 'terlama' ? 'selected' : '' }}
                >
                    Urutkan: Terlama
                </option>

                <option
                    value="az"
                    {{ request('sort') === 'az' ? 'selected' : '' }}
                >
                    Judul A-Z
                </option>
            </select>
        </div>

    </div>


    {{-- GARIS PEMBATAS --}}
    <div class="my-5 border-t border-slate-100"></div>


    {{-- BARIS 3: BUTTON --}}
    <div class="flex flex-col gap-3 mt-6 sm:flex-row sm:items-center sm:justify-between">

        {{-- Tombol --}}
        <div class="flex flex-wrap gap-3">

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                Terapkan Filter
            </button>

            @if(request()->hasAny([
                'search',
                'category',
                'technology',
                'date_from',
                'date_to',
                'sort'
            ]))
                <a
                    href="{{ route('projects.public.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    Reset
                </a>
            @endif

        </div>


        {{-- Jumlah hasil --}}
        <p class="text-sm font-medium text-slate-600">
            <span class="font-semibold text-blue-600">
                {{ $projects->total() }}
            </span>
            hasil ditemukan
        </p>

    </div>

</form>

        <!-- TAMPILAN PESAN KOSONG JIKA TIDAK ADA DATA -->
        <div class="mt-6">
            @if ($projects->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-12 text-center">
                    <svg style="width: 48px; height: 48px;" class="mx-auto text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-slate-900">Project tidak ditemukan</h3>
                    <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci pencarian atau bersihkan filter Anda.</p>
                    <div class="mt-6">
                        <a href="{{ route('projects.public.index') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            Bersihkan Filter
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Informasi Jumlah Hasil -->
        @if ($projects->total() > 0)
            <p class="mt-6 text-sm text-slate-600">
                Menampilkan <span class="font-semibold text-slate-900">{{ $projects->firstItem() }}</span> -
                <span class="font-semibold text-slate-900">{{ $projects->lastItem() }}</span> dari
                <span class="font-semibold text-slate-900">{{ $projects->total() }}</span> project
            </p>
        @endif

        <!-- GRID CARDS PROJECT -->
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($projects as $project)
                <a href="{{ route('projects.public.show', $project->slug) }}"
                   class="group flex flex-col justify-between overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div>
                        @if ($project->thumbnail || $project->image)
                            @php
                                $projectImage = $project->thumbnail ?: $project->image;
                            @endphp
                            <img src="{{ str_starts_with($projectImage, 'http') ? $projectImage : asset('storage/' . $projectImage) }}"
                                 alt="{{ $project->title }}"
                                 class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-105"
                                 loading="lazy">
                        @endif
                        <div class="p-5">
                            <p class="text-sm font-medium text-blue-700">{{ $project->category?->name ?? 'Project' }}</p>
                            <h2 class="mt-2 text-xl font-semibold text-slate-950">{{ $project->title }}</h2>
                            <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">
                                {{ $project->short_description ?: $project->description }}
                            </p>
                            <!-- Badges Technologies (Modul 11) -->
                            @if($project->technologies->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach($project->technologies as $tech)
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">
                                            {{ $tech->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="px-5 pb-5 pt-0">
                        <span class="mt-2 inline-flex text-sm font-medium text-blue-600">Lihat detail &rarr;</span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center">
                    <p class="text-lg font-medium text-slate-600">Tidak ada project yang cocok dengan pencarian Anda.</p>
                </div>
            @endforelse
        </div>

        <!-- LINK PAGINATION (MODUL 11 SLIDE 21) -->
        <div class="mt-10">
            {{ $projects->links() }}
        </div>
    </section>
@endsection