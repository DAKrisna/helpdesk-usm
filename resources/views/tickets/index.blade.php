@extends('layouts.app')

@section('content')
  @php
    $statusLabels = ['open' => 'Terbuka', 'in_progress' => 'Diproses', 'closed' => 'Selesai'];
    $priorityStyles = [
      'high' => 'bg-red-50 text-red-700 ring-red-200',
      'medium' => 'bg-amber-50 text-amber-700 ring-amber-200',
      'low' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ];
    $statusStyles = [
      'open' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
      'in_progress' => 'bg-amber-50 text-amber-700 ring-amber-200',
      'closed' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ];
    $hasFilter = $q !== '' || !empty($categoryId) || $status !== '' || ($priority ?? '') !== '' || ($mine ?? false);
  @endphp

  <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Daftar Tiket</h1>
      <p class="mt-1 text-sm text-slate-500">Semua laporan masalah TI yang masuk.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('tickets.export', request()->query()) }}"
         class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-100">
        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path d="M10 2.5a.75.75 0 0 1 .75.75v7.19l2.22-2.22a.75.75 0 1 1 1.06 1.06l-3.5 3.5a.75.75 0 0 1-1.06 0l-3.5-3.5a.75.75 0 1 1 1.06-1.06l2.22 2.22V3.25a.75.75 0 0 1 .75-.75Z"/>
          <path d="M3.5 13.5a.75.75 0 0 1 .75.75v1.5c0 .14.11.25.25.25h11c.14 0 .25-.11.25-.25v-1.5a.75.75 0 0 1 1.5 0v1.5A1.75 1.75 0 0 1 15.5 17.5h-11A1.75 1.75 0 0 1 2.75 15.75v-1.5a.75.75 0 0 1 .75-.75Z"/>
        </svg>
        Ekspor CSV
      </a>
      @auth
        <a href="{{ route('tickets.create') }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2">
          <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z"/>
          </svg>
          Buat tiket baru
        </a>
      @else
        <a href="{{ route('login') }}"
           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2">
          Masuk untuk membuat tiket
        </a>
      @endauth
    </div>

  <div class="mb-6 grid w-full grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach([
      ['label' => 'Total Tiket', 'value' => $stats['total'], 'valueClass' => 'text-slate-900', 'dotClass' => 'bg-indigo-100 text-indigo-700'],
      ['label' => 'Terbuka', 'value' => $stats['open'], 'valueClass' => 'text-emerald-700', 'dotClass' => 'bg-emerald-50 text-emerald-700'],
      ['label' => 'Diproses', 'value' => $stats['in_progress'], 'valueClass' => 'text-amber-700', 'dotClass' => 'bg-amber-50 text-amber-700'],
      ['label' => 'Selesai', 'value' => $stats['closed'], 'valueClass' => 'text-slate-600', 'dotClass' => 'bg-slate-100 text-slate-600'],
    ] as $stat)
      <div class="rounded-xl border border-slate-200 bg-white px-4 py-3.5 shadow-sm">
        <div class="flex items-center gap-2">
          <span class="h-2 w-2 rounded-full {{ $stat['dotClass'] }}"></span>
          <p class="text-xs font-medium uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</p>
        </div>
        <p class="mt-1.5 text-2xl font-semibold tracking-tight {{ $stat['valueClass'] }}">{{ $stat['value'] }}</p>
      </div>
    @endforeach
  </div>

  <form method="get" action="{{ route('tickets.index') }}"
        class="mb-6 w-full rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-12">
      <div class="lg:col-span-3">
        <label for="q" class="mb-1.5 block text-xs font-medium text-slate-600">Cari judul</label>
        <input id="q" name="q" value="{{ $q }}" maxlength="120" placeholder="Judul tiket…"
               class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
      </div>

      <div class="lg:col-span-3">
        <label for="category_id" class="mb-1.5 block text-xs font-medium text-slate-600">Kategori</label>
        <select id="category_id" name="category_id"
                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
          <option value="">Semua kategori</option>
          @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-2">
        <label for="status" class="mb-1.5 block text-xs font-medium text-slate-600">Status</label>
        <select id="status" name="status"
                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
          <option value="">Semua status</option>
          @foreach(($statuses ?? ['open', 'in_progress', 'closed']) as $st)
            <option value="{{ $st }}" @selected(($status ?? '') === $st)>{{ $statusLabels[$st] ?? $st }}</option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-2">
        <label for="priority" class="mb-1.5 block text-xs font-medium text-slate-600">Prioritas</label>
        <select id="priority" name="priority"
                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
          <option value="">Semua prioritas</option>
          @foreach(($priorities ?? ['low', 'medium', 'high']) as $pr)
            <option value="{{ $pr }}" @selected(($priority ?? '') === $pr)>{{ ucfirst($pr) }}</option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-1">
        <label for="per_page" class="mb-1.5 block text-xs font-medium text-slate-600">Per halaman</label>
        <select id="per_page" name="per_page"
                class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
          @foreach($perPageOptions as $opt)
            <option value="{{ $opt }}" @selected($perPage === $opt)>{{ $opt }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex items-center gap-2 lg:col-span-1">
        <button type="submit"
                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg border border-transparent bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2">
          Cari
        </button>
        @if($hasFilter)
          <a href="{{ route('tickets.index') }}"
             class="inline-flex flex-1 items-center justify-center rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
            Reset
          </a>
        @endif
      </div>
    </div>

    @auth
      <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
        <label for="mine"
               class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 has-[:checked]:border-indigo-300 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-700">
          <input id="mine" type="checkbox" name="mine" value="1" @checked($mine ?? false)
                 class="h-3.5 w-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
          Tiket Saya
        </label>
      </div>
    @endauth
  </form>

  <div class="w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
      <table class="w-full table-fixed divide-y divide-slate-200 text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
          <tr>
            <th scope="col" class="px-4 py-3 text-left font-semibold w-[40%]">Judul</th>
            <th scope="col" class="px-4 py-3 text-left font-semibold w-[20%]">Kategori</th>
            <th scope="col" class="px-4 py-3 text-left font-semibold w-[20%]">Prioritas</th>
            <th scope="col" class="px-4 py-3 text-left font-semibold w-[20%]">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($tickets as $ticket)
            <tr class="transition-colors hover:bg-slate-50">
              <td class="px-4 py-3.5 truncate">
                <a href="{{ route('tickets.show', $ticket) }}"
                   class="font-medium text-slate-900 hover:text-indigo-600 hover:underline">{{ $ticket->title }}</a>
              </td>
              <td class="px-4 py-3.5 text-slate-600">{{ $ticket->category->name }}</td>
              <td class="px-4 py-3.5 truncate">
                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium capitalize ring-1 ring-inset {{ $priorityStyles[$ticket->priority] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                  {{ $ticket->priority }}
                </span>
              </td>
              <td class="px-4 py-3.5 truncate">
                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $statusStyles[$ticket->status] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                  {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-4 py-12 text-center">
                <p class="text-sm font-medium text-slate-900">Belum ada tiket yang sesuai.</p>
                <p class="mt-1 text-sm text-slate-500">
                  {{ $hasFilter ? 'Coba ubah kata kunci atau filter yang dipakai.' : 'Tiket baru akan muncul di sini.' }}
                </p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 bg-slate-50/60 px-4 py-3">
      <p class="text-sm text-slate-500">
        Jumlah hasil: <span class="font-medium text-slate-900">{{ $tickets->total() }}</span>
        @if($tickets->total() > 0)
          <span class="text-slate-400">·</span>
          hal. {{ $tickets->currentPage() }} / {{ $tickets->lastPage() }}
        @endif
      </p>

      @php
        $currentPage = $tickets->currentPage();
        $lastPage = $tickets->lastPage();
        $windowStart = max(1, min($currentPage - 2, $lastPage - 4));
        $windowEnd = min($lastPage, $windowStart + 4);
        $pageLink = 'inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-slate-300 bg-white px-2.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100';
        $pageNav = 'inline-flex h-8 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-medium text-slate-700 transition hover:bg-slate-100';
        $pageActive = 'inline-flex h-8 min-w-8 items-center justify-center rounded-lg border border-indigo-600 bg-indigo-600 px-2.5 text-xs font-semibold text-white shadow-sm';
        $pageDisabled = 'inline-flex h-8 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-xs font-medium text-slate-400 cursor-not-allowed';
      @endphp
      <nav class="flex flex-wrap items-center gap-1.5" aria-label="Navigasi halaman">
        @if($tickets->previousPageUrl())
          <a href="{{ $tickets->previousPageUrl() }}" rel="prev"
             class="{{ $pageNav }}">
            Sebelumnya
          </a>
        @else
          <span class="{{ $pageDisabled }}">Sebelumnya</span>
        @endif

        @if($windowStart > 1)
          <a href="{{ $tickets->url(1) }}" class="{{ $pageLink }}">1</a>
          @if($windowStart > 2)
            <span class="inline-flex h-8 items-center px-1 text-xs text-slate-400">…</span>
          @endif
        @endif

        @foreach($tickets->getUrlRange($windowStart, $windowEnd) as $page => $url)
          @if($page === $currentPage)
            <span aria-current="page" class="{{ $pageActive }}">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="{{ $pageLink }}">{{ $page }}</a>
          @endif
        @endforeach

        @if($windowEnd < $lastPage)
          @if($windowEnd < $lastPage - 1)
            <span class="inline-flex h-8 items-center px-1 text-xs text-slate-400">…</span>
          @endif
          <a href="{{ $tickets->url($lastPage) }}" class="{{ $pageLink }}">{{ $lastPage }}</a>
        @endif

        @if($tickets->nextPageUrl())
          <a href="{{ $tickets->nextPageUrl() }}" rel="next"
             class="{{ $pageNav }}">
            Berikutnya
          </a>
        @else
          <span class="{{ $pageDisabled }}">Berikutnya</span>
        @endif
      </nav>
    </div>
  </div>
@endsection
