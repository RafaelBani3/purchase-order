<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            max-width: 800px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .header .logo {
            font-size: 20px;
            font-weight: bold;
            color: #3a3a3a;
        }
        .header .order-number {
            font-size: 20px;
            font-weight: bold;
        }
        .vendor-info {
            margin-top: 20px;
        }
        .vendor-info p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 8px 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        table th {
            background-color: #f2f2f2;
        }
        .totals {
            margin-top: 20px;
            text-align: right;
            padding: 10px;
            border-top: 1px solid #ddd;
        }
        .totals p {
            margin: 5px 0;
        }
        .remarks {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .signature {
            flex: 1;
            padding: 10px;
            border-top: 1px solid #000;
            margin: 0 10px;
        }
        .badge {
            padding: 6px 12px;
            background-color: #f39c12;
            color: white;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div class="logo">
                {{ $po->vendor->Nama_Vendor }}<br>
                Tel: {{ $po->vendor->No_Telp_Vendor }}
            </div>
            <div class="order-number">
                <strong>Purchase Order</strong><br>
                No: {{ $po->Kode_PO }}
            </div>
        </div>

        <!-- Vendor Information -->
        <div class="vendor-info">
            <p><strong>To:</strong> {{ $po->vendor->Nama_Vendor }}</p>
            <p>{{ $po->vendor->Alamat_Vendor }}</p>
            <p><strong>No Telp:</strong> {{ $po->vendor->PIC_Vendor }} - {{ $po->vendor->No_Telp_Vendor }}</p>
            <p><strong>Email:</strong> {{ $po->vendor->Email_Vendor }}</p>
        </div>

        <!-- PO Details Table -->
        <table>
            <tr>
                <th>Date</th>
                <td>{{ \Carbon\Carbon::parse($po->Tanggal_PO_Dibuat)->format('d M Y') }}</td>
                <th>Project Name</th>
                <td>{{ $po->Project_Name }}</td>
            </tr>
            <tr>
                <th>Department</th>
                <td>{{ $po->Departement }}</td>
                <th>Address</th>
                <td>{{ $po->Alamat_Perusahaan }}</td>
            </tr>
        </table>

        <!-- Items Table -->
        <table>
            <thead>
                <tr class="table-header">
                    <th>No</th>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($po->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->Nama_Barang }}</td>
                    <td>{{ $item->Deskripsi_Barang }}</td>
                    <td>{{ $item->Jumlah_Barang }} {{ $item->masterBarang->Satuan }}</td>
                    <td>IDR {{ number_format($item->Harga_Barang, 2) }}</td>
                    <td>IDR {{ number_format($item->Total_Harga, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Section -->
        <div class="totals">
            <p><strong>Sub Total:</strong> IDR {{ number_format($po->Sub_Total, 2) }}</p>
            <p><strong>Discount:</strong> IDR {{ number_format($po->Discount, 2) }}</p>
            <p><strong>VAT (11%):</strong> IDR {{ number_format($po->VAT, 2) }}</p>
            <p><strong>Grand Total:</strong> IDR {{ number_format($po->Grand_Total, 2) }}</p>
        </div>

        <!-- Remarks Section -->
        <div class="remarks">
            <p><strong>Note:</strong> {{ $po->Catatan }}</p>
            <p>This Purchase Order is subject to the Terms and Conditions attached.</p>
        </div>

        <!-- Signatures Section -->
        <div class="signatures">
            <div class="signature">
                <strong>Requested By</strong><br>
                {{ $po->requested_by }}
            </div>
            <div class="signature">
                <strong>Prepared By</strong><br>
                {{ $po->prepared_by }}
            </div>
            <div class="signature">
                <strong>Approved By</strong><br>
                {{ $po->approved_by }}
            </div>
        </div>
    </div>
</body>
</html>
