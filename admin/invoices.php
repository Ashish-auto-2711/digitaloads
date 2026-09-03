<?php
define('PAGE_TITLE', 'PDF Invoices');
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../includes/pdf_generator.php';

$msg = '';

if (isset($_GET['generate_order_id'])) {
    $pdfUrl = generateInvoicePDF($_GET['generate_order_id']);
    if (!empty($pdfUrl)) {
        $msg = "Official PDF Invoice generated! <a href='$pdfUrl' target='_blank' style='color:#27ae60; font-weight:bold;'>Click here to view/download Invoice</a>";
    }
}

$allOrders = insforge()->select('orders');
$allClients = insforge()->select('clients');
$clientsMap = [];
foreach ($allClients as $c) {
    $clientsMap[$c['id']] = $c;
}
?>

<h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Official PDF Invoice Generator</h1>
<p style="color: var(--text-muted); margin-bottom: 2rem;">Generate, view, and download native PDF invoices for agency clients.</p>

<?php if (!empty($msg)): ?>
    <div style="background: rgba(39, 174, 96, 0.15); color: #27ae60; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Order Reference</th>
                <th>Client Name</th>
                <th>Service Package</th>
                <th>Amount</th>
                <th>Generated Invoice</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($allOrders)): ?>
                <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No orders available for invoice generation.</td></tr>
            <?php else: ?>
                <?php foreach ($allOrders as $o): ?>
                    <?php $c = $clientsMap[$o['client_id']] ?? ['name' => 'Valued Client']; ?>
                    <tr>
                        <td><code><?php echo $o['id']; ?></code></td>
                        <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($o['service_name']); ?></td>
                        <td><?php echo formatINR($o['actual_price']); ?></td>
                        <td>
                            <?php if (!empty($o['invoice_url'])): ?>
                                <a href="<?php echo $o['invoice_url']; ?>" target="_blank" style="color: #27ae60; font-weight: bold;">
                                    📄 Download Invoice
                                </a>
                            <?php else: ?>
                                <span style="color: var(--text-light);">Not Generated</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?generate_order_id=<?php echo $o['id']; ?>" class="btn btn-primary btn-sm">
                                ⚙️ Generate PDF
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
