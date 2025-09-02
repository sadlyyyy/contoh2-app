@extends('layouts.app')
@section('title',$post->title)

@section('content')
<article>
  <h2>{{ $post->title }}</h2>
  <p style="white-space:pre-wrap">{{ $post->content }}</p>
  <small>Diposting: {{ $post->created_at->diffForHumans() }}</small>
</article>
<a href="{{ route('posts.edit',$post) }}">Edit</a>
@endsection

