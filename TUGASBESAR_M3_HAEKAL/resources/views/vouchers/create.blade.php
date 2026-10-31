
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Voucher</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }
        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            cursor: pointer;
        }
        .error { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Voucher</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vouchers.store') }}" method="POST">
        @csrf

        <label>Kode Voucher</label>
        <input type="text" name="kode" required>

        <label>Nama Voucher</label>
        <input type="text" name="nama" required>

        <label>Jenis Diskon</label>
        <select name="jenis_diskon" required>
            <option value="Persen">Persen</option>
            <option value="Nominal">Nominal</option>
        </select>

        <label>Nilai Diskon</label>
        <input type="number" name="nilai_diskon" step="0.01" required>

        <label>Minimal Belanja</label>
        <input type="number" name="minimal_belanja" step="0.01" value="0" required>

        <label>Kuota</label>
        <input type="number" name="kuota" required>

        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" required>

        <label>Tanggal Berakhir</label>
        <input type="date" name="tanggal_berakhir" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>

        <label>Syarat dan Ketentuan</label>
        <textarea name="syarat" rows="4"></textarea>

        <button type="submit">Simpan Voucher</button>
    </form>

    <br>
    <a href="{{ route('vouchers.index') }}">Kembali</a>
</div>

</body>
</html>
