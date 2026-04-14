@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Edit Buku</h2><br>
    <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST">
        @csrf @method('PUT')
        <label>Kode Buku</label>
        <input type="text" name="kodebuku" value="{{ $buku->kodebuku }}" required>
        <label>Judul</label>
        <input type="text" name="judul" value="{{ $buku->judul }}" required>
        <label>Stok</label>
        <input type="number" name="stok" value="{{ $buku->stok }}" required>
        <label>Penulis</label>
        <select name="id_penulis" required>
            @foreach($penulis as $p)
                <option value="{{ $p->id_penulis }}" {{ $buku->id_penulis == $p->id_penulis ? 'selected' : '' }}>{{ $p->nama_penulis }}</option>
            @endforeach
        </select>
        <label>Penerbit</label>
        <select name="id_penerbit" required>
            @foreach($penerbit as $p)
                <option value="{{ $p->id_penerbit }}" {{ $buku->id_penerbit == $p->id_penerbit ? 'selected' : '' }}>{{ $p->nama_penerbit }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="/buku" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
