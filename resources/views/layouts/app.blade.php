<!doctype html>
<html lang="id">
<head>
  @include('layouts.partials.head')
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
  <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/80 backdrop-blur">
    <nav class="mx-auto flex w-full max-w-screen-2xl flex-wrap items-center gap-4 px-4 py-3 sm:px-6 lg:px-8">
      <a href="{{ route('tickets.index') }}" class="flex items-center gap-2 font-semibold text-slate-900">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 text-sm font-bold text-white">TI</span>
        <span class="text-base tracking-tight">Helpdesk TI Kampus</span>
      </a>

      <div class="flex items-center gap-1 text-sm">
        <a href="{{ route('tickets.index') }}"
           class="rounded-lg px-3 py-2 font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
          Daftar Tiket
        </a>
      </div>

      <div class="ml-auto flex items-center gap-3">
        @auth
          <div class="flex items-center gap-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold uppercase text-slate-700">
              {{ mb_substr(auth()->user()->name, 0, 1) }}
            </span>
            <span class="hidden text-sm text-slate-500 sm:block">
              Masuk sebagai: <span class="font-medium text-slate-900">{{ auth()->user()->name }}</span>
            </span>
          </div>
          <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="rounded-lg border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 transition hover:border-red-300 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-300">
              Keluar
            </button>
          </form>
        @else
          <a href="{{ route('login') }}"
             class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
            Masuk
          </a>
        @endauth
      </div>
    </nav>
  </header>

  <main class="mx-auto w-full max-w-screen-2xl px-4 py-8 sm:px-6 lg:px-8">
    @if(session('success'))
      <div role="status"
           class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div role="alert"
           class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <ul class="list-inside list-disc space-y-1">
          @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>
