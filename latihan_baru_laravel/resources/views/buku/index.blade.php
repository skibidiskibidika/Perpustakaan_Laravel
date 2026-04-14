@extends('layouts.app')
@section('content')
<h2>Data Buku</h2><br>
@if(session('sukses'))
    <div class="alert-success">{{ session('sukses') }}</div>
@endif
<a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
<table>
    <tr><th>No</th><th>Kode</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Stok</th><th>Aksi</th></tr>
    @foreach($buku as $i => $b)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $b->kodebuku }}</td>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->penulis->nama_penulis ?? '-' }}</td>
        <td>{{ $b->penerbit->nama_penerbit ?? '-' }}</td>
        <td>{{ $b->stok }}</td>
        <td>
            <a href="{{ route('buku.edit', $b->id_buku) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('buku.destroy', $b->id_buku) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
