@extends('post.layouts.app')
@section('title', 'Experiences | Admin')
@section('content')
<section class="mx-auto max-w-5xl">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold">Experiences</h1>
        <a href="{{ route('post.experiences.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah</a>
    </div>
    @if (session('success'))<p class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('success') }}</p>@endif
    <div class="mt-6 space-y-4">
        @forelse ($experiences as $experience)
            <article class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">{{ $experience->period }} · Urutan {{ $experience->sort_order }}</p>
                <h2 class="mt-1 font-semibold">{{ $experience->title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $experience->description }}</p>
                <div class="mt-4 flex gap-4 text-sm">
                    <a href="{{ route('post.experiences.edit', $experience) }}" class="text-blue-700">Edit</a>
                    <form method="POST" action="{{ route('post.experiences.destroy', $experience) }}" onsubmit="return confirm('Hapus pengalaman ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-slate-200 bg-white p-6 text-slate-600">Belum ada pengalaman.</p>
        @endforelse
    </div>
</section>
@endsection
