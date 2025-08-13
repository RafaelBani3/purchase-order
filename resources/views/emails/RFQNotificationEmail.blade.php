<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFQ Notification</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 5px;">
        <h2 style="color: #333;">RFQ Baru Telah Dibuat</h2>
        <p>Halo,</p>
        <p>Sebuah RFQ baru telah dibuat dengan detail berikut:</p>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;"><strong>Kode PR</strong></td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $kodePR }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;"><strong>Kode RFQ</strong></td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $kodeRFQ }}</td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 8px; border: 1px solid #ddd;">
                    <a href="{{ url('/Admin/RFQ/' . $kodeRFQ) }}" 
                       style="display: inline-block; padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">
                        Lihat Detail RFQ
                    </a>
                </td>
            </tr>
        </table>
        <p>Terima kasih.</p>
    </div>
</body>
</html>
