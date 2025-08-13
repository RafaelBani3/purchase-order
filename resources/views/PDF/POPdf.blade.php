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
                <td class="text-right">
                    <h2>Purchase Order</h2>   
                    <p><strong>Purchase Orders Number:</strong>{{ $purchaseOrder->Kode_PO }}</p>
                    <p><strong>Purchase Orders Date:</strong> {{ \Carbon\Carbon::parse($purchaseOrder->Tanggal_PO_Dibuat)->format('d-m-Y') }}</p>
                    <p><strong>Company Name</strong>{{ $purchaseOrder->Project_Name }}</p>
                    <p><strong>Departement</strong>{{ $purchaseOrder->Departement }}</p>
                </td>
                <td>
                    <h2 class="text-center">PT Pinang Coal Indonesia</h2>
                </td>
            </tr>
        </table>
    
        <table>
            <tr>
                <td style="max-width: 150px">
                    <strong>Invoice to Head Office - Account Payable :</strong><br>
                    {{ $purchaseOrder->Project_Name }}<br>
                    {{ $purchaseOrder->Alamat_Perusahaan }}<br>
                </td>
                <td class="text-left">
                    <strong>To:</strong><br>
                    {{ $purchaseOrder->Vendor->Nama_Vendor }}<br>
                    {{ $purchaseOrder->Vendor->Alamat_Vendor }}<br>
                    {{ $purchaseOrder->Vendor->PIC_Vendor }}-{{ $purchaseOrder->Vendor->No_Telp_Vendor }}<br>
                    {{ $purchaseOrder->Vendor->Email_Vendor }}<br>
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
    
        <p><strong>Important:</strong><br>Grand Total is fully inclusive PPh which will be deducted...</p>
    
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
