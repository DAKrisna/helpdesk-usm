<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Helpdesk TI Kampus</title>
  <style>
    body{font:16px sans-serif;max-width:960px;margin:32px auto;padding:0 16px}
    label{display:block;margin-top:12px}
    input,textarea,select{max-width:100%}
    table{width:100%;border-collapse:collapse}
    td,th{border:1px solid #ddd;padding:8px}
    .error{color:#a00}
    nav{margin-bottom:20px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}
    button{margin:4px}
  </style>
</head>
<body>
  <nav>
    <a href="{{ route('tickets.index') }}">Daftar tiket</a>
    @auth
      <span>Masuk sebagai: <strong>{{ auth()->user()->name }}</strong></span>
      <form method="post" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit">Keluar</button>
      </form>
    @else
      <a href="{{ route('login') }}">Masuk</a>
    @endauth
  </nav>
  @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
  @if($errors->any())
    <ul class="error" role="alert">
      @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
  @endif
  @yield('content')
</body>
</html>
