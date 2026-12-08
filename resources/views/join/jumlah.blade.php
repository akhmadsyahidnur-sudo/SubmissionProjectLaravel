@extends('layouts.app')
@section('judul', 'Jumlah Peminjaman Tiap Anggota')
@section('isi')
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jumlah Pinjam</th>
    </tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->peminjaman_count }}</td>
    </tr>
    @endforeach
</table>
@endsection