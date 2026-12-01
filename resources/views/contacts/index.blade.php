@extends('layouts.app')

@section('title', 'Pesan Masuk | Portfolio')

@section('content')
	<main class="mx-auto max-w-6xl px-6 py-10 lg:px-8">
		<header class="mb-8 border-b border-slate-200 pb-6">
			<p class="mb-2 text-sm font-semibold uppercase tracking-[0.18em] text-blue-700">Admin</p>
			<h1 class="text-3xl font-bold tracking-tight text-slate-950">Pesan Masuk</h1>
			<p class="mt-2 text-slate-600">Pesan yang dikirim melalui formulir kontak.</p>
		</header>

		<section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
			<div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
				<h2 class="text-sm font-semibold text-slate-900">Semua pesan</h2>
				<span class="text-sm text-slate-500">{{ $contacts->total() }} pesan</span>
			</div>

			@if ($contacts->count())
				<div class="overflow-x-auto">
					<table class="min-w-full divide-y divide-slate-200 text-left text-sm">
						<thead class="bg-slate-50 text-xs uppercase text-slate-500">
							<tr>
								<th scope="col" class="px-5 py-3 font-medium">Pengirim</th>
								<th scope="col" class="px-5 py-3 font-medium">Subjek</th>
								<th scope="col" class="whitespace-nowrap px-5 py-3 font-medium">Waktu</th>
								<th scope="col" class="px-5 py-3 font-medium">Status</th>
								<th scope="col" class="px-5 py-3 text-right font-medium">Aksi</th>
							</tr>
						</thead>
						<tbody class="divide-y divide-slate-100">
							@foreach ($contacts as $contact)
								<tr class="transition hover:bg-slate-50">
									<td class="min-w-52 px-5 py-4">
										<p class="font-medium text-slate-900">{{ $contact->name }}</p>
										<p class="mt-1 text-slate-500">{{ $contact->email }}</p>
									</td>
									<td class="min-w-40 px-5 py-4 font-medium text-slate-700">
										{{ $contact->subject ?? 'Tanpa subjek' }}
									</td>
									<td class="whitespace-nowrap px-5 py-4 text-slate-500">
										{{ $contact->created_at->format('d M Y, H:i') }}
									</td>
									<td class="whitespace-nowrap px-5 py-4">
										@if ($contact->is_read)
											<span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Sudah dibaca</span>
										@else
											<span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">Belum dibaca</span>
										@endif
									</td>
									<td class="whitespace-nowrap px-5 py-4 text-right">
										<a href="{{ route('post.contacts.show', $contact) }}" class="font-semibold text-blue-700 transition hover:text-blue-900 focus:outline-none focus:underline">
											Lihat pesan
										</a>
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			@else
				<div class="px-5 py-16 text-center">
					<h3 class="text-sm font-semibold text-slate-900">Belum ada pesan</h3>
					<p class="mt-1 text-sm text-slate-500">Pesan dari formulir kontak akan muncul di sini.</p>
				</div>
			@endif
		</section>

		@if ($contacts->hasPages())
			<div class="mt-6">
				{{ $contacts->links() }}
			</div>
		@endif
	</main>
@endsection
