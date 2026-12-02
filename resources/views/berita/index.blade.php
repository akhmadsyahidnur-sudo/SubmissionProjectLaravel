<!DOCTYPE html>
<html>
<head>
    <title>Daftar Berita</title>
</head>
<body>
    <h1>Daftar Data Berita</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('berita.create') }}">Tambah Berita</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Berita</th>
                <th>Isi Berita</th>
                <th>Kategori Berita</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($beritas as $berita)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $berita->judul_berita }}</td>
                <td>{{ Str::limit($berita->isi_berita, 100) }}</td>
                <td>{{ $berita->kategori_berita }}</td>
                <td>{{ $berita->created_at->format('d-m-Y H:i:s') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>