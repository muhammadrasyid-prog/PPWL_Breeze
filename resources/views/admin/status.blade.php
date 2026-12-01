@extends('post.layouts.app')

@section('title', 'Status Sistem | Admin')
@section('page-heading', 'Status Sistem')

@section('content')
    <section class="mx-auto max-w-5xl space-y-8">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-950">Status Cache Portfolio</h2>
                    <p class="mt-1 text-sm text-slate-600">Cache status: Terisi atau Kosong.</p>
                </div>
                <form method="POST" action="{{ route('post.status.clear-cache') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Bersihkan cache
                    </button>
                </form>
            </div>

            @if (session('success'))
                <p class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('success') }}</p>
            @endif

            <div class="mt-6 overflow-hidden rounded-lg border border-slate-200">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Cache key</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($cacheStatuses as $key => $isCached)
                            <tr>
                                <td class="px-5 py-3 font-mono">{{ $key }}</td>
                                <td class="px-5 py-3">
                                    <span class="{{ $isCached ? 'text-emerald-700' : 'text-slate-500' }}">
                                        {{ $isCached ? 'Terisi' : 'Kosong' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-950">Status Queue</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-slate-50 p-4">
                    <dt class="text-sm text-slate-600">Job pending</dt>
                    <dd class="mt-1 text-3xl font-bold text-slate-950">{{ $pendingJobs }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4">
                    <dt class="text-sm text-slate-600">Job gagal</dt>
                    <dd class="mt-1 text-3xl font-bold text-slate-950">{{ $failedJobs }}</dd>
                </div>
            </dl>
        </div>
    </section>
@endsection
