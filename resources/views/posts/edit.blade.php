@extends('layouts.app')
@section('title','Edit Post')

@section('content')
<h2>Edit Post</h2>
<form action="{{ route('posts.update',$post) }}" method="POST">
  @method('PUT')
  @include('posts._form', ['submitLabel' => 'Update'])
</form>
@endsection
