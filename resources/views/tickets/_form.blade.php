{{-- Shared create/edit ticket form. Expects $action and $submitLabel; $ticket optional. --}}
@php
  $ticket = $ticket ?? null;
  $isEdit = $ticket !== null;
  $fieldClass = 'w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none';
  $labelClass = 'mb-1.5 block text-sm font-medium text-slate-700';
  $errorClass = 'mt-1.5 text-xs text-red-600';
@endphp

<div class="mx-auto max-w-2xl">
  <a href="{{ route('tickets.index') }}"
     class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-slate-900">
    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
      <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1 0 1.06L9.06 10l3.73 3.71a.75.75 0 1 1-1.06 1.06l-4.25-4.24a.75.75 0 0 1 0-1.06l4.25-4.24a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/>
    </svg>
    Kembali ke daftar tiket
  </a>

  <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
      {{ $isEdit ? 'Edit Tiket' : 'Buat Tiket Baru' }}
    </h1>
    <p class="mt-1 text-sm text-slate-500">
      {{ $isEdit ? 'Perbarui rincian tiket lalu simpan perubahan.' : 'Isi rincian masalah TI agar tim helpdesk bisa menindaklanjuti.' }}
    </p>

    <form method="post" action="{{ $action }}" enctype="multipart/form-data" class="mt-6 space-y-5 border-t border-slate-100 pt-6">
      @csrf
      @if($isEdit)
        @method('PUT')
      @endif

      <div>
        <label for="title" class="{{ $labelClass }}">Judul</label>
        <input id="title" type="text" name="title" value="{{ old('title', $ticket?->title) }}" maxlength="120" required
               placeholder="Ringkasan singkat masalah"
               class="{{ $fieldClass }} @error('title') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">
        @error('title')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="category_id" class="{{ $labelClass }}">Kategori</label>
        <select id="category_id" name="category_id" required
                class="{{ $fieldClass }} @error('category_id') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">
          @unless($isEdit)
            <option value="">-- Pilih kategori --</option>
          @endunless
          @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected((string) old('category_id', $ticket?->category_id) === (string) $category->id)>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
        @error('category_id')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="priority" class="{{ $labelClass }}">Prioritas</label>
        <select id="priority" name="priority" required
                class="{{ $fieldClass }} @error('priority') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">
          @foreach($priorities as $priority)
            <option value="{{ $priority }}" @selected(old('priority', $ticket?->priority ?? 'medium') === $priority)>
              {{ ucfirst($priority) }}
            </option>
          @endforeach
        </select>
        @error('priority')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
      </div>

      @isset($statuses)
        <div>
          <label for="status" class="{{ $labelClass }}">Status</label>
          <select id="status" name="status" required
                  class="{{ $fieldClass }} @error('status') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">
            @foreach($statuses as $statusOption)
              <option value="{{ $statusOption }}" @selected(old('status', $ticket?->status) === $statusOption)>
                {{ $statusOption }}
              </option>
            @endforeach
          </select>
          @error('status')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
        </div>
      @endisset

      <div>
        <label for="description" class="{{ $labelClass }}">Deskripsi</label>
        <textarea id="description" name="description" rows="5" required
                  placeholder="Jelaskan kronologi, perangkat, dan pesan error bila ada"
                  class="{{ $fieldClass }} @error('description') border-red-400 focus:border-red-500 focus:ring-red-500/20 @enderror">{{ old('description', $ticket?->description) }}</textarea>
        @error('description')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
      </div>

      @if(!$isEdit)
        <div>
          <label for="attachment" class="{{ $labelClass }}">Lampiran gambar <span class="font-normal text-slate-400">(opsional)</span></label>
          <input id="attachment" type="file" name="attachment" accept="image/*"
                 class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200 @error('attachment') border-red-400 @enderror">
          <p class="mt-1.5 text-xs text-slate-500">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
          @error('attachment')<p class="{{ $errorClass }}">{{ $message }}</p>@enderror
        </div>
      @endif

      <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ $isEdit ? route('tickets.show', $ticket) : route('tickets.index') }}"
           class="inline-flex items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
          Batal
        </a>
        <button type="submit"
                class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-300 focus-visible:ring-offset-2">
          {{ $submitLabel }}
        </button>
      </div>
    </form>
  </div>
</div>
