@extends('layouts.app')
@section('content')
<h2>Sistem Informasi Perpustakaan</h2>
<br>
<div style="display:flex; gap:20px;">
    <div style="background:white;padding:20px;border-radius:8px;border-left:5px solid #27ae60;flex:1;">
        <h3>Total Siswa</h3>
        <h1>{{ $totalSiswa }}</h1>
    </div>
    <div style="background:white;padding:20px;border-radius:8px;border-left:5px solid #2980b9;flex:1;">
        <h3>Total Buku</h3>
        <h1>{{ $totalBuku }}</h1>
    </div>
    <div style="background:white;padding:20px;border-radius:8px;border-left:5px solid #e74c3c;flex:1;">
        <h3>Total Petugas</h3>
        <h1>{{ $totalPetugas }}</h1>
    </div>
</div>
@endsection
