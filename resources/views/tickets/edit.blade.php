@extends('layouts.app')

@section('content')
  <h1>Edit tiket</h1>

  <form method="post" action="{{ route('tickets.update', $ticket) }}">
    @csrf
    @method('PUT')

    <label>Judul
      <input type="text" name="title" value="{{ old('title', $ticket->title) }}" maxlength="120" required>
    </label>

    <label>Kategori
      <select name="category_id" required>
        @foreach($categories as $category)
          <option value="{{ $category->id }}" @selected((string) old('category_id', $ticket->category_id) === (string) $category->id)>
            {{ $category->name }}
          </option>
        @endforeach
      </select>
    </label>

    <label>Prioritas
      <select name="priority" required>
        @foreach($priorities as $priority)
          <option value="{{ $priority }}" @selected(old('priority', $ticket->priority) === $priority)>
            {{ $priority }}
          </option>
        @endforeach
      </select>
    </label>

    <label>Status
      <select name="status" required>
        @foreach($statuses as $status)
          <option value="{{ $status }}" @selected(old('status', $ticket->status) === $status)>
            {{ $status }}
          </option>
        @endforeach
      </select>
    </label>

    <label>Deskripsi
      <textarea name="description" rows="5" required>{{ old('description', $ticket->description) }}</textarea>
    </label>

    <button type="submit">Simpan perubahan</button>
  </form>

  <p><a href="{{ route('tickets.show', $ticket) }}">Batal</a></p>
@endsection
