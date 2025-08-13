<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Purchase Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 5px;
            overflow: hidden;
        }
        .email-header {
            background: #007BFF;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .email-body {
            padding: 20px;
        }
        .email-footer {
            background: #f1f1f1;
            padding: 10px;
            text-align: center;
            font-size: 12px;
            color: #555555;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        ul li {
            margin-bottom: 10px;
        }
        ul li strong {
            color: #007BFF;
        }
        .button {
            display: inline-block;
            padding: 10px 15px;
            color: #ffffff;
            background: #007BFF;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Notifikasi Purchase Request</h1>
        </div>
        <div class="email-body">
            <p>Dear Manager,</p>

            <p>Ada Purchase Request baru yang menunggu persetujuan:</p>

            <ul>
                <li><strong>Kode PR:</strong> {{ $purchaseRequest->Kode_PR }}</li>
                <li><strong>Project Name:</strong> {{ $purchaseRequest->Project_Name }}</li>
                <li><strong>Department:</strong> {{ $purchaseRequest->Departement }}</li>
                <li><strong>Tanggal Dibuat:</strong> {{ $purchaseRequest->Tanggal_Dibuat }}</li>
            </ul>

            <p>Silakan login ke sistem untuk memproses permintaan ini.</p>

            <a href="{{ url('http://127.0.0.1:8000/Manager/Purchase-Request/Approval') }}" class="button">Lihat Purchase Request</a>

            <p>Salam,</p>
            <p>Tim IT</p>
        </div>
        <div class="email-footer">
            <p>© {{ date('Y') }} PT. Pinang Coal Indonesia. Semua Hak Dilindungi.</p>
        </div>
    </div>
</body>
</html>
