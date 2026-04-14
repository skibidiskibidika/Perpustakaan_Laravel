@extends('layouts.app')
@section('content')
<div class="card">
    <h2>Edit Penulis</h2><br>
    <form action="{{ route('penulis.update', $penulis->id_penulis) }}" method="POST">
        @csrf @method('PUT')
        <label>Nama Penulis</label>
        <input type="text" name="nama_penulis" value="{{ $penulis->nama_penulis }}" required>
        <label>No Telp</label>
        <input type="text" name="no_telp" value="{{ $penulis->no_telp }}">
        <button type="submit" class="btn btn-success">Update</button>
        <a href="/penulis" class="btn btn-primary">Batal</a>
    </form>
</div>
@endsection
