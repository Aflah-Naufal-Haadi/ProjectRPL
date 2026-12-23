<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['daftar_pembayaran'])) {
    $_SESSION['daftar_pembayaran'] = [];
}
if (!isset($_SESSION['daftar_konfirmasi'])) {
    $_SESSION['daftar_konfirmasi'] = [];
}

// Proses salah satu kotak pembayaran berdasarkan index
if (isset($_POST['proses_pembayaran'])) {
    $idx    = (int) $_POST['index_trx'];
    $metode = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);

    if (isset($_SESSION['daftar_pembayaran'][$idx])) {
        $trx = $_SESSION['daftar_pembayaran'][$idx];
        $trx['metode'] = $metode;
        $kanal = !empty($trx['kanal_penjualan']) ? mysqli_real_escape_string($conn, $trx['kanal_penjualan']) : 'Onsite';
        $trx['kanal_penjualan'] = $kanal;

        if ($metode === 'Tunai') {
            // TUNAI -> Langsung simpan ke database & status Lunas
            $tanggal        = date('Y-m-d', strtotime($trx['tanggal']));
            $detail_pesanan = mysqli_real_escape_string($conn, $trx['nama_produk'] . ' (x' . $trx['jumlah'] . ') - ' . $metode);
            $total_nominal  = (float) $trx['total'];
            $id_pengguna    = (int) $_SESSION['id_pengguna'];

            mysqli_query($conn, "INSERT INTO penjualan (tanggal, kanal_penjualan, detail_pesanan, total_nominal, id_pengguna) 
                                 VALUES ('$tanggal', '$kanal', '$detail_pesanan', '$total_nominal', '$id_pengguna')");

            $trx['status'] = 'lunas';
        } else {
            // QRIS / TRANSFER -> Tahan dulu, tunggu konfirmasi manual
            $trx['status'] = 'menunggu';
        }

        // Hapus dari antrean pembayaran
        array_splice($_SESSION['daftar_pembayaran'], $idx, 1);

        // Tambahkan sebagai kotak baru di daftar konfirmasi (paling atas / terbaru)
        array_unshift($_SESSION['daftar_konfirmasi'], $trx);

        header("Location: konfirmasi.php");
        exit;
    }
}

$daftar = $_SESSION['daftar_pembayaran'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Udukku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .header-top { display: flex; justify-content: space-between; align-items: center; }
        .header-brand-left { display: flex; flex-direction: column; gap: 6px; }
        .header-logo-row { display: flex; align-items: center; gap: 10px; }
        .header-profile-btn { color: white; text-decoration: none; display: flex; align-items: center; padding: 6px; }
        .link-nav-hijau {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #166534;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .link-nav-hijau:hover {
            text-decoration: underline;
        }
        .badge-kanal {
            display: inline-block;
            background-color: #dcfce7;
            color: #166534;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            margin-left: 6px;
        }
        .btn-proses-sm {
            background-color: #166534;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
            text-decoration: none;
            display: inline-block;
        }
        .empty-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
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
        <a href="penjualan.php" class="link-nav-hijau" style="margin-bottom: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Penjualan</span>
        </a>

        <h2 style="font-size: 1.3rem; font-weight: 800; color: #111827; margin-bottom: 2px;">Pembayaran</h2>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 14px;">Selesaikan pembayaran transaksi</p>

        <?php if (!empty($daftar)): ?>
            <?php foreach ($daftar as $index => $trx): ?>
                <div class="card" style="margin-bottom: 14px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                        <p style="font-size: 0.8rem; color: #6b7280; margin: 0;">
                            <?= htmlspecialchars($trx['nama_produk']); ?> (x<?= (int)$trx['jumlah']; ?>)
                        </p>
                        <span class="badge-kanal">
                            <?= htmlspecialchars($trx['kanal_penjualan'] ?? 'Onsite'); ?>
                        </span>
                    </div>
                    <p style="font-size: 0.8rem; color: #9ca3af; margin: 0 0 4px 0;">Total pembayaran</p>
                    <div style="font-size: 1.4rem; font-weight: 800; color: #111827; margin-bottom: 14px;">
                        Rp <?= number_format((int)$trx['total'], 0, ',', '.'); ?>
                    </div>

                    <form action="" method="POST">
                        <input type="hidden" name="index_trx" value="<?= $index; ?>">
                        <div class="form-group">
                            <label>Metode pembayaran</label>
                            <select name="metode_pembayaran" required>
                                <option value="Tunai">Tunai</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer">Transfer</option>
                            </select>
                        </div>

                        <button type="submit" name="proses_pembayaran" class="btn-proses-sm">Proses pembayaran</button>
                    </form>
                </div>
            <?php endforeach; ?>

            <div style="margin-top: 6px; text-align: right;">
                <a href="konfirmasi.php" class="link-nav-hijau">
                    <span>Lihat Konfirmasi</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        <?php else: ?>
            <div class="card">
                <p style="font-size: 0.85rem; color: #6b7280; margin: 0 0 12px 0;">
                    Belum ada transaksi yang menunggu pembayaran.
                </p>
                <div class="empty-actions">
                    <a href="penjualan.php" class="btn-proses-sm" style="margin-top: 0;">Catat Penjualan Dulu</a>
                    <a href="konfirmasi.php" class="link-nav-hijau">
                        <span>Lihat Konfirmasi</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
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