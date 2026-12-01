@extends('post.layouts.app')
@section('title', 'Edit Skill | Admin')
@section('content')<section class="mx-auto max-w-xl"><h1 class="text-3xl font-bold">Edit Skill</h1>@include('skills.form', ['action' => route('post.skills.update', $skill), 'method' => 'PUT', 'skill' => $skill])</section>@endsection
