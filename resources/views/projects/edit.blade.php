@extends('post.layouts.app')

@section('title', 'Edit Proyek | Portfolio')

@section('content')
    <section class="mx-auto max-w-2xl px-6 py-16 lg:px-8">
        <a href="{{ route('post.projects.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">
            &larr; Kembali ke project
        </a>
        <h1 class="mt-4 text-3xl font-bold text-slate-950">Edit Proyek</h1>

        <form action="{{ route('post.projects.update', $project) }}" method="POST"
            enctype="multipart/form-data" class="mt-8 space-y-5">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700">Judul</label>
                <input type="text" name="title" id="title" value="{{ old('title', $project->title) }}"
                    maxlength="200" required class="mt-1 w-full rounded-md border border-slate-300 p-2">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
                <textarea name="description" id="description" rows="4" required
                    class="mt-1 w-full rounded-md border border-slate-300 p-2">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                <select name="status" id="status" required class="mt-1 w-full rounded-md border border-slate-300 p-2">
                    <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
                </select>
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori</label>
                <select name="category_id" id="category_id" class="mt-1 w-full rounded-md border border-slate-300 p-2">
                    <option value="">Tanpa kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            @if ($project->thumbnail)
                <div>
                    <p class="text-sm font-medium text-slate-700">Thumbnail saat ini</p>
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                        class="mt-2 aspect-video w-full rounded-md object-cover">
                </div>
            @endif

            <div>
                <label for="thumbnail" class="block text-sm font-medium text-slate-700">
                    Ganti thumbnail <span class="font-normal text-slate-500">(opsional)</span>
                </label>
                <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2 text-sm">
                <p class="mt-1 text-xs text-slate-500">Minimal 400×300 piksel.</p>
                @error('thumbnail')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tech_stack" class="block text-sm font-medium text-slate-700">Tech Stack</label>
                <input type="text" name="tech_stack" id="tech_stack"
                    value="{{ old('tech_stack', $project->tech_stack) }}"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2">
            </div>

            <div>
                <label for="technologies" class="block text-sm font-medium text-slate-700">Technologies <span class="font-normal text-slate-500">(opsional, bisa pilih lebih dari satu)</span></label>
                @php
                    $selectedTechnologies = old('technologies', $project->technologies->pluck('id')->all());
                @endphp
                <select name="technologies[]" id="technologies" multiple class="mt-1 min-h-32 w-full rounded-md border border-slate-300 p-2">
                    @foreach ($technologies as $technology)
                        <option value="{{ $technology->id }}" @selected(in_array($technology->id, $selectedTechnologies))>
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

            <div>
                <label for="skills" class="block text-sm font-medium text-slate-700">Skills <span class="font-normal text-slate-500">(opsional, bisa pilih lebih dari satu)</span></label>
                @php
                    $selectedSkills = old('skills', $project->skills->pluck('id')->all());
                @endphp
                <select name="skills[]" id="skills" multiple class="mt-1 min-h-32 w-full rounded-md border border-slate-300 p-2">
                    @foreach ($skills as $skill)
                        <option value="{{ $skill->id }}" @selected(in_array($skill->id, $selectedSkills))>
                            {{ $skill->name }}{{ $skill->level ? ' - ' . $skill->level : '' }}
                        </option>
                    @endforeach
                </select>
                @error('skills')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
                @error('skills.*')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="project_url" class="block text-sm font-medium text-slate-700">URL Project</label>
                <input type="url" name="project_url" id="project_url"
                    value="{{ old('project_url', $project->project_url) }}"
                    class="mt-1 w-full rounded-md border border-slate-300 p-2">
            </div>

            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-white">
                Simpan Perubahan
            </button>
        </form>
    </section>
@endsection
