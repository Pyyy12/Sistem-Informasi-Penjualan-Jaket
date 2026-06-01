@extends('layout')

@section('content')
<h2>Data Penjualan Jaket</h2>

@if(session('success'))
    <div class="alert">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('jaket.create') }}" class="btn btn-primary">+ Tambah Jaket</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Kode</th>
            <th>Nama Jaket</th>
            <th>Kategori</th>
            <th>Ukuran</th>
            <th>Warna</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($jakets as $jaket)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($jaket->gambar)
                        <img src="{{ asset('uploads/jaket/' . $jaket->gambar) }}" width="70">
                    @else
                        Tidak ada
                    @endif
                </td>
                <td>{{ $jaket->kode_jaket }}</td>
                <td>{{ $jaket->nama_jaket }}</td>
                <td>{{ $jaket->kategori }}</td>
                <td>{{ $jaket->ukuran }}</td>
                <td>{{ $jaket->warna }}</td>
                <td>{{ $jaket->stok }}</td>
                <td>Rp {{ number_format($jaket->harga, 0, ',', '.') }}</td>
                <td>
                    <div class="action">
                        <a href="{{ route('jaket.show', $jaket->id) }}" class="btn btn-success">Detail</a>
                        <a href="{{ route('jaket.edit', $jaket->id) }}" class="btn btn-warning">Edit</a>

                        <form action="{{ route('jaket.destroy', $jaket->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align:center;">Data jaket belum tersedia.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection