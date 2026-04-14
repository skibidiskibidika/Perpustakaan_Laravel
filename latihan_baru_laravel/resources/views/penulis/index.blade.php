@extends('layouts.app')
@section('content')
<h2>Data Penulis</h2><br>
@if(session('sukses'))
    <div class="alert-success">{{ session('sukses') }}</div>
@endif
<a href="{{ route('penulis.create') }}" class="btn btn-primary">+ Tambah Penulis</a>
<table>
    <tr><th>No</th><th>Nama Penulis</th><th>No Telp</th><th>Aksi</th></tr>
    @foreach($penulis as $i => $p)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $p->nama_penulis }}</td>
        <td>{{ $p->no_telp ?? '-' }}</td>
        <td>
            <a href="{{ route('penulis.edit', $p->id_penulis) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('penulis.destroy', $p->id_penulis) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
