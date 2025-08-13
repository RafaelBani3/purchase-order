<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Barang - {{ $kodePO }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #007bff;
            font-size: 22px;
        }
        p {
            font-size: 16px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background: #007bff;
            color: white;
        }
        .footer {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Penerimaan Barang</h1>
        <p>Halo, <strong>{{ $namaKaryawan }}</strong>,</p>
        <p>Pesanan dengan Kode PO <strong>{{ $kodePO }}</strong> telah diterima. Berikut rincian barangnya:</p>

        @if(is_array($namaBarang) && count($namaBarang) > 0)
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($namaBarang as $barang)
                    <tr>
                        <td>{{ $barang['Nama_Barang'] }}</td>
                        <td>{{ $barang['Deskripsi_Barang'] ?? '-' }}</td>
                        <td>{{ $barang['Jumlah_Barang'] }}</td>
                        <td>Sudah Diterima</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p><em>Tidak ada data barang tersedia.</em></p>
    @endif


        <p>Silakan segera mengambil barang di gudang. Jika ada pertanyaan, hubungi admin.</p>

        <div class="footer">
            <p>Terima kasih,<br>Tim Pengadaan Barang</p>
        </div>
    </div>
</body>
</html>
