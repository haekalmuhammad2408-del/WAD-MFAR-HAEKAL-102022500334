<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Voucher</title>
</head>
<body>
    <h1>Edit Voucher</h1>

    <form action="{{ route('vouchers.update', $voucher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode Voucher</label><br>
        <input type="text" name="kode" value="{{ $voucher->kode }}" required><br><br>

        <label>Nama Voucher</label><br>
        <input type="text" name="nama" value="{{ $voucher->nama }}" required><br><br>

        <label>Jenis Diskon</label><br>
        <select name="jenis_diskon">
            <option value="Persen" {{ $voucher->jenis_diskon == 'Persen' ? 'selected' : '' }}>Persen</option>
            <option value="Nominal" {{ $voucher->jenis_diskon == 'Nominal' ? 'selected' : '' }}>Nominal</option>
        </select><br><br>

        <label>Nilai Diskon</label><br>
        <input type="number" name="nilai_diskon" value="{{ $voucher->nilai_diskon }}" required><br><br>

        <label>Minimal Belanja</label><br>
        <input type="number" name="minimal_belanja" value="{{ $voucher->minimal_belanja }}" required><br><br>

        <label>Kuota</label><br>
        <input type="number" name="kuota" value="{{ $voucher->kuota }}" required><br><br>

        <label>Tanggal Mulai</label><br>
        <input type="date" name="tanggal_mulai" value="{{ $voucher->tanggal_mulai }}" required><br><br>

        <label>Tanggal Berakhir</label><br>
        <input type="date" name="tanggal_berakhir" value="{{ $voucher->tanggal_berakhir }}" required><br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="Aktif" {{ $voucher->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Nonaktif" {{ $voucher->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select><br><br>

        <label>Syarat dan Ketentuan</label><br>
        <textarea name="syarat">{{ $voucher->syarat }}</textarea><br><br>

        <button type="submit">Update Voucher</button>
    </form>

    <br>
    <a href="{{ route('vouchers.index') }}">Kembali</a>
</body>
</html>