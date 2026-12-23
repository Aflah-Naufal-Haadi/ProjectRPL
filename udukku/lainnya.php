<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Lainnya - Udukku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-brand-left {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .header-logo-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header-profile-btn {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            border-radius: 50%;
        }
        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
        }
        .menu-row-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .menu-row-card:hover {
            opacity: 0.85;
        }
        .menu-row-title {
            font-size: 1rem;
            font-weight: 700;
            color: #111827;
        }
        .btn-buka {
            background-color: #dcfce7;
            color: #166534;
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .btn-keluar-full {
            display: block;
            width: 100%;
            text-align: center;
            background-color: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 700;
            transition: opacity 0.2s;
        }
        .btn-keluar-full:hover {
            opacity: 0.85;
        }
        .bottom-nav a {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            font-size: 0.72rem;
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <!-- Header Hijau -->
    <div class="header-top">
        <div class="header-brand-left">
            <div class="header-logo-row">
                <img src="assets/Logo Udukku.jpeg" alt="Logo Udukku" class="header-logo">
                <h1 style="margin:0; font-size:1.3rem;">Udukku</h1>
            </div>
            <p style="margin:0; font-size:0.75rem; opacity:0.9;">Manajemen Usaha Lebih Mudah</p>
        </div>
        <a href="lainnya.php" class="header-profile-btn" title="Profil / Lainnya">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
            </svg>
        </a>
    </div>

    <div class="container">
        <h2 style="font-size: 1.35rem; font-weight: 800; color: #111827; margin-bottom: 2px;">Menu Lainnya</h2>
        <p style="font-size: 0.82rem; color: #4b5563; margin-bottom: 16px;">Pilih fitur Udukku</p>

        <!-- Daftar Kartu Menu -->
        <div class="menu-list">
            <a href="penjualan.php" class="menu-row-card">
                <span class="menu-row-title">Penjualan</span>
                <span class="btn-buka">Buka</span>
            </a>

            <a href="pembayaran.php" class="menu-row-card">
                <span class="menu-row-title">Pembayaran</span>
                <span class="btn-buka">Buka</span>
            </a>

            <a href="konfirmasi.php" class="menu-row-card">
                <span class="menu-row-title">Konfirmasi</span>
                <span class="btn-buka">Buka</span>
            </a>

            <a href="rekap.php" class="menu-row-card">
                <span class="menu-row-title">Rekap Penjualan</span>
                <span class="btn-buka">Buka</span>
            </a>

            <a href="dashboard.php" class="menu-row-card">
                <span class="menu-row-title">Dashboard</span>
                <span class="btn-buka">Buka</span>
            </a>
        </div>

        <!-- Tombol Keluar Panjang -->
        <a href="logout.php" class="btn-keluar-full" onclick="return confirm('Yakin ingin keluar dari Udukku?')">
            Keluar
        </a>
    </div>

    <!-- Bottom Nav -->
    <div class="bottom-nav">
        <a href="dashboard.php">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            <span>Beranda</span>
        </a>
        <a href="stok.php">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            <span>Stok</span>
        </a>
        <a href="checklist.php">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 11l3 3L22 4"></path>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
            </svg>
            <span>Checklist</span>
        </a>
        <a href="lainnya.php" class="active">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
            <span>Lainnya</span>
        </a>
    </div>
</div>

<script src="app.js"></script>
</body>
</html>