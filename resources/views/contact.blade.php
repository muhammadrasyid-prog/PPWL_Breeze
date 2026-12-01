@extends('layouts.app')

@section('title', 'Kontak | Portfolio')

@section('content')
	<section class="mx-auto grid max-w-6xl gap-10 px-6 py-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-start lg:px-8">
		<div class="max-w-xl">
			<p class="mb-4 text-sm font-semibold uppercase tracking-[0.18em] text-blue-700">Mari terhubung</p>
			<h1 class="text-4xl font-bold tracking-tight text-slate-950">Hubungi Saya</h1>
			<p class="mt-5 text-lg leading-8 text-slate-600">
				Punya pertanyaan atau ingin berdiskusi tentang sebuah proyek? Kirim pesan melalui formulir ini.
			</p>
		</div>

		<div class="rounded-lg border border-slate-200 bg-white p-6 sm:p-8">
			@if (session('success'))
				<div role="status" class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
					{{ session('success') }}
				</div>
			@endif

			<form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
				@csrf

				<div>
					<label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Nama</label>
					<input
						type="text"
						name="name"
						id="name"
						value="{{ old('name') }}"
						autocomplete="name"
						@error('name') aria-invalid="true" aria-describedby="name-error" @enderror
						class="block w-full rounded-md border-slate-300 px-4 py-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-700 focus:ring-blue-700">
					@error('name')
						<p id="name-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
					@enderror
				</div>

				<div>
					<label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
					<input
						type="email"
						name="email"
						id="email"
						value="{{ old('email') }}"
						autocomplete="email"
						@error('email') aria-invalid="true" aria-describedby="email-error" @enderror
						class="block w-full rounded-md border-slate-300 px-4 py-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-700 focus:ring-blue-700">
					@error('email')
						<p id="email-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
					@enderror
				</div>

				<div>
					<label for="subject" class="mb-2 block text-sm font-semibold text-slate-700">Subjek</label>
					<input
						type="text"
						name="subject"
						id="subject"
						value="{{ old('subject') }}"
						@error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror
						class="block w-full rounded-md border-slate-300 px-4 py-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-700 focus:ring-blue-700">
					@error('subject')
						<p id="subject-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
					@enderror
				</div>

				<div>
					<label for="message" class="mb-2 block text-sm font-semibold text-slate-700">Pesan</label>
					<textarea
						name="message"
						id="message"
						rows="5"
						@error('message') aria-invalid="true" aria-describedby="message-error" @enderror
						class="block w-full rounded-md border-slate-300 px-4 py-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-blue-700 focus:ring-blue-700">{{ old('message') }}</textarea>
					@error('message')
						<p id="message-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
					@enderror
				</div>

				<button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-700 focus:ring-offset-2">
					Kirim Pesan
				</button>
			</form>
		</div>
	</section>
@endsection
