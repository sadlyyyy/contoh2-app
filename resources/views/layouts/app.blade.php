<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Blog')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body class="container">
  <nav>
    <ul><li><strong>My Blog</strong></li></ul>
    <ul>
      <li><a href="{{ route('posts.index') }}">Posts</a></li>
      <li><a href="{{ route('posts.create') }}">Tambah</a></li>
    </ul>
  </nav>

  @if(session('success'))
    <article role="alert">{{ session('success') }}</article>
  @endif

  <main>
    @yield('content')
  </main>
</body>
</html>
