<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');

        $categories = Category::orderBy('name')->get();

        $tickets = Ticket::with('category')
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

        $owner = User::where('email', 'alya@example.test')->first()
            ?? User::orderBy('id')->firstOrFail();

        $ticket = Ticket::create([
            'user_id' => $owner->id,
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
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $categories = Category::orderBy('name')->get();
        $priorities = ['low', 'medium', 'high'];
        $statuses = ['open', 'in_progress', 'closed'];

        return view('tickets.edit', compact('ticket', 'categories', 'priorities', 'statuses'));
    }

    public function update(Request $request, Ticket $ticket)
    {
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

    public function destroy(Ticket $ticket)
    {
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
