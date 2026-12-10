@extends('layouts.app')

@section('content')
  <h1>Buat tiket baru</h1>

  <form method="post" action="{{ route('tickets.store') }}">
    @csrf

    <label>Judul
      <input type="text" name="title" value="{{ old('title') }}" maxlength="120" required>
    </label>

    <label>Kategori
      <select name="category_id" required>
        <option value="">-- Pilih kategori --</option>
        @foreach($categories as $category)
          <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
            {{ $category->name }}
          </option>
        @endforeach
      </select>
    </label>

    <label>Prioritas
      <select name="priority" required>
        @foreach($priorities as $priority)
          <option value="{{ $priority }}" @selected(old('priority', 'medium') === $priority)>
            {{ $priority }}
          </option>
        @endforeach
      </select>
    </label>

    <label>Deskripsi
      <textarea name="description" rows="5" required>{{ old('description') }}</textarea>
    </label>

    <button type="submit">Simpan tiket</button>
  </form>

  <p><a href="{{ route('tickets.index') }}">Kembali</a></p>
@endsection
