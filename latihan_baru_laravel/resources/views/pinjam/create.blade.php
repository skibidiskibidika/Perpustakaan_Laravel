@extends('layouts.app')
@section('content')
<div class="card" style="max-width:600px">
    <h2>Tambah Pinjam</h2><br>
    <form action="{{ route('pinjam.store') }}" method="POST">
        @csrf
        <label>Siswa</label>
        <select name="idsiswa" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach($siswa as $s)
                <option value="{{ $s->id_siswa }}">{{ $s->nama }}</option>
            @endforeach
        </select>
        <label>Petugas</label>
        <select name="idpetugas" required>
            <option value="">-- Pilih Petugas --</option>
            @foreach($petugas as $p)
                <option value="{{ $p->id_petugas }}">{{ $p->nama_petugas }}</option>
            @endforeach
        </select>
        <label>Pilih Buku</label>
        @foreach($buku as $b)
            <div>
                <input type="checkbox" name="buku_id[]" value="{{ $b->id_buku }}">
                {{ $b->judul }} (Stok: {{ $b->stok }})
            </div>
        @endforeach
        <br>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/pinjam" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
