@extends('layout')

@section('content')
<h2>Edit Data Jaket</h2>

@if($errors->any())
    <div class="error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('jaket.update', $jaket->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Kode Jaket</label>
    <input type="text" name="kode_jaket" value="{{ old('kode_jaket', $jaket->kode_jaket) }}">

    <label>Nama Jaket</label>
    <input type="text" name="nama_jaket" value="{{ old('nama_jaket', $jaket->nama_jaket) }}">

    <label>Kategori</label>
    <select name="kategori">
        <option value="">-- Pilih Kategori --</option>
        @foreach(['Hoodie', 'Bomber', 'Denim', 'Kulit', 'Varsity'] as $kategori)
            <option value="{{ $kategori }}" {{ $jaket->kategori == $kategori ? 'selected' : '' }}>
                {{ $kategori }}
            </option>
        @endforeach
    </select>

    <label>Ukuran</label>
    <select name="ukuran">
        <option value="">-- Pilih Ukuran --</option>
        @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $ukuran)
            <option value="{{ $ukuran }}" {{ $jaket->ukuran == $ukuran ? 'selected' : '' }}>
                {{ $ukuran }}
            </option>
        @endforeach
    </select>

    <label>Warna</label>
    <input type="text" name="warna" value="{{ old('warna', $jaket->warna) }}">

    <label>Stok</label>
    <input type="number" name="stok" value="{{ old('stok', $jaket->stok) }}">

    <label>Harga</label>
    <input type="number" name="harga" value="{{ old('harga', $jaket->harga) }}">

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4">{{ old('deskripsi', $jaket->deskripsi) }}</textarea>

    <label>Gambar Lama</label><br>
    @if($jaket->gambar)
        <img src="{{ asset('uploads/jaket/' . $jaket->gambar) }}" width="120">
    @else
        <p>Tidak ada gambar</p>
    @endif

    <br><br>

    <label>Ganti Gambar</label>
    <input type="file" name="gambar">

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('jaket.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection