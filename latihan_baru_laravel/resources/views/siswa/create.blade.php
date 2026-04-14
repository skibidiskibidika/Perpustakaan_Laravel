@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Tambah Siswa</h2><br>
    @if($errors->any())
        @foreach($errors->all() as $e)<div class="alert-danger">{{ $e }}</div>@endforeach
    @endif
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <label>NIS</label>
        <input type="text" name="nis" value="{{ old('nis') }}" required>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>
        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ old('kelas') }}" required>
        <label>Alamat</label>
        <textarea name="alamat">{{ old('alamat') }}</textarea>
        <label>HP</label>
        <input type="text" name="hp" value="{{ old('hp') }}">
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="/siswa" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
