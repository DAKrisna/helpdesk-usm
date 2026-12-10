@extends('layouts.app')

@section('content')
  <h1>Masuk</h1>

  <form method="post" action="{{ route('login.attempt') }}">
    @csrf

    <label>Email
      <input type="email" name="email" value="{{ old('email') }}" required autofocus>
    </label>

    <label>Kata sandi
      <input type="password" name="password" required>
    </label>

    <label>
      <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
      Ingat saya
    </label>

    <button type="submit">Masuk</button>
  </form>

  <p>Akun latihan: <code>alya@example.test</code> atau <code>bima@example.test</code> (password: <code>Latihan-123!</code>)</p>
@endsection
