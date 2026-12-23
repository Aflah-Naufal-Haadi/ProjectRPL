<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['daftar_konfirmasi'])) {
    $_SESSION['daftar_konfirmasi'] = [];
}

// Jika user klik "Ganti metode pembayaran" -> kembalikan ke kotak pembayaran
if (isset($_GET['batal'])) {
    $idx = (int) $_GET['batal'];
    if (isset($_SESSION['daftar_konfirmasi'][$idx]) && $_SESSION['daftar_konfirmasi'][$idx]['status'] === 'menunggu') {
        $trx = $_SESSION['daftar_konfirmasi'][$idx];
        unset($trx['metode'], $trx['status']);
        $_SESSION['daftar_pembayaran'][] = $trx;
        array_splice($_SESSION['daftar_konfirmasi'], $idx, 1);
    }
    header("Location: pembayaran.php");
    exit;
}

// Jika user klik tombol "Konfirmasi Pembayaran Diterima" (khusus QRIS / Transfer)
if (isset($_POST['konfirmasi_diterima'])) {
    $idx = (int) $_POST['index_trx'];
    if (isset($_SESSION['daftar_konfirmasi'][$idx]) && $_SESSION['daftar_konfirmasi'][$idx]['status'] === 'menunggu') {
        $trx            = $_SESSION['daftar_konfirmasi'][$idx];
        $tanggal        = date('Y-m-d', strtotime($trx['tanggal']));
        $kanal          = !empty($trx['kanal_penjualan']) ? mysqli_real_escape_string($conn, $trx['kanal_penjualan']) : 'Onsite';
        $metode         = $trx['metode'];
        $detail_pesanan = mysqli_real_escape_string($conn, $trx['nama_produk'] . ' (x' . $trx['jumlah'] . ') - ' . $metode);
        $total_nominal  = (float) $trx['total'];
        $id_pengguna    = (int) $_SESSION['id_pengguna'];

        mysqli_query($conn, "INSERT INTO penjualan (tanggal, kanal_penjualan, detail_pesanan, total_nominal, id_pengguna) 
                             VALUES ('$tanggal', '$kanal', '$detail_pesanan', '$total_nominal', '$id_pengguna')");

        $_SESSION['daftar_konfirmasi'][$idx]['status'] = 'lunas';
    }
    header("Location: konfirmasi.php");
    exit;
}

$daftar_konfirmasi = $_SESSION['daftar_konfirmasi'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi - Udukku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .header-top { display: flex; justify-content: space-between; align-items: center; }
        .header-brand-left { display: flex; flex-direction: column; gap: 6px; }
        .header-logo-row { display: flex; align-items: center; gap: 10px; }
        .header-profile-btn { color: white; text-decoration: none; display: flex; align-items: center; padding: 6px; }
        .link-kembali {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #166534;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .link-kembali:hover {
            text-decoration: underline;
        }
        .order-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px solid #f3f4f6;
            margin-bottom: 10px;
        }
        .order-name { font-size: 0.92rem; font-weight: 700; color: #111827; margin-bottom: 2px; }
        .order-date { font-size: 0.75rem; color: #6b7280; }
        .order-price { font-size: 0.95rem; font-weight: 800; color: #166534; }
        .check-circle {
            width: 52px; height: 52px; border-radius: 50%;
            background: #22c55e; color: white;
            font-size: 1.8rem; font-weight: bold;
            display: flex; align-items: center; justify-content: center;
            margin: 6px auto 8px auto;
        }
        .pending-circle {
            width: 52px; height: 52px; border-radius: 50%;
            background: #fef3c7; color: #b45309;
            font-size: 1.6rem; font-weight: bold;
            display: flex; align-items: center; justify-content: center;
            margin: 6px auto 8px auto;
        }
        .status-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-top: 1px solid #f3f4f6; margin-top: 12px;
            font-size: 0.85rem;
        }
        .btn-lihat-rekap {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            margin-top: 4px;
        }
        .btn-konfirmasi {
            background-color: #166534;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            margin-top: 8px;
        }
        .btn-batal {
            display: block;
            text-align: center;
            font-size: 0.8rem;
            color: #991b1b;
            text-decoration: none;
            margin-top: 10px;
            font-weight: 600;
        }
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
        <a href="pembayaran.php" class="link-kembali">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Pembayaran</span>
        </a>

        <h2 style="font-size: 1.3rem; font-weight: 800; color: #111827; margin-bottom: 2px;">Konfirmasi</h2>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 14px;">Periksa status transaksi</p>

        <?php if (!empty($daftar_konfirmasi)): ?>
            <?php foreach ($daftar_konfirmasi as $idx => $trx): ?>
                <div class="card" style="margin-bottom: 14px;">
                    <div class="order-detail-row">
                        <div>
                            <div class="order-name">
                                <?= htmlspecialchars($trx['nama_produk']); ?> (x<?= (int)$trx['jumlah']; ?>) - <?= htmlspecialchars($trx['metode']); ?>
                            </div>
                            <div class="order-date">
                                <?= date('d M Y', strtotime($trx['tanggal'])); ?>
                                <?= !empty($trx['kanal_penjualan']) ? ' • ' . htmlspecialchars($trx['kanal_penjualan']) : ''; ?>
                            </div>
                        </div>
                        <div class="order-price">
                            Rp <?= number_format((int)$trx['total'], 0, ',', '.'); ?>
                        </div>
                    </div>

                    <?php if ($trx['status'] === 'menunggu'): ?>
                        <div style="text-align: center;">
                            <div class="pending-circle">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                            <div style="font-size: 1rem; font-weight: 700; color: #92400e;">Menunggu konfirmasi</div>
                            <p style="font-size: 0.78rem; color: #6b7280; margin: 4px 0 0 0;">
                                Pastikan dana <strong><?= htmlspecialchars($trx['metode']); ?></strong> sudah masuk sebelum konfirmasi.
                            </p>
                        </div>

                        <div class="status-row">
                            <span style="color: #6b7280;">Status</span>
                            <strong style="color: #b45309;">Belum terkonfirmasi</strong>
                        </div>

                        <form action="" method="POST">
                            <input type="hidden" name="index_trx" value="<?= $idx; ?>">
                            <button type="submit" name="konfirmasi_diterima" class="btn-konfirmasi">
                                Konfirmasi Pembayaran Diterima
                            </button>
                        </form>
                        <a href="konfirmasi.php?batal=<?= $idx; ?>" class="btn-batal">Ganti metode pembayaran</a>

                    <?php else: ?>
                        <div style="text-align: center;">
                            <div class="check-circle">✓</div>
                            <div style="font-size: 1rem; font-weight: 700; color: #111827;">Pembayaran berhasil</div>
                        </div>

                        <div class="status-row">
                            <span style="color: #6b7280;">Status</span>
                            <strong style="color: #111827;">Lunas</strong>
                        </div>

                        <a href="rekap.php" class="btn-lihat-rekap">Lihat rekap</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card">
                <p style="font-size: 0.85rem; color: #6b7280; margin: 0 0 10px 0;">
                    Tidak ada transaksi yang perlu dikonfirmasi saat ini.
                </p>
                <a href="rekap.php" class="btn-lihat-rekap">Lihat rekap</a>
            </div>
        <?php endif; ?>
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