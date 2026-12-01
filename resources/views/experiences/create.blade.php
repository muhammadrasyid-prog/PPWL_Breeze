@extends('post.layouts.app')
@section('title', 'Tambah Pengalaman | Admin')
@section('content')
<section class="mx-auto max-w-xl">
    <h1 class="text-3xl font-bold">Tambah Pengalaman</h1>
    @include('experiences.form', ['action' => route('post.experiences.store'), 'method' => 'POST', 'experience' => null])
</section>
@endsection
