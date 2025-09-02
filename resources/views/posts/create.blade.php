@extends('layouts.app')
@section('title','Tambah Post')

@section('content')
<h2>Tambah Post</h2>
<form action="{{ route('posts.store') }}" method="POST">
  @include('posts._form', ['submitLabel' => 'Buat'])
</form>
@endsection
