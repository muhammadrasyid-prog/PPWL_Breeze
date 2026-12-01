@extends('layouts.app')

@section('title', $project->title . ' | Portfolio')

@section('content')
	<section class="mx-auto max-w-6xl px-6 py-12 lg:px-8">
		<a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">
			&larr; Kembali ke beranda
		</a>

		@if ($project->thumbnail || $project->image)
			@php
				$projectImage = $project->thumbnail ?: $project->image;
			@endphp
			<img src="{{ str_starts_with($projectImage, 'http') ? $projectImage : asset('storage/' . $projectImage) }}"
				alt="{{ $project->title }}" class="mt-6 aspect-[16/7] w-full rounded-2xl object-cover">
		@endif

		<div class="mt-8 max-w-3xl">
			<p class="text-sm font-medium text-blue-700">{{ $project->category?->name ?? 'Project' }}</p>
			<h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-950">{{ $project->title }}</h1>
			<p class="mt-5 text-lg leading-8 text-slate-600">{{ $project->description }}</p>
		</div>

		@if ($project->technologies->isNotEmpty() || $project->skills->isNotEmpty())
			<div class="mt-6 flex flex-wrap gap-2">
				@foreach ($project->technologies as $technology)
					<span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">{{ $technology->name }}</span>
				@endforeach
				@foreach ($project->skills as $skill)
					<span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">{{ $skill->name }}</span>
				@endforeach
			</div>
		@endif

		@if ($project->project_url)
			<a href="{{ $project->project_url }}" target="_blank" rel="noopener"
				class="mt-6 inline-flex rounded-md bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
				Lihat Project
			</a>
		@endif

		<section class="mt-12 border-t border-slate-200 pt-8">
			<div class="flex items-center justify-between">
				<h2 class="text-2xl font-bold text-slate-950">Gallery Project</h2>
				<span class="text-sm text-slate-500">{{ $project->images->count() }} gambar</span>
			</div>

			@if ($project->images->isNotEmpty())
				<div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
					@foreach ($project->images as $image)
						<figure class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
							<button type="button"
								class="group block h-32 w-full cursor-zoom-in overflow-hidden text-left sm:h-36 lg:h-40"
								data-gallery-image="{{ asset('storage/' . $image->image) }}"
								data-gallery-caption="{{ $image->caption ?: $project->title }}"
								aria-label="Perbesar {{ $image->caption ?: $project->title }}">
								<img src="{{ asset('storage/' . $image->image) }}"
									alt="{{ $image->caption ?: $project->title }}"
									class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
									loading="lazy">
							</button>
							@if ($image->caption)
								<figcaption class="p-3 text-sm text-slate-600">{{ $image->caption }}</figcaption>
							@endif
						</figure>
					@endforeach
				</div>
			@else
				<p class="mt-5 text-slate-600">Belum ada gambar gallery.</p>
			@endif
		</section>
	</section>

	<div id="gallery-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/90 p-4"
		role="dialog" aria-modal="true" aria-labelledby="gallery-modal-caption">
		<button type="button" id="gallery-modal-backdrop" class="absolute inset-0 cursor-default"
			aria-label="Tutup preview gambar"></button>
		<div class="relative z-10 flex max-h-[92vh] max-w-[95vw] flex-col items-center">
			<button type="button" id="gallery-modal-close"
				class="absolute right-2 top-2 rounded-full bg-slate-950/70 px-3 py-1 text-2xl leading-none text-white hover:bg-slate-950"
				aria-label="Tutup preview gambar">
				&times;
			</button>
			<img id="gallery-modal-image" src="" alt=""
				class="max-h-[85vh] max-w-[95vw] rounded-lg object-contain shadow-2xl">
			<p id="gallery-modal-caption" class="mt-3 max-w-3xl text-center text-sm text-white"></p>
		</div>
	</div>
@endsection

@push('scripts')
	<script>
		const galleryModal = document.getElementById('gallery-modal');
		const galleryModalImage = document.getElementById('gallery-modal-image');
		const galleryModalCaption = document.getElementById('gallery-modal-caption');
		const closeGalleryModal = () => {
			galleryModal.classList.add('hidden');
			galleryModal.classList.remove('flex');
			galleryModalImage.src = '';
		};

		document.querySelectorAll('[data-gallery-image]').forEach((button) => {
			button.addEventListener('click', () => {
				galleryModalImage.src = button.dataset.galleryImage;
				galleryModalImage.alt = button.dataset.galleryCaption;
				galleryModalCaption.textContent = button.dataset.galleryCaption;
				galleryModal.classList.remove('hidden');
				galleryModal.classList.add('flex');
			});
		});

		document.getElementById('gallery-modal-close').addEventListener('click', closeGalleryModal);
		document.getElementById('gallery-modal-backdrop').addEventListener('click', closeGalleryModal);
		document.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && !galleryModal.classList.contains('hidden')) {
				closeGalleryModal();
			}
		});
	</script>
@endpush
