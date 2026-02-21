<?php 
include "config/koneksi.php"; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Sistem Pakar Diabetes</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* HERO */
        .hero {
            padding: 80px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 20px;
            color: #555;
            max-width: 720px;
            margin: 0 auto;
        }

        /* BUTTON AREA */
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn-primary-custom {
            background: #2563eb;
            color: #fff;
            padding: 18px 36px;
            font-size: 20px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
        }

        .btn-edukasi {
            background: #16a34a;
            color: #fff;
            padding: 18px 36px;
            font-size: 20px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
        }

        .btn-primary-custom:hover,
        .btn-edukasi:hover {
            opacity: .9;
            transform: translateY(-2px);
        }

        footer {
            margin-top: 60px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Sistem Pakar Diabetes Klinik Erni</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="auth/login.php">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Selamat Datang</h1>
    <p>
        Sistem ini membantu mengenali gejala Diabetes Mellitus,  
        memberikan edukasi kesehatan, serta membantu konsultasi awal
        secara mudah dan cepat.
    </p>

    <!-- TOMBOL UTAMA -->
    <div class="hero-buttons">
        <a href="auth/login.php" class="btn-primary-custom">
            🩺 Mulai Konsultasi
        </a>

        <a href="user/edukasi.php" class="btn-edukasi">
            📘 Edukasi Diabetes
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center text-muted py-4">
    <small>&copy; <?= date('Y'); ?> Sistem Pakar Diabetes. All rights reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
