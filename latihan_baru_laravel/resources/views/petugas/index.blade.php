@extends('layouts.app')
@section('content')
<h2>Data Petugas</h2><br>
@if(session('sukses'))
    <div class="alert-success">{{ session('sukses') }}</div>
@endif
<a href="{{ route('petugas.create') }}" class="btn btn-primary">+ Tambah Petugas</a>
<table>
    <tr><th>No</th><th>Nama</th><th>Username</th><th>Level</th></tr>
    @foreach($datapetugas as $i => $p)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $p->nama_petugas }}</td>
        <td>{{ $p->username }}</td>
        <td>{{ $p->level }}</td>
    </tr>
    @endforeach
</table>
@endsection
