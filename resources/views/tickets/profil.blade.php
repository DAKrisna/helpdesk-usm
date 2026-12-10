<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profil Pelapor - Helpdesk TI Kampus</title>
</head>
<body>
  <h1>Profil Pelapor</h1>
  <p>Nama: {{ $pelapor['nama'] }}</p>
  <p>Program Studi: {{ $pelapor['prodi'] }}</p>

  <h2>Jenis Masalah TI yang Dilaporkan</h2>
  <ul>
    @foreach ($pelapor['masalah'] as $item)
      <li>{{ $item }}</li>
    @endforeach
  </ul>

  <p><a href="{{ route('tickets.index') }}">Kembali ke Daftar Tiket</a></p>
</body>
</html>
