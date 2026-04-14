@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Edit Penerbit</h2><br>
    <form action="{{ route('penerbit.update', $penerbit->id_penerbit) }}" method="POST">
        @csrf @method('PUT')
        <label>Nama Penerbit</label>
        <input type="text" name="nama_penerbit" value="{{ $penerbit->nama_penerbit }}" required>
        <label>Alamat</label>
        <textarea name="alamat">{{ $penerbit->alamat }}</textarea>
        <label>Telp</label>
        <input type="text" name="telp" value="{{ $penerbit->telp }}">
        <button type="submit" class="btn btn-success">Update</button>
        <a href="/penerbit" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
