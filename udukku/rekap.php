<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

// Hitung total pendapatan & jumlah transaksi
$q_summary = mysqli_query($conn, "SELECT COUNT(*) AS jml, COALESCE(SUM(total_nominal), 0) AS total FROM penjualan");
$summary   = $q_summary ? mysqli_fetch_assoc($q_summary) : ['jml' => 0, 'total' => 0];

// Ambil riwayat penjualan
$riwayat = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id_penjualan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Penjualan - Udukku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .header-top { display: flex; justify-content: space-between; align-items: center; }
        .header-brand-left { display: flex; flex-direction: column; gap: 6px; }
        .header-logo-row { display: flex; align-items: center; gap: 10px; }
        .header-profile-btn { color: white; text-decoration: none; display: flex; align-items: center; padding: 6px; }
        .riwayat-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-bottom: 1px solid #f3f4f6; font-size: 0.86rem;
        }
        .riwayat-item:last-child { border-bottom: none; }
        .bottom-nav a { display: flex; flex-direction: column; align-items: center; gap: 4px; font-size: 0.72rem; }
    </style>
</head>
<body>

<div class="app-wrapper">
    <div class="header-top">
        <div class="header-brand-left">
            <div class="header-logo-row">
                <img src="assets/Logo Udukku.jpeg" alt="Logo Udukku" class="header-logo">
                <h1 style="margin:0; font-size:1.3rem;">Udukku</h1>
            </div>
            <p style="margin:0; font-size:0.75rem; opacity:0.9;">Manajemen Usaha Lebih Mudah</p>
        </div>
        <a href="lainnya.php" class="header-profile-btn">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
        </a>
    </div>

    <div class="container">
        <h2 style="font-size: 1.3rem; font-weight: 800; color: #111827; margin-bottom: 2px;">Rekap penjualan</h2>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 14px;">Ringkasan transaksi usaha</p>

        <div class="card" style="margin-bottom: 16px;">
            <p style="font-size: 0.8rem; color: #9ca3af; margin: 0 0 4px 0;">Total pendapatan</p>
            <div style="font-size: 1.45rem; font-weight: 800; color: #111827; margin-bottom: 4px;">
                Rp <?= number_format((float)$summary['total'], 0, ',', '.'); ?>
            </div>
            <p style="font-size: 0.78rem; color: #9ca3af; margin: 0;">
                <?= (int)$summary['jml']; ?> transaksi tercatat
            </p>
        </div>

        <h3 style="font-size: 0.92rem; color: #111827; margin-bottom: 8px;">Riwayat penjualan</h3>
        <div class="card">
            <?php if ($riwayat && mysqli_num_rows($riwayat) > 0): ?>
                <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                    <div class="riwayat-item">
                        <div>
                            <div style="font-weight:600; color:#111827;"><?= htmlspecialchars($r['detail_pesanan']); ?></div>
                            <div style="font-size:0.75rem; color:#6b7280;">
                                <?= date('d M Y', strtotime($r['tanggal'])); ?>
                                <?= !empty($r['kanal_penjualan']) ? ' • ' . htmlspecialchars($r['kanal_penjualan']) : ''; ?>
                            </div>
                        </div>
                        <strong style="color:#166534;">Rp <?= number_format((float)$r['total_nominal'], 0, ',', '.'); ?></strong>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="font-size: 0.84rem; color: #9ca3af; margin: 0;">Tidak ada riwayat</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="bottom-nav">
        <a href="dashboard.php"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg><span>Beranda</span></a>
        <a href="stok.php"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg><span>Stok</span></a>
        <a href="checklist.php"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg><span>Checklist</span></a>
        <a href="lainnya.php" class="active"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg><span>Lainnya</span></a>
    </div>
</div>
<script src="app.js"></script>
</body>
</html>