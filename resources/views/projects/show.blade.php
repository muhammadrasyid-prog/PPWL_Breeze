@extends('post.layouts.app')

@section('title', $project->title . ' | Portfolio')

@section('content')
	<section class="mx-auto max-w-5xl px-6 py-16 lg:px-8">
		@if (session('success'))
			<div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
				{{ session('success') }}
			</div>
		@endif

		<a href="{{ route('post.projects.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
			<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
				<path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
			</svg>
			Kembali ke semua proyek
		</a>

		@if ($project->thumbnail || $project->image)
			@php
				$projectImage = $project->thumbnail ?: $project->image;
			@endphp
			<div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
				<img src="{{ str_starts_with($projectImage, 'http') ? $projectImage : asset('storage/' . $projectImage) }}"
					alt="{{ $project->title }}" class="aspect-[16/7] w-full object-cover">
			</div>
		@endif

		<div class="mt-8 grid grid-cols-1 gap-10 lg:grid-cols-3">

			<div class="lg:col-span-2">
				<h1 class="text-3xl font-bold tracking-tight text-slate-950">{{ $project->title }}</h1>
				<p class="mt-4 leading-7 text-slate-600">{{ $project->description }}</p>
			</div>

			<aside class="space-y-6 rounded-xl border border-slate-200 bg-slate-50 p-6 lg:col-span-1">
				@if ($project->tech_stack)
					<div>
						<h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tech Stack</h3>
						<div class="mt-2 flex flex-wrap gap-2">
							@foreach (explode(',', $project->tech_stack) as $tech)
								<span class="rounded-full bg-white px-3 py-1 text-xs font-medium text-slate-700 border border-slate-200">{{ trim($tech) }}</span>
							@endforeach
						</div>
					</div>
				@endif
				@if ($project->technologies->isNotEmpty())
					<div>
						<h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Technologies</h3>
						<div class="mt-2 flex flex-wrap gap-2">
							@foreach ($project->technologies as $technology)
								<span class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700">{{ $technology->name }}</span>
							@endforeach
						</div>
					</div>
				@endif
				@if ($project->skills->isNotEmpty())
					<div>
						<h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Skills</h3>
						<div class="mt-2 flex flex-wrap gap-2">
							@foreach ($project->skills as $skill)
								<span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">{{ $skill->name }}</span>
							@endforeach
						</div>
					</div>
				@endif

				<div>
					<h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ditambahkan</h3>
					<p class="mt-2 text-sm text-slate-700">{{ $project->created_at->translatedFormat('d F Y') }}</p>
				</div>

				@if ($project->project_url)
					<a href="{{ $project->project_url }}" target="_blank" rel="noopener"
					   class="flex w-full items-center justify-center rounded-md bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
						Lihat Project
					</a>
				@endif
			</aside>

		</div>

		<section class="mt-12 border-t border-slate-200 pt-8">
			<div class="flex items-center justify-between">
				<h2 class="text-xl font-bold text-slate-950">Gallery Project</h2>
				<span class="text-sm text-slate-500">{{ $project->images->count() }} gambar</span>
			</div>

			<form action="{{ route('post.projects.gallery.store', $project) }}" method="POST"
				enctype="multipart/form-data" class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-5">
				@csrf
				<label for="images" class="block text-sm font-medium text-slate-700">
					Tambah gambar (maksimal {{ max(0, 10 - $project->images->count()) }} slot tersisa, total maksimal 10)
				</label>
				<input type="file" name="images[]" id="images" accept="image/*" multiple required
					class="mt-2 block w-full rounded-md border border-slate-300 bg-white p-2 text-sm">
				@error('images')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
				@error('images.*')
					<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
				@enderror
				<button type="submit" class="mt-4 rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
					Upload Gallery
				</button>
			</form>

			@if ($project->images->isNotEmpty())
				<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
					@foreach ($project->images as $image)
						<div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
							<img src="{{ asset('storage/' . $image->image) }}"
								alt="{{ $image->caption ?: $project->title }}"
								class="aspect-video w-full object-cover">
							<form action="{{ route('post.projects.gallery.update', [$project, $image]) }}" method="POST"
								class="space-y-2 p-3">
								@csrf
								@method('PUT')
								<label for="caption-{{ $image->id }}" class="block text-xs font-medium text-slate-600">
									Caption
								</label>
								<input type="text" name="caption" id="caption-{{ $image->id }}"
									value="{{ old('caption', $image->caption) }}" maxlength="255"
									class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
								@error('caption')
									<p class="text-xs text-red-600">{{ $message }}</p>
								@enderror
								<button type="submit"
									class="w-full rounded-md bg-blue-700 px-3 py-2 text-sm font-medium text-white hover:bg-blue-800">
									Simpan caption
								</button>
							</form>
							<form action="{{ route('post.projects.gallery.destroy', [$project, $image]) }}" method="POST"
								class="border-t border-slate-100 p-3" onsubmit="return confirm('Hapus gambar gallery ini?');">
								@csrf
								@method('DELETE')
								<button type="submit"
									class="w-full rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
									Hapus gambar
								</button>
							</form>
						</div>
					@endforeach
				</div>
			@endif
		</section>
	</section>
@endsection