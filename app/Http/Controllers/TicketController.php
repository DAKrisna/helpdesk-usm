<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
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

    public function show(Ticket $ticket)
    {
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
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
