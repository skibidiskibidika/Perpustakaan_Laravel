@extends('layouts.app')
@section('content')
<h2>Data Penerbit</h2><br>
@if(session('sukses'))
    <div class="alert-success">{{ session('sukses') }}</div>
@endif
<a href="{{ route('penerbit.create') }}" class="btn btn-primary">+ Tambah Penerbit</a>
<table>
    <tr><th>No</th><th>Nama Penerbit</th><th>Alamat</th><th>Telp</th><th>Aksi</th></tr>
    @foreach($datapenerbit as $i => $p)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $p->nama_penerbit }}</td>
        <td>{{ $p->alamat ?? '-' }}</td>
        <td>{{ $p->telp ?? '-' }}</td>
        <td>
            <a href="{{ route('penerbit.edit', $p->id_penerbit) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('penerbit.destroy', $p->id_penerbit) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
