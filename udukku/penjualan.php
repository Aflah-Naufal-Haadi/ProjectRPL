<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan_transaksi'])) {
    $nama_produk     = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $jumlah          = (int) $_POST['jumlah'];
    $harga_satuan    = (int) $_POST['harga_satuan'];
    $kanal_penjualan = mysqli_real_escape_string($conn, trim($_POST['kanal_penjualan'] ?? 'Onsite'));
    $total           = $jumlah * $harga_satuan;
    $tanggal         = date('Y-m-d');

    if (!isset($_SESSION['daftar_pembayaran'])) {
        $_SESSION['daftar_pembayaran'] = [];
    }

    // Tambahkan sebagai kotak baru (TIDAK menimpa yang lama)
    $_SESSION['daftar_pembayaran'][] = [
        'id_temp'         => uniqid('trx_'),
        'nama_produk'     => $nama_produk,
        'jumlah'          => $jumlah,
        'harga_satuan'    => $harga_satuan,
        'kanal_penjualan' => $kanal_penjualan,
        'total'           => $total,
        'tanggal'         => $tanggal,
    ];

    header("Location: pembayaran.php");
    exit;
}

// Ambil transaksi terakhir dari database
$q_terakhir = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id_penjualan DESC LIMIT 1");
$terakhir   = $q_terakhir ? mysqli_fetch_assoc($q_terakhir) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan - Udukku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .header-top { display: flex; justify-content: space-between; align-items: center; }
        .header-brand-left { display: flex; flex-direction: column; gap: 6px; }
        .header-logo-row { display: flex; align-items: center; gap: 10px; }
        .header-profile-btn { color: white; text-decoration: none; display: flex; align-items: center; padding: 6px; }
        .row-2 { display: flex; gap: 10px; }
        .row-2 > div { flex: 1; }

        /* Pilihan Kotak Kanal Penjualan */
        .kanal-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 6px;
        }
        .kanal-option {
            position: relative;
        }
        .kanal-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .kanal-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 6px;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            background: #ffffff;
            color: #374151;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }
        .kanal-option input[type="radio"]:checked + .kanal-label {
            border-color: #166534;
            background-color: #dcfce7;
            color: #166534;
            font-weight: 700;
        }

        .form-actions-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .btn-simpan-sm {
            background-color: #166534;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
        }
        .link-lanjut {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #166534;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .link-lanjut:hover {
            text-decoration: underline;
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
        <h2 style="font-size: 1.3rem; font-weight: 800; color: #111827; margin-bottom: 2px;">Penjualan</h2>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 14px;">Catat transaksi penjualan</p>

        <div class="card" style="margin-bottom: 14px;">
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama produk</label>
                    <input type="text" name="nama_produk" placeholder="Nama produk" required>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" min="1" step="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan</label>
                        <input type="number" name="harga_satuan" min="0" step="100" placeholder="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kanal Penjualan</label>
                    <div class="kanal-grid">
                        <div class="kanal-option">
                            <input type="radio" id="kanal_onsite" name="kanal_penjualan" value="Onsite" checked required>
                            <label for="kanal_onsite" class="kanal-label">Onsite</label>
                        </div>
                        <div class="kanal-option">
                            <input type="radio" id="kanal_wa" name="kanal_penjualan" value="WhatsApp">
                            <label for="kanal_wa" class="kanal-label">WhatsApp</label>
                        </div>
                        <div class="kanal-option">
                            <input type="radio" id="kanal_gofood" name="kanal_penjualan" value="GoFood">
                            <label for="kanal_gofood" class="kanal-label">GoFood</label>
                        </div>
                    </div>
                </div>

                <div class="form-actions-row">
                    <button type="submit" name="simpan_transaksi" class="btn-simpan-sm">Simpan transaksi</button>
                    <a href="pembayaran.php" class="link-lanjut">
                        <span>Lanjutkan ke Pembayaran</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </form>
        </div>

        <div class="card">
            <h3 style="font-size: 0.92rem; color: #111827; margin-bottom: 8px;">Transaksi terakhir</h3>
            <?php if ($terakhir): ?>
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem; color:#374151;">
                    <div>
                        <div style="font-weight:600; color:#111827;"><?= htmlspecialchars($terakhir['detail_pesanan']); ?></div>
                        <div style="font-size:0.75rem; color:#6b7280;">
                            <?= date('d M Y', strtotime($terakhir['tanggal'])); ?>
                            <?= !empty($terakhir['kanal_penjualan']) ? ' • ' . htmlspecialchars($terakhir['kanal_penjualan']) : ''; ?>
                        </div>
                    </div>
                    <strong style="color:#166534;">
                        Rp <?= number_format((float)$terakhir['total_nominal'], 0, ',', '.'); ?>
                    </strong>
                </div>
            <?php else: ?>
                <p style="font-size: 0.82rem; color: #9ca3af; margin: 0;">Belum ada transaksi</p>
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