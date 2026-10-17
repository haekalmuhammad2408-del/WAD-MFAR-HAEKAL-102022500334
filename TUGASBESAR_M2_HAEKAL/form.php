<form method="POST" action="">
    <label>Kode Voucher</label>
    <input type="text" name="kode" maxlength="20" value="<?= htmlspecialchars($d['kode']) ?>" required>

    <label>Nama Promo</label>
    <input type="text" name="nama" maxlength="100" value="<?= htmlspecialchars($d['nama']) ?>" required>

    <label>Jenis Diskon</label>
    <select name="jenis_diskon">
        <option value="Persen" <?= $d['jenis_diskon'] == 'Persen' ? 'selected' : '' ?>>Persen</option>
        <option value="Nominal" <?= $d['jenis_diskon'] == 'Nominal' ? 'selected' : '' ?>>Nominal</option>
    </select>

    <label>Nilai Diskon</label>
    <input type="number" step="0.01" min="0" name="nilai_diskon" value="<?= htmlspecialchars($d['nilai_diskon']) ?>" required>

    <label>Minimal Belanja</label>
    <input type="number" step="0.01" min="0" name="minimal_belanja" value="<?= htmlspecialchars($d['minimal_belanja']) ?>" required>

    <label>Kuota</label>
    <input type="number" min="0" name="kuota" value="<?= htmlspecialchars($d['kuota']) ?>" required>

    <label>Tanggal Mulai</label>
    <input type="date" name="tanggal_mulai" value="<?= htmlspecialchars($d['tanggal_mulai']) ?>" required>

    <label>Tanggal Berakhir</label>
    <input type="date" name="tanggal_berakhir" value="<?= htmlspecialchars($d['tanggal_berakhir']) ?>" required>

    <label>Status</label>
    <select name="status">
        <option value="Aktif" <?= $d['status'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="Nonaktif" <?= $d['status'] == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
    </select>

    <label>Syarat Belanja</label>
    <textarea name="syarat" rows="4"><?= htmlspecialchars($d['syarat']) ?></textarea>

    <br><br>
    <button type="submit" name="simpan" class="tombol">Simpan</button>
    <a href="index.php" class="tombol batal">Batal</a>
</form>