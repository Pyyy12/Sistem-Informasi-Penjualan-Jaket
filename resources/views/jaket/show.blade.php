@extends('layout')

@section('content')
<h2>Detail Jaket</h2>

@if($jaket->gambar)
    <img src="{{ asset('uploads/jaket/' . $jaket->gambar) }}" width="200">
@endif

<table>
    <tr>
        <th>Kode Jaket</th>
        <td>{{ $jaket->kode_jaket }}</td>
    </tr>
    <tr>
        <th>Nama Jaket</th>
        <td>{{ $jaket->nama_jaket }}</td>
    </tr>
    <tr>
        <th>Kategori</th>
        <td>{{ $jaket->kategori }}</td>
    </tr>
    <tr>
        <th>Ukuran</th>
        <td>{{ $jaket->ukuran }}</td>
    </tr>
    <tr>
        <th>Warna</th>
        <td>{{ $jaket->warna }}</td>
    </tr>
    <tr>
        <th>Stok</th>
        <td>{{ $jaket->stok }}</td>
    </tr>
    <tr>
        <th>Harga</th>
        <td>Rp {{ number_format($jaket->harga, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <th>Deskripsi</th>
        <td>{{ $jaket->deskripsi }}</td>
    </tr>
</table>

<br>

<a href="{{ route('jaket.index') }}" class="btn btn-secondary">Kembali</a>
<a href="{{ route('jaket.edit', $jaket->id) }}" class="btn btn-warning">Edit</a>
@endsection