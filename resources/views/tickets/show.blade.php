@extends('layouts.app')

@section('content')
  @php
    $isEmptyDescription = trim((string) $ticket->description) === '';
  @endphp

  <a href="{{ route('tickets.index') }}"
     class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
      <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1 0 1.06L9.06 10l3.73 3.71a.75.75 0 1 1-1.06 1.06l-4.25-4.24a.75.75 0 0 1 0-1.06l4.25-4.24a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/>
    </svg>
    Kembali ke daftar tiket
  </a>

  <div class="mb-6">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <h1 class="text-xl font-bold text-slate-900 sm:text-2xl">{{ $ticket->title }}</h1>
      <div class="flex flex-wrap items-center gap-2">
        <x-ticket-badge type="status" :value="$ticket->status" />
        <x-ticket-badge type="priority" :value="$ticket->priority" />
        <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-200">
          {{ $ticket->category->name }}
        </span>
      </div>
    </div>
    <p class="mt-2 text-sm text-slate-500">
      Tiket #{{ $ticket->id }} · dibuat {{ $ticket->created_at?->diffForHumans() ?? '-' }}
    </p>
  </div>

  <div class="space-y-6">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
      <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Deskripsi</h2>
      <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700">
        {{ $isEmptyDescription ? 'Tidak ada deskripsi.' : $ticket->description }}
      </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
      <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Informasi Tiket</h2>
      <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <dt class="text-sm text-slate-500">Pelapor</dt>
          <dd class="mt-1 text-sm font-medium text-slate-900">{{ $ticket->user->name ?? '-' }}</dd>
        </div>
        <div>
          <dt class="text-sm text-slate-500">Kategori</dt>
          <dd class="mt-1 text-sm font-medium text-slate-900">{{ $ticket->category->name }}</dd>
        </div>
        <div>
          <dt class="text-sm text-slate-500">Dibuat</dt>
          <dd class="mt-1 text-sm font-medium text-slate-900">
            {{ $ticket->created_at?->format('d M Y, H:i') ?? '-' }}
            <span class="font-normal text-slate-500">({{ $ticket->created_at?->diffForHumans() ?? '-' }})</span>
          </dd>
        </div>
        <div>
          <dt class="text-sm text-slate-500">Diperbarui</dt>
          <dd class="mt-1 text-sm font-medium text-slate-900">
            {{ $ticket->updated_at?->format('d M Y, H:i') ?? '-' }}
            <span class="font-normal text-slate-500">({{ $ticket->updated_at?->diffForHumans() ?? '-' }})</span>
          </dd>
        </div>
      </dl>
    </div>

    @if($ticket->attachment_path)
      <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Lampiran Gambar</h2>
        <a href="{{ Storage::url($ticket->attachment_path) }}" target="_blank" rel="noopener" class="mt-4 block">
          <img src="{{ Storage::url($ticket->attachment_path) }}"
               alt="Lampiran tiket: {{ $ticket->title }}"
               loading="lazy"
               class="max-h-96 w-auto max-w-full rounded-lg border border-slate-200 object-contain">
        </a>
        <p class="mt-3 text-xs text-slate-500">
          Klik gambar untuk membuka ukuran penuh di tab baru.
        </p>
      </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
      <div class="flex items-center justify-between gap-3">
        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Komentar / Tindak Lanjut</h2>
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
          {{ $comments->count() }} komentar
        </span>
      </div>

      <div class="mt-5 space-y-4">
        @forelse($comments as $comment)
          <div class="flex gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-200 text-xs font-semibold uppercase text-slate-700">
              {{ mb_substr($comment->user->name ?? '?', 0, 1) }}
            </span>
            <div class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
              <div class="flex flex-wrap items-baseline gap-x-2">
                <p class="text-sm font-medium text-slate-900">{{ $comment->user->name ?? 'Pengguna dihapus' }}</p>
                <p class="text-xs text-slate-500">{{ $comment->created_at?->diffForHumans() ?? '-' }}</p>
              </div>
              <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $comment->body }}</p>
            </div>
          </div>
        @empty
          <div class="rounded-lg border border-dashed border-slate-200 px-4 py-8 text-center">
            <p class="text-sm font-medium text-slate-900">Belum ada komentar.</p>
            <p class="mt-1 text-sm text-slate-500">Tindak lanjut dari tim helpdesk akan muncul di sini.</p>
          </div>
        @endforelse
      </div>

      @auth
        <form method="post" action="{{ route('tickets.comments.store', $ticket) }}"
              class="mt-6 space-y-3 border-t border-slate-100 pt-6">
          @csrf
          <div>
            <label for="body" class="mb-1.5 block text-sm font-medium text-slate-700">Tambah komentar</label>
            <textarea id="body" name="body" rows="3" required maxlength="2000"
                      placeholder="Tulis tindak lanjut atau informasi tambahan…"
                      class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none @error('body') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">{{ old('body') }}</textarea>
            @error('body')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
          </div>
          <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2">
              Kirim Komentar
            </button>
          </div>
        </form>
      @else
        <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
          <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:underline">Masuk</a>
          untuk menambahkan komentar pada tiket ini.
        </div>
      @endauth
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
      <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Riwayat Status</h2>

      @if($statusLogs->isEmpty())
        <p class="mt-3 text-sm text-slate-500">Belum ada perubahan status.</p>
      @else
        <ol class="mt-4 space-y-4">
          @foreach($statusLogs as $log)
            <li class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
              <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-slate-300"></span>
              @if($log->from_status)
                <x-ticket-badge type="status" :value="$log->from_status" />
                <span class="text-slate-400" aria-hidden="true">→</span>
              @else
                <span class="text-slate-500">Tiket dibuat</span>
                <span class="text-slate-400" aria-hidden="true">→</span>
              @endif
              <x-ticket-badge type="status" :value="$log->to_status" />
              <span class="text-slate-500">oleh {{ $log->user->name ?? 'Sistem' }}</span>
              <span class="text-slate-400">·</span>
              <span class="text-xs text-slate-500" title="{{ $log->created_at?->format('d M Y, H:i') }}">
                {{ $log->created_at?->diffForHumans() ?? '-' }}
              </span>
            </li>
          @endforeach
        </ol>
      @endif
    </div>

    @auth
      @if(auth()->user()->can('update', $ticket) || auth()->user()->can('delete', $ticket))
        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-4">
          <a href="{{ route('tickets.index') }}"
             class="inline-flex items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
            Kembali
          </a>

          @can('update', $ticket)
            <a href="{{ route('tickets.edit', $ticket) }}"
               class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2">
              Edit Tiket
            </a>
          @endcan

          @can('delete', $ticket)
            <form method="post" action="{{ route('tickets.destroy', $ticket) }}"
                  onsubmit="return confirm('Yakin ingin menghapus tiket ini?');">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="inline-flex items-center rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-600 transition hover:border-red-300 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-300">
                Hapus Tiket
              </button>
            </form>
          @endcan
        </div>
      @endif
    @endauth
  </div>
@endsection
