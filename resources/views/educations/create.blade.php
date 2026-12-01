@extends('post.layouts.app')
@section('title', 'Tambah Pendidikan | Admin')
@section('content')
<section class="mx-auto max-w-xl">
    <h1 class="text-3xl font-bold">Tambah Pendidikan</h1>
    @include('educations.form', ['action' => route('post.educations.store'), 'method' => 'POST', 'education' => null])
</section>
@endsection
