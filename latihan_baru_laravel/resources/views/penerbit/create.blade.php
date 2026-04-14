@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Tambah Penerbit</h2><br>
    <form action="{{ route('penerbit.store') }}" method="POST">
        @csrf
        <label>Nama Penerbit</label>
        <input type="text" name="nama_penerbit" value="{{ old('nama_penerbit') }}" required>
        <label>Alamat</label>
        <textarea name="alamat">{{ old('alamat') }}</textarea>
        <label>Telp</label>
        <input type="text" name="telp" value="{{ old('telp') }}">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/penerbit" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
