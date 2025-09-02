@csrf
<label>Judul
  <input name="title" value="{{ old('title', $post->title ?? '') }}" required>
  @error('title') <small>{{ $message }}</small> @enderror
</label>

<label>Konten
  <textarea name="content" rows="8" required>{{ old('content', $post->content ?? '') }}</textarea>
  @error('content') <small>{{ $message }}</small> @enderror
</label>

<button type="submit">{{ $submitLabel ?? 'Simpan' }}</button>
