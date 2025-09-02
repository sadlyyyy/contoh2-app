@extends('layouts.app')
@section('title','Daftar Post')

@section('content')
<h2>Daftar Post</h2>

<table>
  <thead><tr><th>Judul</th><th>Dibuat</th><th>Aksi</th></tr></thead>
  <tbody>
    @foreach($posts as $post)
      <tr>
        <td><a href="{{ route('posts.show',$post) }}">{{ $post->title }}</a></td>
        <td>{{ $post->created_at->format('d M Y H:i') }}</td>
        <td style="display:flex; gap:.5rem;">
          <a href="{{ route('posts.edit',$post,'width: 24px; height: 24px') }}">Edit</a>
          <form action="{{ route('posts.destroy',$post) }}" method="POST" onsubmit="return confirm('Hapus?')">
            @csrf @method('DELETE')
            <button type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $posts->links() }}
@endsection
