@extends('layout')

@section('content')
<h2>Tambah Data Jaket</h2>

@if($errors->any())
    <div class="error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('jaket.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Kode Jaket</label>
    <input type="text" name="kode_jaket" value="{{ old('kode_jaket') }}" placeholder="Contoh: JKT001">

    <label>Nama Jaket</label>
    <input type="text" name="nama_jaket" value="{{ old('nama_jaket') }}" placeholder="Contoh: Jaket Hoodie Pria">

    <label>Kategori</label>
    <select name="kategori">
        <option value="">-- Pilih Kategori --</option>
        <option value="Hoodie">Hoodie</option>
        <option value="Bomber">Bomber</option>
        <option value="Denim">Denim</option>
        <option value="Kulit">Kulit</option>
        <option value="Varsity">Varsity</option>
    </select>

    <label>Ukuran</label>
    <select name="ukuran">
        <option value="">-- Pilih Ukuran --</option>
        <option value="S">S</option>
        <option value="M">M</option>
        <option value="L">L</option>
        <option value="XL">XL</option>
        <option value="XXL">XXL</option>
    </select>

    <label>Warna</label>
    <input type="text" name="warna" value="{{ old('warna') }}" placeholder="Contoh: Hitam">

    <label>Stok</label>
    <input type="number" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 20">

    <label>Harga</label>
    <input type="number" name="harga" value="{{ old('harga') }}" placeholder="Contoh: 250000">

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="4" placeholder="Masukkan deskripsi jaket">{{ old('deskripsi') }}</textarea>

    <label>Gambar</label>
    <input type="file" name="gambar">

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('jaket.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection