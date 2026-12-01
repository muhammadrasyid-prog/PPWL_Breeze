@extends('post.layouts.app')

@section('title', 'Tambah Proyek | Portfolio')

@section('content')
    <section class="mx-auto max-w-2xl px-6 py-16 lg:px-8">
        <h1 class="text-3xl font-bold text-slate-950">Tambah Proyek Baru</h1>

        <form action="{{ route('post.projects.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 space-y-5">
            @csrf

            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">
                    Judul
                </label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title') }}"
                    maxlength="200"
                    required
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                >
            </div>

            {{-- Category --}}
            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700">
                    Kategori
                </label>

                <select
                    name="category_id"
                    id="category_id"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                >
                    <option value="">Tanpa kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Short Description --}}
            <div>
                <label for="short_description" class="block text-sm font-medium text-slate-700">
                    Short Description
                </label>

                <input
                    type="text"
                    name="short_description"
                    id="short_description"
                    value="{{ old('short_description') }}"
                    maxlength="500"
                    required
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                    placeholder="Deskripsi singkat mengenai proyek"
                >

                @error('short_description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">
                    Deskripsi
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    required
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                    placeholder="Jelaskan proyek secara lebih lengkap..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                >
                    <option value="draft" @selected(old('status', 'draft') === 'draft')>
                        Draft
                    </option>

                    <option value="published" @selected(old('status') === 'published')>
                        Published
                    </option>
                </select>

                @error('status')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Project Date --}}
            <div>
                <label for="project_date" class="block text-sm font-medium text-slate-700">
                    Project Date
                </label>

                <input
                    type="date"
                    name="project_date"
                    id="project_date"
                    value="{{ old('project_date') }}"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                >

                @error('project_date')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Is Featured --}}
            <div>
                <label class="flex items-center gap-2">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        @checked(old('is_featured'))
                        class="rounded border-slate-300"
                    >

                    <span class="text-sm font-medium text-slate-700">
                        Jadikan proyek unggulan (Featured)
                    </span>
                </label>

                @error('is_featured')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Project URL --}}
            <div>
                <label for="project_url" class="block text-sm font-medium text-slate-700">
                    URL Project
                    <span class="font-normal text-slate-500">(opsional)</span>
                </label>

                <input
                    type="url"
                    name="project_url"
                    id="project_url"
                    value="{{ old('project_url') }}"
                    placeholder="https://example.com/project"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                >

                @error('project_url')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Repository URL --}}
            <div>
                <label for="repository_url" class="block text-sm font-medium text-slate-700">
                    Repository URL
                    <span class="font-normal text-slate-500">(opsional)</span>
                </label>

                <input
                    type="url"
                    name="repository_url"
                    id="repository_url"
                    value="{{ old('repository_url') }}"
                    placeholder="https://github.com/username/repository"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2"
                >

                @error('repository_url')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Thumbnail --}}
            <div>
                <label for="thumbnail" class="block text-sm font-medium text-slate-700">
                    Thumbnail
                </label>

                <input
                    type="file"
                    name="thumbnail"
                    id="thumbnail"
                    accept="image/*"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2 text-sm"
                >

                <p class="mt-1 text-xs text-slate-500">
                    Minimal 400×300 piksel.
                </p>

                @error('thumbnail')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Technologies --}}
            <div>
                <label for="technologies" class="block text-sm font-medium text-slate-700">
                    Technologies
                    <span class="font-normal text-slate-500">
                        (opsional, bisa pilih lebih dari satu)
                    </span>
                </label>

                <select
                    name="technologies[]"
                    id="technologies"
                    multiple
                    class="mt-1 min-h-32 w-full rounded-md border border-slate-300 p-2"
                >
                    @foreach ($technologies as $technology)
                        <option
                            value="{{ $technology->id }}"
                            @selected(in_array($technology->id, old('technologies', [])))
                        >
                            {{ $technology->name }}
                        </option>
                    @endforeach
                </select>

                @error('technologies')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror

                @error('technologies.*')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="pt-2">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                >
                    Simpan
                </button>
            </div>
        </form>
    </section>
@endsection