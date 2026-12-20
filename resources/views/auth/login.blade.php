@extends('layouts.guest')

@section('content')
  <div class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-8">
    <div class="w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
      <div class="mb-6 flex items-center gap-2">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-900 text-sm font-bold text-white">TI</span>
        <div>
          <p class="text-base font-semibold tracking-tight text-slate-900">Helpdesk TI Kampus</p>
          <p class="text-xs text-slate-500">Masuk untuk mengelola tiket</p>
        </div>
      </div>

      <form method="post" action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf

        <div>
          <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                 autocomplete="email" placeholder="nama@kampus.ac.id"
                 class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none @error('email') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">
          @error('email')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
          <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata sandi</label>
          <input id="password" type="password" name="password" required autocomplete="current-password"
                 class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none @error('password') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">
          @error('password')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
          <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                 class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
          Ingat saya
        </label>

        <button type="submit"
                class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2">
          Masuk
        </button>
      </form>

      <p class="mt-6 border-t border-slate-100 pt-4 text-xs leading-relaxed text-slate-500">
        Akun latihan: <code class="rounded bg-slate-100 px-1 py-0.5 text-slate-700">alya@example.test</code> atau
        <code class="rounded bg-slate-100 px-1 py-0.5 text-slate-700">bima@example.test</code>
        (password: <code class="rounded bg-slate-100 px-1 py-0.5 text-slate-700">Latihan-123!</code>)
      </p>
    </div>
  </div>
@endsection
