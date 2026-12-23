<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];
$hari_ini    = date('Y-m-d');
$pesan       = "";

// 1. Cek atau buat header checklist untuk hari ini
$cek_header = mysqli_query($conn, "SELECT * FROM checklist_belanja WHERE tanggal='$hari_ini' LIMIT 1");
if (mysqli_num_rows($cek_header) > 0) {
    $header = mysqli_fetch_assoc($cek_header);
    $id_checklist = $header['id_checklist'];
} else {
    mysqli_query($conn, "INSERT INTO checklist_belanja (tanggal, id_pengguna) VALUES ('$hari_ini', '$id_pengguna')");
    $id_checklist = mysqli_insert_id($conn);
}

// 2. PROSES TAMBAH ITEM CHECKLIST
if (isset($_POST['tambah_item'])) {
    $nama_item = mysqli_real_escape_string($conn, trim($_POST['nama_item']));
    $jumlah    = (int) $_POST['jumlah_dibutuhkan'];
    $satuan    = mysqli_real_escape_string($conn, trim($_POST['satuan'] ?? ''));
    $id_bahan  = !empty($_POST['id_bahan']) ? (int) $_POST['id_bahan'] : "NULL";

    mysqli_query($conn, "INSERT INTO item_checklist (id_checklist, id_bahan, nama_item, jumlah_dibutuhkan, satuan, sudah_dibeli) 
                         VALUES ($id_checklist, $id_bahan, '$nama_item', $jumlah, '$satuan', 0)");
    header("Location: checklist.php?status=tambah");
    exit;
}

// 3. PROSES TOGGLE CENTANG (Sudah Dibeli / Belum)
if (isset($_GET['toggle'])) {
    $id_item = (int) $_GET['toggle'];
    mysqli_query($conn, "UPDATE item_checklist SET sudah_dibeli = NOT sudah_dibeli WHERE id_item=$id_item AND id_checklist=$id_checklist");
    header("Location: checklist.php");
    exit;
}

// 4. PROSES HAPUS ITEM
if (isset($_GET['hapus'])) {
    $id_item = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM item_checklist WHERE id_item=$id_item AND id_checklist=$id_checklist");
    header("Location: checklist.php?status=hapus");
    exit;
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'tambah') $pesan = "Item berhasil ditambahkan ke checklist!";
    if ($_GET['status'] === 'hapus')  $pesan = "Item dihapus dari checklist!";
}

// Ambil daftar bahan baku untuk dropdown opsional
$list_bahan = mysqli_query($conn, "SELECT * FROM bahan_baku ORDER BY nama_bahan ASC");

// Ambil semua item checklist hari ini + satuan (prioritaskan satuan inputan checklist, fallback ke satuan bahan_baku)
$items = mysqli_query($conn, "
    SELECT ic.*, COALESCE(NULLIF(ic.satuan, ''), b.satuan) AS satuan_tampil
    FROM item_checklist ic
    LEFT JOIN bahan_baku b ON ic.id_bahan = b.id_bahan
    WHERE ic.id_checklist = $id_checklist
    ORDER BY ic.sudah_dibeli ASC, ic.id_item DESC
");
$total_item = $items ? mysqli_num_rows($items) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist Belanja - Udukku</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-logo-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .row-2 {
            display: flex;
            gap: 10px;
        }
        .row-2 > div {
            flex: 1;
        }
        .check-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            gap: 10px;
        }
        .check-item:last-child { border-bottom: none; }
        .check-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            text-decoration: none;
            color: inherit;
        }
        .check-box {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            border: 2px solid #1b6b3a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: bold;
            flex-shrink: 0;
            color: white;
            background: white;
        }
        .check-box.done {
            background: #1b6b3a;
        }
        .check-text h4 {
            font-size: 0.95rem;
            color: #1f2937;
        }
        .check-text p {
            font-size: 0.78rem;
            color: #6b7280;
        }
        .done-text {
            text-decoration: line-through;
            color: #9ca3af !important;
        }
        .btn-hapus-sm {
            background: #fee2e2;
            color: #991b1b;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
        }
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 14px;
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
    <div class="header-top">
        <div class="header-logo-row">
            <img src="assets/Logo Udukku.jpeg" alt="Logo Udukku" class="header-logo">
            <div>
                <h1 style="margin:0; font-size:1.3rem; line-height:1.2;">Udukku</h1>
                <p style="margin:0; font-size:0.75rem; opacity:0.9;">Manajemen Usaha Lebih Mudah</p>
            </div>
        </div>
        <a href="logout.php" style="color: white; font-size: 0.82rem; text-decoration: none; font-weight: 600;">Keluar</a>
    </div>

    <div class="container">
        <h2 style="font-size: 1.2rem;">Checklist Belanja</h2>
        <p style="font-size: 0.8rem; color: #6b7280; margin-bottom: 14px;">Tanggal: <?= date('d M Y'); ?></p>

        <?php if ($pesan): ?>
            <div class="alert-success"><?= $pesan; ?></div>
        <?php endif; ?>

        <!-- Form Tambah Item -->
        <div class="card">
            <h3 style="font-size: 0.95rem; margin-bottom: 12px;">Tambah Daftar Belanja</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Ambil dari Stok (Opsional)</label>
                    <select name="id_bahan" id="pilih_bahan" onchange="isiNamaBahan(this)">
                        <option value="">-- Tulis manual --</option>
                        <?php while ($b = mysqli_fetch_assoc($list_bahan)): ?>
                            <option value="<?= $b['id_bahan']; ?>" 
                                    data-nama="<?= htmlspecialchars($b['nama_bahan']); ?>"
                                    data-satuan="<?= htmlspecialchars($b['satuan']); ?>">
                                <?= htmlspecialchars($b['nama_bahan']); ?> (Sisa: <?= (int)$b['jumlah_stok'] . ' ' . htmlspecialchars($b['satuan']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Item</label>
                    <input type="text" name="nama_item" id="nama_item" placeholder="Contoh: Santan kelapa" required>
                </div>

                <div class="row-2">
                    <div class="form-group">
                        <label>Jumlah Dibutuhkan</label>
                        <input type="number" step="1" min="1" name="jumlah_dibutuhkan" placeholder="Contoh: 5" required>
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="satuan" id="satuan_item" required>
                            <option value="Kg">Kg</option>
                            <option value="Gram">Gram</option>
                            <option value="Liter">Liter</option>
                            <option value="ml">ml</option>
                            <option value="Pcs">Pcs</option>
                            <option value="Bungkus">Bungkus</option>
                            <option value="Ikat">Ikat</option>
                            <option value="Botol">Botol</option>
                            <option value="Pack">Pack</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="tambah_item" class="btn-primary">Tambah ke Checklist</button>
            </form>
        </div>

        <!-- Daftar Item -->
        <div class="card">
            <h3 style="font-size: 0.95rem; margin-bottom: 8px;">Daftar Hari Ini (<?= $total_item; ?>)</h3>

            <?php if ($total_item > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($items)): ?>
                    <div class="check-item">
                        <a href="checklist.php?toggle=<?= $row['id_item']; ?>" class="check-left">
                            <div class="check-box <?= $row['sudah_dibeli'] ? 'done' : ''; ?>">
                                <?= $row['sudah_dibeli'] ? '✓' : ''; ?>
                            </div>
                            <div class="check-text">
                                <h4 class="<?= $row['sudah_dibeli'] ? 'done-text' : ''; ?>">
                                    <?= htmlspecialchars($row['nama_item']); ?>
                                </h4>
                                <p>Jumlah: <?= (int)$row['jumlah_dibutuhkan']; ?><?= !empty($row['satuan_tampil']) ? ' ' . htmlspecialchars($row['satuan_tampil']) : ''; ?></p>
                            </div>
                        </a>
                        <a href="checklist.php?hapus=<?= $row['id_item']; ?>" class="btn-hapus-sm"
                           onclick="return confirm('Hapus item ini?')">Hapus</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="font-size: 0.85rem; color: #6b7280; padding: 10px 0;">Belum ada daftar belanja hari ini.</p>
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
        <a href="stok.php">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
            <span>Stok</span>
        </a>
        <a href="checklist.php" class="active">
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
<script>
function isiNamaBahan(select) {
    const opt = select.options[select.selectedIndex];
    const nama = opt.getAttribute('data-nama');
    const satuan = opt.getAttribute('data-satuan');
    const inputNama = document.getElementById('nama_item');
    const selectSatuan = document.getElementById('satuan_item');

    if (nama) {
        inputNama.value = nama;
    } else {
        inputNama.value = '';
    }

    if (satuan) {
        for (let i = 0; i < selectSatuan.options.length; i++) {
            if (selectSatuan.options[i].value.toLowerCase() === satuan.toLowerCase()) {
                selectSatuan.selectedIndex = i;
                break;
            }
        }
    }
}

// Simpan posisi scroll sebelum halaman reload (saat centang/hapus)
window.addEventListener('beforeunload', function () {
    sessionStorage.setItem('scrollChecklist', window.scrollY);
});

// Kembalikan posisi scroll setelah halaman selesai dimuat
window.addEventListener('DOMContentLoaded', function () {
    const posisi = sessionStorage.getItem('scrollChecklist');
    if (posisi !== null) {
        window.scrollTo(0, parseInt(posisi, 10));
        sessionStorage.removeItem('scrollChecklist');
    }
});
</script>

</body>
</html>