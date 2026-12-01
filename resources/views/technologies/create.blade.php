@extends('post.layouts.app')
@section('title', 'Tambah Technology | Admin')
@section('content')<section class="mx-auto max-w-xl"><h1 class="text-3xl font-bold">Tambah Technology</h1>@include('technologies.form', ['action' => route('post.technologies.store'), 'method' => 'POST', 'technology' => null])</section>@endsection
