@extends('layouts.app')
@section('content')
<h2>Data Pinjam</h2><br>
@if(session('sukses'))
    <div class="alert-success">{{ session('sukses') }}</div>
@endif
<a href="{{ route('pinjam.create') }}" class="btn btn-primary">+ Tambah Pinjam</a>
<table>
    <tr><th>No</th><th>Siswa</th><th>Petugas</th><th>Waktu Pinjam</th><th>Buku</th></tr>
    @foreach($datapinjam as $i => $p)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $p->relasi_siswa->nama ?? '-' }}</td>
        <td>{{ $p->relasi_petugas->nama_petugas ?? '-' }}</td>
        <td>{{ $p->waktupinjam }}</td>
        <td>
            @foreach($p->relasi_pinjamdetail as $d)
                - {{ $d->relasi_buku->judul ?? '-' }}<br>
            @endforeach
        </td>
    </tr>
    @endforeach
</table>
@endsection
