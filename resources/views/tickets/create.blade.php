@extends('layouts.app')

@section('content')
  @include('tickets._form', [
    'action' => route('tickets.store'),
    'submitLabel' => 'Simpan Tiket',
  ])
@endsection
