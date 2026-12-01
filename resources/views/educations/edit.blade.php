@extends('post.layouts.app')
@section('title', 'Edit Pendidikan | Admin')
@section('content')
<section class="mx-auto max-w-xl">
    <h1 class="text-3xl font-bold">Edit Pendidikan</h1>
    @include('educations.form', ['action' => route('post.educations.update', $education), 'method' => 'PUT', 'education' => $education])
</section>
@endsection
