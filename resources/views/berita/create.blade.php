<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Berita</title>
</head>
<body>
    <h1>Tambah Data Berita</h1>

    <form action="{{ route('berita.store') }}" method="POST">
        @csrf

        <div>
            <label>Judul Berita</label><br>
            <input type="text" name="judul_berita" value="{{ old('judul_berita') }}">
            @error('judul_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label>Isi Berita</label><br>
            <textarea name="isi_berita" rows="5" cols="40">{{ old('isi_berita') }}</textarea>
            @error('isi_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label>Kategori Berita</label><br>
            <select name="kategori_berita">
                <option value=""> Pilih Kategori</option>
                <option value="Politik" {{ old('kategori_berita') == 'Politik' ? 'selected' : '' }}>Politik</option>
                <option value="Ekonomi" {{ old('kategori_berita') == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                <option value="Olahraga" {{ old('kategori_berita') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                <option value="Teknologi" {{ old('kategori_berita') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                <option value="Pendidikan" {{ old('kategori_berita') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
            </select>
            @error('kategori_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('berita.index') }}">Kembali</a>
    </form>
</body>
</html>