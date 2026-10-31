<?php
include "koneksi.php";
$error = "";
$d = ['kode'=>'', 'nama'=>'', 'jenis_diskon'=>'Persen', 'nilai_diskon'=>'', 'minimal_belanja'=>0,
      'kuota'=>0, 'tanggal_mulai'=>date('Y-m-d'), 'tanggal_berakhir'=>'', 'status'=>'Aktif', 'syarat'=>''];

if (isset($_POST['simpan'])) {
    $d = array_merge($d, $_POST);
    $stmt = mysqli_prepare($conn, "INSERT INTO vouchers (kode, nama, jenis_diskon, nilai_diskon, minimal_belanja, kuota, tanggal_mulai, tanggal_berakhir, status, syarat) VALUES (?,?,?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "sssddissss",
        $d['kode'], $d['nama'], $d['jenis_diskon'], $d['nilai_diskon'], $d['minimal_belanja'],
        $d['kuota'], $d['tanggal_mulai'], $d['tanggal_berakhir'], $d['status'], $d['syarat']);
    try {
        mysqli_stmt_execute($stmt);
        header("Location: index.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = ($e->getCode() == 1062) ? "Kode voucher sudah dipakai." : "Gagal menyimpan: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Voucher</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Tambah Voucher</h1>
    <?php if ($error) echo "<div class='error'>$error</div>"; ?>
    <?php include "_form.php"; ?>
</div>
</body>
</html>