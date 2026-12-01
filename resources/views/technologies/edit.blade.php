@extends('post.layouts.app')
@section('title', 'Edit Technology | Admin')
@section('content')<section class="mx-auto max-w-xl"><h1 class="text-3xl font-bold">Edit Technology</h1>@include('technologies.form', ['action' => route('post.technologies.update', $technology), 'method' => 'PUT', 'technology' => $technology])</section>@endsection
