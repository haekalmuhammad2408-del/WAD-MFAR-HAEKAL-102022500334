<?php
include "koneksi.php";
$error = "";
$id = (int)($_GET['id'] ?? 0);

$res = mysqli_query($conn, "SELECT * FROM vouchers WHERE id = $id");
$d = mysqli_fetch_assoc($res);
if (!$d) {
    die("Data tidak ditemukan. <a href='index.php'>Kembali</a>");
}

if (isset($_POST['simpan'])) {
    $d = array_merge($d, $_POST);
    $stmt = mysqli_prepare($conn, "UPDATE vouchers SET kode=?, nama=?, jenis_diskon=?, nilai_diskon=?, minimal_belanja=?, kuota=?, tanggal_mulai=?, tanggal_berakhir=?, status=?, syarat=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssddissssi",
        $d['kode'], $d['nama'], $d['jenis_diskon'], $d['nilai_diskon'], $d['minimal_belanja'],
        $d['kuota'], $d['tanggal_mulai'], $d['tanggal_berakhir'], $d['status'], $d['syarat'], $id);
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
    <title>Edit Voucher</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Edit Voucher</h1>
    <?php if ($error) echo "<div class='error'>$error</div>"; ?>
    <?php include "_form.php"; ?>
</div>
</body>
</html>