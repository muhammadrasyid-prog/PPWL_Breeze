@extends('layouts.app')

@section('title', 'Home | Portfolio')

@section('content')
	<section class="mx-auto grid max-w-6xl gap-10 px-6 py-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:px-8">
		<div>
			<p class="mb-4 text-sm font-semibold uppercase tracking-[0.18em] text-blue-700">Software Engineering Student</p>
			<h1 class="max-w-3xl text-5xl font-bold tracking-tight text-slate-950 sm:text-6xl">Muhammad Rasyid</h1>
			<p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">Saya merancang dan membangun website yang cepat, jelas, dan menyenangkan digunakan.</p>
			<a href="{{ route('projects.public.index') }}" class="mt-8 inline-block rounded-md bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">Lihat project</a>
		</div>
		<div class="w-full max-w-sm md:ml-auto">
			<img src="https://i.pinimg.com/474x/7d/1f/33/7d1f33bf35afa23b1f34ab002e3474cd.jpg"
				alt="foto profil"
				class="aspect-[3/4] w-full rounded-lg border border-slate-200 object-cover"
				loading="eager">
		</div>
	</section>

	<section class="mx-auto max-w-6xl px-6 py-10 lg:px-8">
		<div class="flex items-end justify-between gap-4">
			<div>
				<p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Pilihan</p>
				<h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Project Unggulan</h2>
			</div>
			<a href="{{ route('projects.public.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">Semua project</a>
		</div>
		<div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
			@forelse ($featured as $project)
				<a href="{{ route('projects.public.show', $project->slug) }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
					<p class="text-sm font-medium text-blue-700">{{ $project->category?->name ?? 'Project' }}</p>
					<h3 class="mt-2 text-lg font-semibold text-slate-950">{{ $project->title }}</h3>
					<p class="mt-2 text-sm leading-6 text-slate-600">{{ $project->short_description ?: $project->description }}</p>
				</a>
			@empty
				<p class="text-sm text-slate-600">Belum ada project unggulan.</p>
			@endforelse
		</div>
	</section>

	<section class="mx-auto max-w-6xl px-6 py-10 lg:px-8">
		<p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Keahlian</p>
		<h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Skills</h2>
		<div class="mt-6 flex flex-wrap gap-3">
			@forelse ($skills as $skill)
				<span class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700">
					{{ $skill->name }}@if ($skill->level) <span class="text-slate-500">· {{ $skill->level }}</span>@endif
				</span>
			@empty
				<p class="text-sm text-slate-600">Belum ada skill yang ditambahkan.</p>
			@endforelse
		</div>
	</section>
@endsection