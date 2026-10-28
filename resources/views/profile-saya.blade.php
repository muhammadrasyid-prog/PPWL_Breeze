@extends('layouts.app')

@section('title', 'Profile Saya | Portfolio')

@section('content')
    <section class="mx-auto max-w-3xl px-6 py-16 lg:px-8">
        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="text-sm font-medium uppercase tracking-wide text-blue-700">
                Profile Saya
            </p>

            <h1 class="mt-3 text-3xl font-bold text-slate-950">
                {{ Auth::user()->name }}
            </h1>

            <div class="mt-6 space-y-3 text-slate-600">
                <p>
                    <span class="font-semibold text-slate-900">Nama:</span>
                    {{ Auth::user()->name }}
                </p>

                <p>
                    <span class="font-semibold text-slate-900">Email:</span>
                    {{ Auth::user()->email }}
                </p>
            </div>
        </div>
    </section>
@endsection