<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Buku</title>
</head>
<body>
    <h1>Tambah Data Buku</h1>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div>
            <label>Kode Buku</label><br>
            <input type="text" name="kode_buku" value="{{ old('kode_buku') }}">
            @error('kode_buku')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <div>
            <label>Judul Buku</label><br>
            <input type="text" name="judul_buku" value="{{ old('judul_buku') }}">
            @error('judul_buku')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <div>
            <label>Penulis</label><br>
            <input type="text" name="penulis" value="{{ old('penulis') }}">
            @error('penulis')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <div>
            <label>Stok</label><br>
            <input type="number" name="stok" value="{{ old('stok') }}">
            @error('stok')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <button type="submit">Simpan</button>
        <a href="{{ route('buku.index') }}">Kembali</a>
    </form>
</body>
</html>