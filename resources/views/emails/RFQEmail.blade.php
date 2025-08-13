<!DOCTYPE html>
<html>
<head>
    <title>RFQ Submitted</title>
</head>
<body>
    <h1>RFQ Submitted: {{ $penawaran->Kode_RFQ }}</h1>
    <p>Dear Vendor,</p>
    <p>Your RFQ has been submitted successfully. Here are the details:</p>
    <ul>
        @foreach ($details as $detail)
            <li>{{ $detail->Kode_Barang }} - Harga: {{ number_format($detail->Harga_Barang, 2) }} - Total: {{ number_format($detail->Total_Harga, 2) }}</li>
        @endforeach
    </ul>
    <p>Thank you.</p>
</body>
</html>
