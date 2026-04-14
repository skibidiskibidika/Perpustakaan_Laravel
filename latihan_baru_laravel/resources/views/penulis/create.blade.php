@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Tambah Penulis</h2><br>
    <form action="{{ route('penulis.store') }}" method="POST">
        @csrf
        <label>Nama Penulis</label>
        <input type="text" name="nama_penulis" value="{{ old('nama_penulis') }}" required>
        <label>No Telp</label>
        <input type="text" name="no_telp" value="{{ old('no_telp') }}">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/penulis" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
