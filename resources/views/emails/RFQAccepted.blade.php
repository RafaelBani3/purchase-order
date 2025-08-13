<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFQ Accepted</title>
</head>
<body>
    <h1>RFQ Accepted by Admin</h1>
    <p>Dear {{ $rfqVendor->vendor->Nama_Vendor }},</p>

    <p>We are pleased to inform you that your RFQ has been accepted by our company.</p>

    <p><strong>RFQ Details:</strong></p>
    <table border="1">
        <tr>
            <th>Product Name</th>
            <th>Harga Barang Vendor</th>
            <th>Harga Tawar Admin</th>
        </tr>
        @foreach($rfqDetails as $detail)
            <tr>
                <td>{{ $detail->Nama_Barang }}</td>
                <td>{{ number_format($detail->Harga_Barang, 2) }}</td>
                <td>{{ number_format($detail->Harga_Barang, 2) }}</td>
            </tr>
        @endforeach
    </table>

    <p>Please proceed with the next steps.</p>

    <p>Best regards,</p>
    <p>Admin, {{ config('app.name') }}</p>
</body>
</html>
