<!DOCTYPE html>
<html>
<head>
    <title>Daftar Koleksi Buku</title>
</head>
<body>
    <h1>Daftar Koleksi Buku</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('buku.create') }}">Tambah Buku</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $buku)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $buku->kode_buku }}</td>
                <td>{{ $buku->judul_buku }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->stok }}</td>
                <td>
                    <a href="{{ route('buku.show', $buku->id) }}">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada data buku.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>