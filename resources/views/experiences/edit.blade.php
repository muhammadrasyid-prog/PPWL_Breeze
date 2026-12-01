@extends('post.layouts.app')
@section('title', 'Edit Pengalaman | Admin')
@section('content')
<section class="mx-auto max-w-xl">
    <h1 class="text-3xl font-bold">Edit Pengalaman</h1>
    @include('experiences.form', ['action' => route('post.experiences.update', $experience), 'method' => 'PUT', 'experience' => $experience])
</section>
@endsection
