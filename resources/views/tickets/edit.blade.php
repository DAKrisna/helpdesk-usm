@extends('layouts.app')

@section('content')
  @include('tickets._form', [
    'action' => route('tickets.update', $ticket),
    'submitLabel' => 'Simpan Perubahan',
  ])
@endsection
