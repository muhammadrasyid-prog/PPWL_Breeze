@extends('post.layouts.app')
@section('title', 'Tambah Category | Admin')
@section('content')
<section class="mx-auto max-w-xl"><h1 class="text-3xl font-bold">Tambah Category</h1>@include('categories.form', ['action' => route('post.categories.store'), 'method' => 'POST', 'category' => null])</section>
@endsection
