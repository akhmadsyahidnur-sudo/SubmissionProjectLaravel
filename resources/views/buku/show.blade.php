<!DOCTYPE html>
<html>
<head>
    <title>Detail Buku</title>
</head>
<body>
    <h1>Detail Buku</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Kode Buku</th>
            <td>{{ $buku->kode_buku }}</td>
        </tr>
        <tr>
            <th>Judul Buku</th>
            <td>{{ $buku->judul_buku }}</td>
        </tr>
        <tr>
            <th>Penulis</th>
            <td>{{ $buku->penulis }}</td>
        </tr>
        <tr>
            <th>Stok</th>
            <td>{{ $buku->stok }}</td>
        </tr>
        <tr>
            <th>Tanggal Dibuat</th>
            <td>{{ $buku->created_at->format('d-m-Y H:i:s') }}</td>
        </tr>
        <tr>
            <th>Tanggal Diperbarui</th>
            <td>{{ $buku->updated_at->format('d-m-Y H:i:s') }}</td>
        </tr>
    </table>
    <br>
    <a href="{{ route('buku.index') }}">Kembali ke Daftar</a>
</body>
</html>