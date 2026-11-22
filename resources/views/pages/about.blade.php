@extends('layouts.master')
@section('content')
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About - Belajar Laravel 12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Belajar Laravel 12</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <h1>Selamat Datang di Halaman About</h1>
        <hr>
        <div class="card" style="width: 20rem;">
            <div class="card-body">
                <h5 class="card-title">Data Diri</h5>
                <p class="card-text">
                    <strong>Nama:</strong> {{ $nama }} <br>
                    <strong>Kelas:</strong> {{ $kelas }} <br>
                    <strong>NIM:</strong> {{ $nim }}
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>