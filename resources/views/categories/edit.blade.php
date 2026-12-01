@extends('post.layouts.app')
@section('title', 'Edit Category | Admin')
@section('content')
<section class="mx-auto max-w-xl"><h1 class="text-3xl font-bold">Edit Category</h1>@include('categories.form', ['action' => route('post.categories.update', $category), 'method' => 'PUT', 'category' => $category])</section>
@endsection
