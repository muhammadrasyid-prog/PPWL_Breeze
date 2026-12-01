@extends('post.layouts.app')
@section('title', 'Educations | Admin')
@section('content')
<section class="mx-auto max-w-5xl">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold">Educations</h1>
        <a href="{{ route('post.educations.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah</a>
    </div>
    @if (session('success'))<p class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('success') }}</p>@endif
    <div class="mt-6 space-y-4">
        @forelse ($educations as $education)
            <article class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">{{ $education->period }} · Urutan {{ $education->sort_order }}</p>
                <h2 class="mt-1 font-semibold">{{ $education->title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $education->description }}</p>
                <div class="mt-4 flex gap-4 text-sm">
                    <a href="{{ route('post.educations.edit', $education) }}" class="text-blue-700">Edit</a>
                    <form method="POST" action="{{ route('post.educations.destroy', $education) }}" onsubmit="return confirm('Hapus pendidikan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada riwayat pendidikan.</p>
        @endforelse
    </div>
</section>
@endsection
