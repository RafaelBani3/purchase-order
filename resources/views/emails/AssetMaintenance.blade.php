<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Maintenance Aset</title>
</head>
<body>
    <h2>📢 Aset Dipindahkan ke Maintenance</h2>
    <p>Detail aset yang dipindahkan:</p>
    <ul>
        <li><strong>Kode Aset:</strong> {{ $asset->Kode_Asset }}</li>
        <li><strong>Nama Barang:</strong> {{ $asset->Nama_Barang }}</li>
        <li><strong>Departemen:</strong> {{ $asset->Departement }}</li>
        <li><strong>Jadwal Maintenance:</strong> {{ $asset->Tanggal_Jadwal_Maintenance }}</li>
    </ul>
    <p>Status maintenance saat ini: <strong>Dalam Proses</strong>.</p>
    <p>Terima kasih.</p>
</body>
</html>
