@extends('layouts.app')

@section('title', 'Pengalaman | Portfolio')

@section('content')
	<section class="mx-auto max-w-6xl px-6 py-10 lg:px-8">
		<div class="max-w-3xl border-l-2 border-blue-600 pl-6">
			<p class="text-sm font-medium uppercase tracking-wide text-blue-700">Perjalanan Karier</p>
			<h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-950">Pengalaman</h1>
			<p class="mt-4 text-lg leading-8 text-slate-600">
				Pengalaman dan kegiatan yang membantu saya mengembangkan kemampuan di bidang teknologi dan pengembangan perangkat lunak.
			</p>
		</div>

		<div class="mt-10 space-y-6">
			@forelse ($experiences as $experience)
				<article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
					@if ($experience->period)
						<p class="text-sm font-medium text-blue-700">{{ $experience->period }}</p>
					@endif
					<h2 class="mt-2 text-xl font-semibold text-slate-950">{{ $experience->title }}</h2>
					<p class="mt-3 leading-7 text-slate-600">{{ $experience->description }}</p>
				</article>
			@empty
				<p class="text-slate-600">Belum ada pengalaman yang ditambahkan.</p>
			@endforelse
		</div>
	</section>
@endsection
