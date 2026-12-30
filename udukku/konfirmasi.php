<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

$error_msg = '';

// 1. Konfirmasi pembayaran non-tunai menjadi 'Terkonfirmasi/Lunas' di database
if (isset($_POST['konfirmasi_id'])) {
    $id_trx = (int) $_POST['konfirmasi_id'];

    $cek = mysqli_query($conn, "SELECT id_pembayaran FROM pembayaran WHERE id_penjualan = $id_trx ORDER BY id_pembayaran DESC LIMIT 1");

    if ($cek && mysqli_num_rows($cek) > 0) {
        $q = mysqli_query($conn, "UPDATE pembayaran SET status_pembayaran = 'Terkonfirmasi/Lunas' WHERE id_penjualan = $id_trx");
    } else {
        $qp = mysqli_query($conn, "SELECT detail_pesanan FROM penjualan WHERE id_penjualan = $id_trx LIMIT 1");
        $metode_fb = 'Transfer Bank';
        if ($qp && $rp = mysqli_fetch_assoc($qp)) {
            $bagian = explode(' - ', $rp['detail_pesanan']);
            if (count($bagian) >= 2) {
                $m = trim(end($bagian));
                $metode_fb = (strtolower($m) === 'transfer') ? 'Transfer Bank' : mysqli_real_escape_string($conn, $m);
            }
        }
        $q = mysqli_query($conn, "INSERT INTO pembayaran (id_penjualan, metode_pembayaran, status_pembayaran) 
                                  VALUES ('$id_trx', '$metode_fb', 'Terkonfirmasi/Lunas')");
    }

    if (!$q) {
        $error_msg = "Gagal konfirmasi di database: " . mysqli_error($conn);
    } else {
        header("Location: konfirmasi.php");
        exit;
    }
}

// 2. Kembalikan transaksi ke pembayaran.php untuk ganti metode (membawa metode sebelumnya & cek duplikat)
if (isset($_GET['ganti_id'])) {
    $id_trx = (int) $_GET['ganti_id'];
    $q = mysqli_query($conn, "SELECT p.*, pb.metode_pembayaran 
                              FROM penjualan p 
                              LEFT JOIN (
                                  SELECT pb1.id_penjualan, pb1.metode_pembayaran
                                  FROM pembayaran pb1
                                  INNER JOIN (
                                      SELECT id_penjualan, MAX(id_pembayaran) AS max_id
                                      FROM pembayaran
                                      GROUP BY id_penjualan
                                  ) pb2 ON pb1.id_pembayaran = pb2.max_id
                              ) pb ON p.id_penjualan = pb.id_penjualan 
                              WHERE p.id_penjualan = $id_trx LIMIT 1");
    if ($q && $r = mysqli_fetch_assoc($q)) {
        if (!isset($_SESSION['daftar_pembayaran'])) {
            $_SESSION['daftar_pembayaran'] = [];
        }

        $bagian = explode(' - ', $r['detail_pesanan']);
        $metode_lama = !empty($r['metode_pembayaran'])
            ? $r['metode_pembayaran']
            : ((count($bagian) >= 2) ? trim(end($bagian)) : 'Tunai');

        $sudah_ada = false;
        foreach ($_SESSION['daftar_pembayaran'] as $item) {
            if (!empty($item['id_penjualan']) && (int)$item['id_penjualan'] === $id_trx) {
                $sudah_ada = true;
                break;
            }
        }

        if (!$sudah_ada) {
            $nama_dan_jml = $bagian[0];
            $nama_produk = $nama_dan_jml;
            $jumlah = 1;
            if (preg_match('/^(.*)\s\(x(\d+)\)$/', $nama_dan_jml, $m)) {
                $nama_produk = trim($m[1]);
                $jumlah = (int) $m[2];
            }

            $_SESSION['daftar_pembayaran'][] = [
                'id_penjualan'    => (int) $r['id_penjualan'],
                'nama_produk'     => $nama_produk,
                'jumlah'          => $jumlah,
                'kanal_penjualan' => $r['kanal_penjualan'],
                'total'           => (float) $r['total_nominal'],
                'tanggal'         => $r['tanggal'],
                'metode'          => $metode_lama,
            ];
        }
    }
    header("Location: pembayaran.php");
    exit;
}

// 3. Ambil data gabungan penjualan + pembayaran TERBARU per transaksi
$sql = "SELECT p.*, pb.metode_pembayaran, pb.status_pembayaran
        FROM penjualan p
        LEFT JOIN (
            SELECT pb1.id_penjualan, pb1.metode_pembayaran, pb1.status_pembayaran
            FROM pembayaran pb1
            INNER JOIN (
                SELECT id_penjualan, MAX(id_pembayaran) AS max_id
                FROM pembayaran
                GROUP BY id_penjualan
            ) pb2 ON pb1.id_pembayaran = pb2.max_id
        ) pb ON p.id_penjualan = pb.id_penjualan
        ORDER BY p.id_penjualan DESC";
$data = mysqli_query($conn, $sql);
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
        .header-brand { display: flex; align-items: center; gap: 10px; }
        .header-text h1 { margin: 0; font-size: 1.3rem; }
        .header-text p { margin: 0; font-size: 0.75rem; opacity: 0.9; }
        .link-nav-hijau {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #166534;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .link-nav-hijau:hover { text-decoration: underline; }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 14px;
            border: 1px solid #fca5a5;
        }
        .trx-card { margin-bottom: 14px; padding: 16px; }
        .trx-head {
            display: flex; justify-content: space-between; align-items: flex-start;
            border-bottom: 1px solid #f3f4f6; padding-bottom: 10px; margin-bottom: 14px;
        }
        .trx-title { font-weight: 700; font-size: 0.9rem; color: #111827; margin-bottom: 2px; }
        .trx-meta { font-size: 0.75rem; color: #6b7280; }
        .trx-price { font-weight: 800; font-size: 0.95rem; color: #166534; white-space: nowrap; }
        .status-center { text-align: center; margin-bottom: 14px; }
        .icon-circle {
            width: 48px; height: 48px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 8px;
        }
        .icon-lunas { background-color: #22c55e; color: white; }
        .icon-pending { background-color: #fef3c7; color: #92400e; }
        .status-row {
            display: flex; justify-content: space-between; align-items: center;
            font-size: 0.8rem; border-top: 1px solid #f3f4f6; padding-top: 10px; margin-bottom: 12px;
        }
        .btn-rekap {
            display: inline-block; background-color: #dcfce7; color: #166534;
            padding: 6px 14px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;
            text-decoration: none;
        }
        .btn-konfirmasi {
            width: 100%; background-color: #166534; color: white; border: none;
            padding: 10px; border-radius: 8px; font-size: 0.82rem; font-weight: 700;
            cursor: pointer; margin-bottom: 8px;
        }
        .link-ganti {
            display: block; text-align: center; color: #92400e;
            font-size: 0.78rem; font-weight: 600; text-decoration: none;
        }
        .bottom-nav a { display: flex; flex-direction: column; align-items: center; gap: 4px; font-size: 0.72rem; }
    </style>
</head>
<body>

<div class="app-wrapper">
    <div class="header-top">
        <div class="header-brand">
            <img src="assets/Logo Udukku.png" alt="Logo Udukku" class="header-logo">
            <div class="header-text">
                <h1>Udukku</h1>
                <p>Manajemen Usaha Lebih Mudah</p>
            </div>
        </div>
    </div>

    <div class="container">
        <a href="pembayaran.php" class="link-nav-hijau" style="margin-bottom: 10px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Pembayaran</span>
        </a>

        <h2 style="font-size: 1.3rem; font-weight: 800; color: #111827; margin-bottom: 2px;">Konfirmasi</h2>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 14px;">Periksa status transaksi</p>

        <?php if ($error_msg): ?>
            <div class="alert-error"><?= htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <?php if ($data && mysqli_num_rows($data) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                <?php
                $metode = !empty($row['metode_pembayaran']) ? $row['metode_pembayaran'] : '';
                if ($metode === '') {
                    $bagian = explode(' - ', $row['detail_pesanan']);
                    $metode = (count($bagian) >= 2) ? trim(end($bagian)) : 'Tunai';
                }

                $status_db = strtolower(trim((string)($row['status_pembayaran'] ?? '')));
                $is_lunas = ($status_db === 'terkonfirmasi/lunas' || $status_db === 'lunas' || $status_db === 'terkonfirmasi' || strtolower($metode) === 'tunai');
                ?>
                <div class="card trx-card">
                    <div class="trx-head">
                        <div>
                            <div class="trx-title"><?= htmlspecialchars($row['detail_pesanan']); ?></div>
                            <div class="trx-meta">
                                <?= date('d M Y', strtotime($row['tanggal'])); ?>
                                <?php if (!empty($row['kanal_penjualan'])): ?>
                                    • <?= htmlspecialchars($row['kanal_penjualan']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="trx-price">Rp <?= number_format((float)$row['total_nominal'], 0, ',', '.'); ?></div>
                    </div>

                    <?php if ($is_lunas): ?>
                        <div class="status-center">
                            <div class="icon-circle icon-lunas">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <div style="font-weight:700; font-size:0.9rem; color:#111827;">Pembayaran berhasil</div>
                        </div>
                        <div class="status-row">
                            <span style="color:#6b7280;">Status</span>
                            <strong style="color:#111827;">Lunas</strong>
                        </div>
                        <a href="rekap.php" class="btn-rekap">Lihat rekap</a>
                    <?php else: ?>
                        <div class="status-center">
                            <div class="icon-circle icon-pending">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div style="font-weight:700; font-size:0.9rem; color:#92400e;">Menunggu konfirmasi</div>
                            <div style="font-size:0.75rem; color:#6b7280; margin-top:4px;">
                                Pastikan dana <strong><?= htmlspecialchars($metode); ?></strong> sudah masuk sebelum konfirmasi.
                            </div>
                        </div>
                        <div class="status-row">
                            <span style="color:#6b7280;">Status</span>
                            <strong style="color:#92400e;">Belum terkonfirmasi</strong>
                        </div>
                        <form method="POST" action="">
                            <input type="hidden" name="konfirmasi_id" value="<?= $row['id_penjualan']; ?>">
                            <button type="submit" class="btn-konfirmasi">Konfirmasi Pembayaran Diterima</button>
                        </form>
                        <a href="konfirmasi.php?ganti_id=<?= $row['id_penjualan']; ?>" class="link-ganti">Ganti Metode Pembayaran</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card">
                <p style="font-size: 0.85rem; color: #9ca3af; margin: 0;">Belum ada transaksi untuk dikonfirmasi.</p>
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