<?php

namespace App\Http\Controllers;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = [
            ['id' => 1, 'title' => 'Wi-Fi lab tidak tersambung'],
            ['id' => 2, 'title' => 'Proyektor ruang belajar redup'],
        ];

        return view('tickets.index', compact('tickets'));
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
