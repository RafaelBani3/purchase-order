<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .company-info {
            margin-bottom: 20px;
        }
        .details {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .details th, .details td {
            text-align: left;
            padding: 8px;
            border: 1px solid #ddd;
        }
        .items {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .items th {
            text-align: left;
            padding: 8px;
            background-color: #f2f2f2;
        }
        .items td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Surat Jalan</h2>
    </div>

    <div class="company-info">
        <table>
            <tr>
                <td>No. Dokumen</td>
                <td>: DO/2018/0010</td>
                <td>Tanggal</td>
                <td>: 26 Feb 2019</td>
            </tr>
            <tr>
                <td>Penerima</td>
                <td>: adam</td>
                <td>Telp. Penerima</td>
                <td>: 766278282</td> ```html
            </tr>
        </table>
    </div>

    <div class="details">
        <table>
            <tr>
                <th>Date Created</th>
                <td>{{ $purchaseOrder->Tanggal_PO_Dibuat }}</td>
            </tr>
            <tr>
                <th>Project Name</th>
                <td>{{ $purchaseOrder->Project_Name }}</td>
            </tr>
            <tr>
                <th>Alamat Perusahaan</th>
                <td>{{ $purchaseOrder->Alamat_Perusahaan }}</td>
            </tr>
            <tr>
                <th>Term of Payment</th>
                <td>{{ $purchaseOrder->Term_Of_Payment }}</td>
            </tr>
        </table>
    </div>

    <div class="items">
        <h3>Item Details</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseOrder->details as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->Nama_Barang }}</td>
                    <td>{{ $detail->Jumlah_Barang }}</td>
                    <td>{{ $detail->masterBarang->Satuan }}</td>
                    <td>Rp {{ number_format($detail->Total_Harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Printed on: {{ now()->format('d-m-Y') }}</p>
    </div>

</body>
</html>