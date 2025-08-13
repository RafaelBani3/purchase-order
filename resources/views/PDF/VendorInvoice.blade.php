<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $purchaseOrder->Kode_PO }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .invoice-box {
            max-width: 1000px;
            margin: auto;
            padding: 10px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-left {
            text-align: left;
        }
        .logo {
            max-width: 150px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f4f4f4;
        }
        .total-section td {
            font-weight: bold;
        }
    
        .signature {
            display: flex;
            justify-content: space-between;
            width: 100%;
            text-align: center;
        }
        .signature div {
            text-align: center;
            flex: 1;
        }
    </style>
</head>
<body>

    <div class="invoice-box">
        <table>
            <tr>
                <div class="header">
                    <div class="text-center">
                        <h2>{{ $purchaseOrder->Vendor->Nama_Vendor }}</h2>
                        <p>{{ $purchaseOrder->Vendor->Alamat_Vendor }}</p>
                    </div>
                </div>
            </tr>
        </table>
        <table>
            <tr>
                <td>
                    <h2 class="text-center">Your Logo Here</h2>
                </td>
                <td class="text-right">
                    <h2>SALES INVOICE</h2>
                    <p><strong>Invoice No:</strong> 
                        @php
                            // Ambil kode PO (misalnya PT-0001-II-2025)
                            $kodePO = $purchaseOrder->Kode_PO;
    
                            // Ambil bagian angka 4 digit dari Kode PO (misalnya 0001 dari PT-0001-II-2025)
                            preg_match('/-(\d{4})-/', $kodePO, $matches);
                            $poNumber = $matches[1] ?? '0000';  // Jika tidak ditemukan, gunakan '0000' sebagai default
    
                            // Cek apakah ada invoice yang sudah menggunakan nomor PO tersebut
                            $existingInvoice = \App\Models\PurchaseOrder::where('Kode_PO', 'like', '%-' . $poNumber . '%')->count();
    
                            // Jika sudah ada invoice dengan nomor PO yang sama, increment nomor invoice
                            if ($existingInvoice > 0) {
                                // Increment nomor invoice
                                $poNumber = str_pad($existingInvoice, 4, '0', STR_PAD_LEFT);
                            }
    
                            // Ambil singkatan nama vendor
                            $vendorShortName = strtoupper(substr($purchaseOrder->vendor->Nama_Vendor, 0, 2));
    
                            // Format bulan dan tahun
                            $month = strtoupper(\Carbon\Carbon::parse($purchaseOrder->created_at)->format('m')); // Bulan 2 digit
                            $year = substr(\Carbon\Carbon::parse($purchaseOrder->created_at)->format('Y'), -2); // Tahun 2 digit
    
                            // Gabungkan semua bagian untuk nomor invoice
                            $invoiceNumber = "{$vendorShortName}/{$poNumber}/INV/{$month}/{$year}";
                        @endphp
                        {{ $invoiceNumber }}
                    </p>                    
                    <p><strong>Purchase Orders Date:</strong> {{ \Carbon\Carbon::parse($purchaseOrder->Tanggal_PO_Dibuat)->format('d-m-Y') }}</p>
                </td>
            </tr>
        </table>
    
        <table>
            <tr>
                <td>
                    <strong>Bill To:</strong><br>
                    {{ $purchaseOrder->Project_Name }}<br>
                    {{ $purchaseOrder->Alamat_Perusahaan }}<br>
                </td>
                <td class="text-right">
                    <strong>Ship To:</strong><br>
                    {{ $purchaseOrder->Project_Name }}<br>
                    {{ $purchaseOrder->Alamat_Perusahaan }}<br>
                </td>
            </tr>
        </table>
    
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Item Description</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseOrder->details as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $detail->Nama_Barang }}</td>
                    <td class="text-center">{{ $detail->Jumlah_Barang }} {{ $detail->masterBarang->Satuan }}</td>
                    <td class="text-right">Rp {{ number_format($detail->Harga_Barang, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->Total_Harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-section">
                    <td colspan="4" class="text-right">Subtotal:</td>
                    <td class="text-right">Rp {{ number_format($purchaseOrder->details->sum('Total_Harga'), 0, ',', '.') }}</td>
                </tr>
                <tr class="total-section">
                    <td colspan="4" class="text-right">Discount:</td>
                    <td class="text-right">Rp {{ number_format($purchaseOrder->Discount, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-section">
                    <td colspan="4" class="text-right">VAT (12%):</td>
                    <td class="text-right">Rp {{ number_format($purchaseOrder->VAT, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-right"><strong>Shipping Cost:</strong></td>
                    <td class="text-right">Rp {{ number_format($purchaseOrder->Shipping_Cost, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-section">
                    <td colspan="4" class="text-right">Grand Total:</td>
                    <td class="text-right">Rp {{ number_format($purchaseOrder->Grand_Total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    
        <p><strong>Pesan:</strong><br>Silahkan transfer ke rekening: XXXXXXX BCA a/n PT. ABC</p>
    
        <!-- Signature Section -->
        <table>
            <tr>
                <td style="text-align: center;">
                    <p>Hormat Kami</p>
                    <p>Finance</p>
                </td>
                <td style="text-align: center;">
                    <p>Hormat Kami</p>
                    <p>Procurement</p>
                </td>
                <td style="text-align: center;">
                    <p>Hormat Kami</p>
                    <p>Manager</p>
                </td>
            </tr>
            <tr>
                <td style="text-align: center;">
                    <p>Signature 1</p>
                </td>
                <td style="text-align: center;">
                    <p>Signature 2</p>
                </td>
                <td style="text-align: center;">
                    <p>Signature 3</p>
                </td>
            </tr>
        </table>
    </div>
    

</body>
</html>
