<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";
$edit_data = null;

// 1. PROSES TAMBAH STOK
if (isset($_POST['tambah'])) {
    $nama   = mysqli_real_escape_string($conn, trim($_POST['nama_bahan']));
    $jumlah = (int) $_POST['jumlah_stok'];
    $satuan = mysqli_real_escape_string($conn, trim($_POST['satuan']));

    mysqli_query($conn, "INSERT INTO bahan_baku (nama_bahan, jumlah_stok, satuan) VALUES ('$nama', '$jumlah', '$satuan')");
    header("Location: stok.php?status=tambah");
    exit;
}

// 2. PROSES UPDATE STOK
if (isset($_POST['update'])) {
    $id     = (int) $_POST['id_bahan'];
    $nama   = mysqli_real_escape_string($conn, trim($_POST['nama_bahan']));
    $jumlah = (int) $_POST['jumlah_stok'];
    $satuan = mysqli_real_escape_string($conn, trim($_POST['satuan']));

    mysqli_query($conn, "UPDATE bahan_baku SET nama_bahan='$nama', jumlah_stok='$jumlah', satuan='$satuan' WHERE id_bahan=$id");
    header("Location: stok.php?status=update");
    exit;
}

// 3. PROSES HAPUS STOK
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM bahan_baku WHERE id_bahan=$id");
    header("Location: stok.php?status=hapus");
    exit;
}

// 4. AMBIL DATA JIKA KLIK TOMBOL EDIT
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM bahan_baku WHERE id_bahan=$id");
    $edit_data = mysqli_fetch_assoc($res);
}

// Pesan Notifikasi
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'tambah') $pesan = "Stok berhasil ditambahkan!";
    if ($_GET['status'] === 'update') $pesan = "Stok berhasil diperbarui!";
    if ($_GET['status'] === 'hapus')  $pesan = "Stok berhasil dihapus!";
}

// 5. AMBIL SEMUA DATA STOK
$data_stok = mysqli_query($conn, "SELECT * FROM bahan_baku ORDER BY id_bahan DESC");
$total_stok = mysqli_num_rows($data_stok);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Stok - Udukku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header-text h1 {
            margin: 0;
            font-size: 1.3rem;
        }
        .header-text p {
            margin: 0;
            font-size: 0.75rem;
            opacity: 0.9;
        }
        .stok-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .stok-item:last-child { border-bottom: none; }
        .stok-info h4 { font-size: 0.95rem; color: #1f2937; margin-bottom: 2px; }
        .stok-info p { font-size: 0.85rem; margin: 0; }
        .stok-actions { display: flex; gap: 6px; flex-shrink: 0; }
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.75rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .btn-edit { background-color: #fef3c7; color: #92400e; }
        .btn-hapus { background-color: #dcfce7; color: #166534; }
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 14px;
        }
        .row-2 { display: flex; gap: 10px; }
        .row-2 > div { flex: 1; }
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
    <!-- Header Hijau (sama persis dengan dashboard.php) -->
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
        <h2 style="font-size: 1.2rem;">Data Stok</h2>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 14px;">Kelola persediaan bahan/barang</p>

        <?php if ($pesan): ?>
            <div class="alert-success"><?= $pesan; ?></div>
        <?php endif; ?>

        <!-- Form Tambah / Edit -->
        <div class="card">
            <h3 style="font-size: 0.95rem; margin-bottom: 12px;">
                <?= $edit_data ? 'Edit Stok' : 'Tambah Stok'; ?>
            </h3>

            <form action="" method="POST">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id_bahan" value="<?= $edit_data['id_bahan']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Nama barang</label>
                    <input type="text" name="nama_bahan" placeholder="Contoh: Beras" 
                           value="<?= $edit_data ? htmlspecialchars($edit_data['nama_bahan']) : ''; ?>" required>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" step="1" min="1" name="jumlah_stok" placeholder="0" 
                               value="<?= $edit_data ? (int)$edit_data['jumlah_stok'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="satuan" required>
                            <?php
                            $opsi_satuan = ['Kg', 'Gram', 'Liter', 'ml', 'Pcs', 'Bungkus', 'Ikat', 'Botol', 'Pack'];
                            $terpilih = $edit_data ? $edit_data['satuan'] : 'Kg';
                            foreach ($opsi_satuan as $s):
                            ?>
                                <option value="<?= $s; ?>" <?= $terpilih === $s ? 'selected' : ''; ?>><?= $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn-primary">Simpan Perubahan</button>
                    <a href="stok.php" style="display:block; text-align:center; margin-top:8px; font-size:0.82rem; color:#6b7280; text-decoration:none;">Batal Edit</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn-primary">Simpan Stok</button>
                <?php endif; ?>
            </form>
        </div>

        <!-- Daftar Stok -->
        <div class="card">
            <h3 style="font-size: 0.95rem; margin-bottom: 8px;">Daftar stok (<?= $total_stok; ?>)</h3>

            <?php if ($total_stok > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($data_stok)): ?>
                    <div class="stok-item">
                        <div class="stok-info">
                            <h4><?= htmlspecialchars($row['nama_bahan']); ?></h4>
                            <p><strong style="color: #1b6b3a;"><?= (int)$row['jumlah_stok']; ?> <?= htmlspecialchars($row['satuan']); ?></strong></p>
                        </div>
                        <div class="stok-actions">
                            <a href="stok.php?edit=<?= $row['id_bahan']; ?>" class="btn-sm btn-edit">Edit</a>
                            <a href="stok.php?hapus=<?= $row['id_bahan']; ?>" class="btn-sm btn-hapus" 
                               onclick="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['nama_bahan']); ?>?')">Hapus</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="font-size: 0.85rem; color: #6b7280; padding: 10px 0;">Belum ada data stok.</p>
            <?php endif; ?>
        </div>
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
        <a href="stok.php" class="active">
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