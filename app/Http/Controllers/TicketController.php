<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');

        $categories = Category::orderBy('name')->get();

        $tickets = Ticket::with(['category', 'user'])
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%' . $q . '%'))
            ->when(!empty($categoryId), fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('tickets.index', compact('tickets', 'categories', 'q', 'categoryId'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $priorities = ['low', 'medium', 'high'];

        return view('tickets.create', compact('categories', 'priorities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'priority' => ['required', 'string', 'in:low,medium,high'],
            'description' => ['required', 'string'],
        ]);

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'status' => 'open',
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket baru berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['category', 'user']);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403, 'Anda tidak berhak mengedit tiket ini.');

        $categories = Category::orderBy('name')->get();
        $priorities = ['low', 'medium', 'high'];
        $statuses = ['open', 'in_progress', 'closed'];

        return view('tickets.edit', compact('ticket', 'categories', 'priorities', 'statuses'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403, 'Anda tidak berhak memperbarui tiket ini.');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'priority' => ['required', 'string', 'in:low,medium,high'],
            'status' => ['required', 'string', 'in:open,in_progress,closed'],
            'description' => ['required', 'string'],
        ]);

        $ticket->update($validated);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket berhasil diperbarui.');
    }

    public function destroy(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403, 'Anda tidak berhak menghapus tiket ini.');

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }

    public function profil()
    {
        $pelapor = [
            'nama' => 'Nadia Pratama',
            'prodi' => 'Teknik Informatika',
            'masalah' => [
                'Koneksi Wi-Fi laboratorium terputus',
                'Proyektor ruang kelas tidak menampilkan gambar',
                'Akun portal akademik gagal login',
            ],
        ];

        return view('tickets.profil', compact('pelapor'));
    }
}
cd "$HOME/source/helpdesk-usm"
mkdir -p resources/views/auth
cat << 'EOF' > resources/views/auth/login.blade.php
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
