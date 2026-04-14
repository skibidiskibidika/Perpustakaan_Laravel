@extends('layouts.app')
@section('content')
<h2>Data Siswa</h2><br>
@if(session('sukses'))
    <div class="alert-success">{{ session('sukses') }}</div>
@endif
<a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
<table>
    <tr><th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Alamat</th><th>HP</th><th>Aksi</th></tr>
    @foreach($datasiswa as $i => $s)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->kelas }}</td>
        <td>{{ $s->alamat ?? '-' }}</td>
        <td>{{ $s->hp ?? '-' }}</td>
        <td>
            <a href="{{ route('siswa.edit', $s->id_siswa) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('siswa.destroy', $s->id_siswa) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
