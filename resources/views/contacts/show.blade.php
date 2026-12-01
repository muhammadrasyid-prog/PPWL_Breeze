@extends('layouts.app')

@section('title', 'Detail Pesan | Portfolio')

@section('content')
	<main class="mx-auto max-w-3xl px-6 py-10 lg:px-8">
		<header class="mb-8 border-b border-slate-200 pb-6">
			<a href="{{ route('post.contacts.index') }}" class="text-sm font-medium text-blue-700 transition hover:text-blue-900 focus:outline-none focus:underline">
				&larr; Kembali ke pesan masuk
			</a>
			<p class="mb-2 mt-6 text-sm font-semibold uppercase tracking-[0.18em] text-blue-700">Detail pesan</p>
			<h1 class="text-3xl font-bold tracking-tight text-slate-950">{{ $contact->subject ?? 'Tanpa subjek' }}</h1>
		</header>

		<article class="overflow-hidden rounded-lg border border-slate-200 bg-white">
			<div class="border-b border-slate-200 bg-slate-50/60 px-5 py-5 sm:px-7">
				<p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Dikirim oleh</p>
				<p class="mt-2 font-semibold text-slate-900">{{ $contact->name }}</p>
				<a href="mailto:{{ $contact->email }}" class="mt-1 inline-block text-sm text-blue-700 transition hover:text-blue-900 focus:outline-none focus:underline">
					{{ $contact->email }}
				</a>
				<p class="mt-3 text-sm text-slate-500">{{ $contact->created_at->format('d M Y, H:i') }}</p>
			</div>

			<div class="px-5 py-6 sm:px-7 sm:py-8">
				<p class="whitespace-pre-line leading-7 text-slate-700">{{ $contact->message }}</p>
			</div>
		</article>
	</main>
@endsection
