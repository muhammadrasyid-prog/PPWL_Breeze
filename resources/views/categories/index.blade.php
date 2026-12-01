@extends('post.layouts.app')
@section('title', 'Categories | Admin')
@section('content')
<section class="mx-auto max-w-4xl">
    <div class="flex items-center justify-between"><h1 class="text-3xl font-bold">Categories</h1><a href="{{ route('post.categories.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white">Tambah</a></div>
    @if (session('success'))<p class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('success') }}</p>@endif
    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50"><tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Projects</th><th class="px-5 py-3 text-right">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($categories as $category)<tr><td class="px-5 py-4 font-medium">{{ $category->name }}</td><td class="px-5 py-4">{{ $category->projects_count }}</td><td class="px-5 py-4 text-right"><a href="{{ route('post.categories.edit', $category) }}" class="text-blue-700">Edit</a> <form class="ml-3 inline" method="POST" action="{{ route('post.categories.destroy', $category) }}">@csrf @method('DELETE')<button class="text-red-600" onclick="return confirm('Hapus kategori?')">Hapus</button></form></td></tr>@empty<tr><td colspan="3" class="px-5 py-8 text-center text-slate-500">Belum ada kategori.</td></tr>@endforelse</tbody></table></div>
</section>
@endsection
