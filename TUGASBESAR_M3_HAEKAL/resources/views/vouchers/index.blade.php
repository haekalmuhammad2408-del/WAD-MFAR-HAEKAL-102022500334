
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Voucher & Promo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
        }

        .tambah {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .success {
            background: #d1fae5;
            padding: 12px;
            margin-bottom: 15px;
            color: #065f46;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Management Voucher & Promo</h1>
    <p>Daftar Voucher dan Promo</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('vouchers.create') }}" class="tambah">
        + Tambah Voucher
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Voucher</th>
                <th>Jenis Diskon</th>
                <th>Nilai Diskon</th>
                <th>Kuota</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($vouchers as $voucher)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $voucher->kode }}</td>
                    <td>{{ $voucher->nama }}</td>
                    <td>{{ $voucher->jenis_diskon }}</td>
                    <td>{{ $voucher->nilai_diskon }}</td>
                    <td>{{ $voucher->kuota }}</td>
                    <td>{{ $voucher->status }}</td>

                     <td>
                     <a href="{{ route('vouchers.edit', $voucher->id) }}">Edit</a>

                      <form action="{{ route('vouchers.destroy', $voucher->id) }}"
                       method="POST"
                       style="display:inline;">
                     @csrf
                      @method('DELETE')
                     <button type="submit" onclick="return confirm('Yakin ingin menghapus voucher ini?')">
                      Hapus
                 </button>
              </form>
            </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center">
                        Belum ada data voucher.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
