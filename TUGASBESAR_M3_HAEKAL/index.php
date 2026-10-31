<?php
include "koneksi.php";
$semua = mysqli_query($conn, "SELECT * FROM vouchers ORDER BY id DESC");
$aktif = mysqli_query($conn, "SELECT * FROM vouchers WHERE status = 'Aktif' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher dan Promo</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin: 15px 0 30px; }
        .kartu { border: 2px dashed #4CAF50; border-radius: 8px; padding: 18px; background: #f9fff9; }
        .kartu h3 { margin: 0 0 6px; }
        .kode { display: inline-block; background: #4CAF50; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: bold; letter-spacing: 1px; }
        .diskon { font-size: 28px; font-weight: bold; color: #e53935; margin: 10px 0; }
        .kecil { color: #666; font-size: 13px; margin: 3px 0; }
        hr { border: none; border-top: 1px solid #ddd; margin: 25px 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>Management Voucher &amp; Promo</h1>
    <p>Kelola voucher dan promosi.</p>

    
    <h2>Voucher Aktif</h2>
    <div class="grid">
        <?php if (mysqli_num_rows($aktif) == 0) { ?>
            <p>Belum ada voucher aktif.</p>
        <?php } ?>
        <?php while ($v = mysqli_fetch_assoc($aktif)) { ?>
        <div class="kartu">
            <h3><?= htmlspecialchars($v['nama']) ?></h3>
            <span class="kode"><?= htmlspecialchars($v['kode']) ?></span>
            <div class="diskon">
                <?= $v['jenis_diskon'] == 'Persen'
                    ? 'Diskon ' . (float)$v['nilai_diskon'] . '%'
                    : 'Potongan Rp ' . number_format($v['nilai_diskon'], 0, ',', '.') ?>
            </div>
            <p class="kecil">Min. belanja: Rp <?= number_format($v['minimal_belanja'], 0, ',', '.') ?></p>
            <p class="kecil">Sisa kuota: <?= $v['kuota'] ?></p>
            <p class="kecil">Berlaku: <?= $v['tanggal_mulai'] ?> s/d <?= $v['tanggal_berakhir'] ?></p>
            <p class="kecil"><?= htmlspecialchars($v['syarat']) ?></p>
        </div>
        <?php } ?>
    </div>

    <hr>

   
    <h2>Kelola Voucher</h2>
    <a class="tombol" href="tambah.php">Tambah Voucher</a>

    <table>
        <tr>
            <th>Kode</th>
            <th>Nama Promo</th>
            <th>Jenis Diskon</th>
            <th>Nilai Diskon</th>
            <th>Min. Belanja</th>
            <th>Kuota</th>
            <th>Periode</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while ($v = mysqli_fetch_assoc($semua)) { ?>
        <tr>
            <td><?= htmlspecialchars($v['kode']) ?></td>
            <td><?= htmlspecialchars($v)['nama'] ?></td>
            <td><?= $v['jenis_diskon'] ?></td>
            <td><?= $v['jenis_diskon'] == 'Persen' ? (float)$v['nilai_diskon'] . '%' : 'Rp ' . number_format($v['nilai_diskon'], 0, ',', '.') ?></td>
            <td>Rp. <?= number_format($v['minimal_belanja'], 0, ',', '.') ?></td>
            <td><?= $v['kuota'] ?></td>
            <td><?= $v['tanggal_mulai'] ?> s/d <?= $v['tanggal_berakhir'] ?></td>
            <td><?= $v['status'] ?></td>
            <td>
                <a class="tombol edit" href="edit.php?id=<?= $v['id'] ?>">Edit</a>
                <a class="tombol hapus" href="hapus.php?id=<?= $v['id'] ?>" onclick="return confirm('Yakin hapus voucher ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>