@extends('layouts.app')

@section('content')
  <h1>{{ $ticket->title }}</h1>

  <dl>
    <dt>Pelapor</dt><dd>{{ $ticket->user->name ?? '-' }}</dd>
    <dt>Kategori</dt><dd>{{ $ticket->category->name }}</dd>
    <dt>Prioritas</dt><dd>{{ $ticket->priority }}</dd>
    <dt>Status</dt><dd>{{ $ticket->status }}</dd>
  </dl>

  <p style="white-space: pre-wrap">{{ $ticket->description }}</p>

  @if(auth()->check() && (auth()->user()->can('update', $ticket) || auth()->user()->can('delete', $ticket)))
    <div>
      @can('update', $ticket)
        <a href="{{ route('tickets.edit', $ticket) }}">Edit</a>
      @endcan

      @can('delete', $ticket)
        <form method="post" action="{{ route('tickets.destroy', $ticket) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus tiket ini?');">
          @csrf
          @method('DELETE')
          <button type="submit">Hapus</button>
        </form>
      @endcan
    </div>
  @endif

  <p><a href="{{ route('tickets.index') }}">Kembali</a></p>
@endsection
