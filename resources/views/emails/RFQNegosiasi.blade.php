<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Mengirimkan Negosiasi RFQ Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h2>Negosiasi RFQ Baru untuk Vendor</h2>
    <p>Kami ingin memberitahukan Anda tentang negosiasi RFQ yang baru saja diajukan untuk RFQ <strong>{{ $penawaran->first()->Kode_RFQ }}</strong> dengan detail sebagai berikut:</p>

    <h3>Detail RFQ Vendor</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Kode RFQ Vendor</th>
                <th>Nama Barang</th>
                <th>Harga Tawar Vendor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $detail)
                <tr>
                    <td>{{ $detail->Kode_RFQ_Vendor }}</td>
                    <td>{{ $detail->Nama_Barang }}</td>
                    <td>{{ number_format($detail->Harga_Barang, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Penawaran Negosiasi</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Kode Negosiasi</th>
                <th>Harga Tawar Admin</th>
                <th>Biaya Pengiriman</th>
                <th>Diskon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penawaran as $negotiasi)
                <tr>
                    <td>{{ $negotiasi->Kode_RFQ_Negotiation }}</td>
                    <td>{{ number_format($negotiasi->Harga_Tawar_Admin, 0, ',', '.') }}</td>
                    <td>{{ number_format($negotiasi->Shipping_Cost, 0, ',', '.') }}</td>
                    <td>{{ number_format($negotiasi->Discount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Silakan tinjau negosiasi ini dan beri tanggapan sesuai kebijakan perusahaan.</p>

    <p>Terima kasih atas perhatian Anda.</p>
</body>
</html>
