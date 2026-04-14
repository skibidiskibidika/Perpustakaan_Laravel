@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Edit Siswa</h2><br>
    <form action="{{ route('siswa.update', $siswa->id_siswa) }}" method="POST">
        @csrf @method('PUT')
        <label>NIS</label>
        <input type="text" name="nis" value="{{ $siswa->nis }}" required>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $siswa->nama }}" required>
        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ $siswa->kelas }}" required>
        <label>Alamat</label>
        <textarea name="alamat">{{ $siswa->alamat }}</textarea>
        <label>HP</label>
        <input type="text" name="hp" value="{{ $siswa->hp }}">
        <button type="submit" class="btn btn-success">Update</button>
        <a href="/siswa" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
