<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .navbar { background: #2c3e50; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .navbar a:hover { color: #f39c12; }
        .brand { font-size: 20px; font-weight: bold; }
        .container { padding: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        tr:hover { background: #f9f9f9; }
        .btn { padding: 8px 15px; border-radius: 5px; text-decoration: none; display: inline-block; margin-bottom: 15px; }
        .btn-primary { background: #2c3e50; color: white; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-success { background: #27ae60; color: white; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; }
        label { font-weight: bold; }
        .card { background: white; padding: 25px; border-radius: 8px; max-width: 500px; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-danger { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 5px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/home" class="brand"> Perpustakaan</a>
        <div>
            <a href="/home">Home</a>
            <a href="/siswa">Siswa</a>
            <a href="/buku">Buku</a>
            <a href="/penulis">Penulis</a>
            <a href="/penerbit">Penerbit</a>
            <a href="/petugas">Petugas</a>
            <a href="/pinjam">Pinjam</a>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
