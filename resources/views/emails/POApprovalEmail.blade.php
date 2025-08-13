<!-- resources/views/emails/purchase_order_approval.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Purchase Order Approval Request</title>
</head>
<body>
    <h1>Approval Request for Purchase Order: {{ $purchaseOrder->Kode_PO }}</h1>
    <p>Dear Manager,</p>
    <p>A new Purchase Order has been created and is awaiting your approval.</p>
    <ul>
        <li><strong>PO Code:</strong> {{ $purchaseOrder->Kode_PO }}</li>
        <li><strong>Vendor:</strong> {{ $purchaseOrder->Kode_Vendor }}</li>
        <li><strong>Total Amount:</strong> {{ number_format($purchaseOrder->Grand_Total, 2) }}</li>
        <li><strong>Created At:</strong> {{ $purchaseOrder->Tanggal_PO_Dibuat }}</li>
    </ul>
    <p>Please review the details and approve or reject the purchase order.</p>
    <p>Best regards,<br>Your Company</p>
</body>
</html>
