<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order Disetujui</title>
</head>
<body>
    <h2>Purchase Order Disetujui</h2>
    
    <p>Halo,</p>
    <p>Purchase Order dengan kode <strong>{{ $purchaseOrder->Kode_PO }}</strong> telah disetujui.</p>
    
    <h3>Detail PO</h3>
    <p><strong>Vendor:</strong> {{ $purchaseOrder->Kode_Vendor }}</p>
    <p><strong>Departement:</strong> {{ $purchaseOrder->Departement }}</p>
    <p><strong>Total Harga:</strong> Rp {{ number_format($purchaseOrder->Grand_Total, 0, ',', '.') }}</p>

    <h3>Barang yang Dipesan:</h3>
    <ul>
        @if ($purchaseOrder->items)
            @foreach ($purchaseOrder->items as $item)
                <li>{{ $item->Nama_Barang }} - 
                    {{ $item->Jumlah_Barang }} pcs 
                    (Rp {{ number_format($item->Harga_Barang, 0, ',', '.') }})
                </li>
            @endforeach
        @else
            <li>Tidak ada barang dalam PO ini.</li>
        @endif
    </ul>

    <p>Silakan proses pesanan ini sesuai kesepakatan.</p>
    <p>Terima kasih.</p>
</body>
</html>
