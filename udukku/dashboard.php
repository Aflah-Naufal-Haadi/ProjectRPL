<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
$nama_user   = isset($_SESSION['nama']) ? $_SESSION['nama'] : (isset($_SESSION['nama_pengguna']) ? $_SESSION['nama_pengguna'] : 'Pengguna');

// 1. Total jenis stok dari tabel bahan_baku
$q_total_stok = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bahan_baku");
$total_stok   = $q_total_stok ? (int) mysqli_fetch_assoc($q_total_stok)['total'] : 0;

// 2. Total transaksi HARI INI dari tabel penjualan (kolom tanggal)
$hari_ini = date('Y-m-d');
$q_transaksi = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penjualan WHERE DATE(tanggal) = '$hari_ini'");
$total_transaksi = $q_transaksi ? (int) mysqli_fetch_assoc($q_transaksi)['total'] : 0;

// 3. Ambil 3 data stok terbaru untuk kartu Ringkasan Stok
$ringkasan_stok = mysqli_query($conn, "SELECT * FROM bahan_baku ORDER BY id_bahan DESC LIMIT 3");

// 4. Ambil 3 item checklist HARI INI untuk kartu Ringkasan Checklist
$ringkasan_checklist = mysqli_query($conn, "
    SELECT ic.nama_item, ic.jumlah_dibutuhkan, ic.sudah_dibeli
    FROM item_checklist ic
    JOIN checklist_belanja cb ON ic.id_checklist = cb.id_checklist
    WHERE cb.tanggal = '$hari_ini'
    ORDER BY ic.sudah_dibeli ASC, ic.id_item DESC
    LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Udukku</title>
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
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }
        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }
        .stat-label {
            font-size: 0.76rem;
            color: #9ca3af;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }
        .stat-sub {
            font-size: 0.76rem;
            color: #9ca3af;
        }
        .ringkasan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .ringkasan-header h3 {
            font-size: 0.95rem;
            color: #111827;
        }
        .btn-lihat-semua {
            background-color: #dcfce7;
            color: #166534;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
        }
        .ringkasan-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.88rem;
        }
        .ringkasan-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .ringkasan-item .nama {
            color: #374151;
            font-weight: 500;
        }
        .ringkasan-item .jumlah {
            color: #111827;
            font-weight: 700;
        }
        .akses-cepat-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 10px;
        }
        .quick-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 16px;
        }
        .quick-btn {
            background-color: #dcfce7;
            color: #166534;
            padding: 13px 10px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: opacity 0.2s;
        }
        .quick-btn:hover {
            opacity: 0.88;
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
        <!-- Sapaan -->
        <h2 style="font-size: 1.35rem; font-weight: 800; color: #111827; margin-bottom: 2px;">
            Halo, <?= htmlspecialchars($nama_user); ?>!
        </h2>
        <p style="font-size: 0.82rem; color: #4b5563; margin-bottom: 16px;">
            Berikut ringkasan usaha hari ini
        </p>

        <!-- 2 Kartu Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total jenis stok</div>
                <div class="stat-value"><?= $total_stok; ?></div>
                <div class="stat-sub">Jenis barang</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Transaksi</div>
                <div class="stat-value"><?= $total_transaksi; ?></div>
                <div class="stat-sub">Total penjualan</div>
            </div>
        </div>

        <!-- Ringkasan Stok -->
        <div class="card" style="margin-bottom: 16px;">
            <div class="ringkasan-header">
                <h3>Ringkasan Stok</h3>
                <a href="stok.php" class="btn-lihat-semua">Lihat semua</a>
            </div>

            <?php if ($total_stok > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($ringkasan_stok)): ?>
                    <div class="ringkasan-item">
                        <span class="nama"><?= htmlspecialchars($row['nama_bahan']); ?></span>
                        <span class="jumlah"><?= (int)$row['jumlah_stok']; ?> <?= htmlspecialchars($row['satuan']); ?></span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="font-size: 0.84rem; color: #6b7280; padding: 6px 0;">Belum ada data stok.</p>
            <?php endif; ?>
        </div>

        <!-- Ringkasan Checklist -->
        <div class="card" style="margin-bottom: 16px;">
            <div class="ringkasan-header">
                <h3>Ringkasan Checklist</h3>
                <a href="checklist.php" class="btn-lihat-semua">Lihat semua</a>
            </div>

            <?php if ($ringkasan_checklist && mysqli_num_rows($ringkasan_checklist) > 0): ?>
                <?php while ($cl = mysqli_fetch_assoc($ringkasan_checklist)): ?>
                    <div class="ringkasan-item">
                        <span class="nama" style="<?= $cl['sudah_dibeli'] ? 'text-decoration: line-through; color: #9ca3af;' : ''; ?>">
                            <?= htmlspecialchars($cl['nama_item']); ?> (<?= (int)$cl['jumlah_dibutuhkan']; ?>)
                        </span>
                        <span class="jumlah" style="color: <?= $cl['sudah_dibeli'] ? '#166534' : '#d97706'; ?>;">
                            <?= $cl['sudah_dibeli'] ? 'Sudah' : 'Belum'; ?>
                        </span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="font-size: 0.84rem; color: #6b7280; padding: 6px 0;">Belum ada daftar belanja hari ini.</p>
            <?php endif; ?>
        </div>

        <!-- Akses Cepat -->
        <div class="akses-cepat-title">Akses Cepat</div>
        <div class="quick-grid">
            <a href="penjualan.php" class="quick-btn">
                + Penjualan
            </a>
            <a href="konfirmasi.php" class="quick-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4"></path>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
                Konfirmasi
            </a>
            <a href="pembayaran.php" class="quick-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                    <line x1="2" y1="10" x2="22" y2="10"></line>
                </svg>
                Pembayaran
            </a>
            <a href="rekap.php" class="quick-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
                Rekap
            </a>
        </div>
    </div>

    <!-- Bottom Nav -->
    <div class="bottom-nav">
        <a href="dashboard.php" class="active">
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
        <a href="lainnya.php">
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