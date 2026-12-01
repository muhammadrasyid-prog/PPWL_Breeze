@extends('post.layouts.app')
@section('title', 'Tambah Skill | Admin')
@section('content')<section class="mx-auto max-w-xl"><h1 class="text-3xl font-bold">Tambah Skill</h1>@include('skills.form', ['action' => route('post.skills.store'), 'method' => 'POST', 'skill' => null])</section>@endsection
