@extends('layouts.app')

@section('title', 'Riwayat Pendidikan | Portfolio')

@section('content')
	<section class="mx-auto max-w-6xl px-6 py-10 lg:px-8">
		<div class="max-w-2xl border-l-2 border-blue-600 pl-6">
			<h1 class="text-4xl font-bold tracking-tight text-slate-950">Riwayat Pendidikan</h1>
			<ul class="mt-6 space-y-5 text-slate-600">
				@forelse ($educations as $education)
					<li class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
						@if ($education->period)
							<p class="text-sm font-medium text-blue-700">{{ $education->period }}</p>
						@endif
						<h2 class="mt-1 text-xl font-semibold text-slate-950">{{ $education->title }}</h2>
						<p class="mt-1 text-base leading-7">{{ $education->description }}</p>
					</li>
				@empty
					<li>Belum ada riwayat pendidikan yang ditambahkan.</li>
				@endforelse
			</ul>
		</div>
	</section>
@endsection