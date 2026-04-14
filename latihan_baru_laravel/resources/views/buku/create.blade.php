@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Tambah Buku</h2><br>
    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <label>Kode Buku</label>
        <input type="text" name="kodebuku" value="{{ old('kodebuku') }}" required>
        <label>Judul</label>
        <input type="text" name="judul" value="{{ old('judul') }}" required>
        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', 0) }}" required>
        <label>Penulis</label>
        <select name="id_penulis" required>
            <option value="">-- Pilih Penulis --</option>
            @foreach($penulis as $p)
                <option value="{{ $p->id_penulis }}">{{ $p->nama_penulis }}</option>
            @endforeach
        </select>
        <label>Penerbit</label>
        <select name="id_penerbit" required>
            <option value="">-- Pilih Penerbit --</option>
            @foreach($penerbit as $p)
                <option value="{{ $p->id_penerbit }}">{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/buku" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
