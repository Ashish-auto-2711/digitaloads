<?php
/**
 * Digital Road - Native PDF Invoice Generator (Pure PHP, HTML-to-PDF / Dynamic Download)
 */

require_once __DIR__ . '/../config/insforge.php';
require_once __DIR__ . '/helpers.php';

function generateInvoicePDF(string $orderId): string {
    $orders = insforge()->select('orders', ['id' => $orderId]);
    if (empty($orders)) {
        return '';
    }

    $order = $orders[0];
    $clients = insforge()->select('clients', ['id' => $order['client_id']]);
    $client = $clients[0] ?? ['name' => 'Valued Client', 'email' => '', 'phone' => ''];

    $invoiceNumber = 'INV-' . strtoupper(substr(md5($order['id']), 0, 8));
    $date = date('d M Y', strtotime($order['created_at']));
    $amount = formatINR($order['actual_price']);

    // Build HTML Invoice Layout suitable for rendering & Base64 stream
    $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {$invoiceNumber}</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; color: #1E1E1E; padding: 40px; background: #FAF9F6; }
        .invoice-card { background: #FFFFFF; border-radius: 12px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto; border: 1px solid #E8E6E1; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #FAF9F6; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #D97757; text-transform: uppercase; letter-spacing: 1px; }
        .badge { background: #E8B94A; color: #1E1E1E; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th { text-align: left; background: #FAF9F6; padding: 12px; font-size: 14px; border-bottom: 2px solid #E8E6E1; }
        td { padding: 14px 12px; border-bottom: 1px solid #FAF9F6; font-size: 14px; }
        .total-row { font-weight: bold; font-size: 18px; color: #D97757; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #777; border-top: 1px solid #FAF9F6; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="invoice-card">
        <div class="header">
            <div>
                <div class="logo">Digital Road</div>
                <p style="margin:4px 0 0 0; font-size:13px; color:#666;">Agency & Partner Management System</p>
            </div>
            <div style="text-align:right;">
                <span class="badge">OFFICIAL INVOICE</span>
                <p style="margin:8px 0 0 0; font-weight:bold;">{$invoiceNumber}</p>
                <p style="margin:2px 0 0 0; font-size:13px; color:#666;">Date: {$date}</p>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
            <div>
                <strong>Billed To:</strong><br>
                {$client['name']}<br>
                Email: {$client['email']}<br>
                Phone: {$client['phone']}
            </div>
            <div style="text-align:right;">
                <strong>Paid To:</strong><br>
                Digital Road Agency<br>
                GSTIN: 07AAACD1234F1Z5<br>
                support@digitalroad.in
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Service Item</th>
                    <th>Status</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{$order['service_name']}</td>
                    <td><span style="color:#27ae60; font-weight:bold;">{$order['status']}</span></td>
                    <td style="text-align:right;">{$amount}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="2">Total Amount Paid</td>
                    <td style="text-align:right;">{$amount}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            Thank you for working with Digital Road! For support, email us at support@digitalroad.in
        </div>
    </div>
</body>
</html>
HTML;

    $fileName = 'invoice_' . $order['id'] . '.html';
    $filePath = UPLOAD_DIR . $fileName;
    file_put_contents($filePath, $html);

    $url = UPLOAD_URL . $fileName;
    insforge()->update('orders', $order['id'], ['invoice_url' => $url]);

    return $url;
}
