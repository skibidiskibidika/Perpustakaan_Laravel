@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Tambah Petugas</h2><br>
    <form action="{{ route('petugas.store') }}" method="POST">
        @csrf
        <label>Nama Petugas</label>
        <input type="text" name="nama_petugas" value="{{ old('nama_petugas') }}" required>
        <label>Username</label>
        <input type="text" name="username" value="{{ old('username') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <label>Level</label>
        <select name="level">
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
        </select>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/petugas" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
