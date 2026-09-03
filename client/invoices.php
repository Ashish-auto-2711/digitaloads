<?php
define('PAGE_TITLE', 'My Invoices');
require_once __DIR__ . '/header.php';

$clientRecords = insforge()->select('clients', ['email' => $user['email']]);
$clientRecord = $clientRecords[0] ?? null;

$myOrders = [];
if ($clientRecord) {
    $myOrders = insforge()->select('orders', ['client_id' => $clientRecord['id']]);
}
usort($myOrders, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));
?>

<div style="margin-bottom: 1.8rem;">
    <h1 style="font-size: 1.8rem; margin: 0; font-weight: 800; color: var(--text-color);">📄 Download Official Invoices &amp; Receipts</h1>
    <p style="color: var(--text-muted); margin: 0.3rem 0 0; font-size: 0.9rem;">Access official GST-compliant digital invoices for tax &amp; billing records.</p>
</div>

<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden;">
    <div style="padding:1.2rem 1.4rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
        <h3 style="margin:0; font-size:1.1rem; font-weight:800;">Receipt &amp; Tax Documents</h3>
        <span class="badge-sticker badge-premium" style="font-size:0.75rem;"><?php echo count($myOrders); ?> Receipts</span>
    </div>
    <div class="table-scroll-wrapper">
        <table style="width:100%; border-collapse:collapse; font-size:0.88rem;">
            <thead>
                <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                    <th style="padding:0.85rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Invoice Ref</th>
                    <th style="padding:0.85rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Service Name</th>
                    <th style="padding:0.85rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Total Amount (incl. GST)</th>
                    <th style="padding:0.85rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Date</th>
                    <th style="padding:0.85rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($myOrders)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:3rem; color:var(--text-muted);">
                            No invoice records found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($myOrders as $o): ?>
                        <tr style="border-bottom:1px solid #f5f2ec;">
                            <td style="padding:0.9rem 1rem;">
                                <code style="font-size:0.82rem; font-weight:700; color:var(--primary-accent);">INV-<?php echo strtoupper(substr(md5($o['id']), 0, 8)); ?></code>
                            </td>
                            <td style="padding:0.9rem 1rem;">
                                <strong><?php echo htmlspecialchars($o['service_name']); ?></strong>
                            </td>
                            <td style="padding:0.9rem 1rem; font-weight:800; color:#27ae60;">
                                ₹<?php echo number_format($o['actual_price'] ?? 0, 0, '.', ','); ?>
                            </td>
                            <td style="padding:0.9rem 1rem; font-size:0.82rem; color:var(--text-muted);">
                                <?php echo !empty($o['created_at']) ? date('d M Y', strtotime($o['created_at'])) : '—'; ?>
                            </td>
                            <td style="padding:0.9rem 1rem;">
                                <a href="<?php echo APP_URL; ?>/admin/orders.php?view=<?php echo urlencode($o['id']); ?>" target="_blank" class="btn btn-primary btn-sm" style="font-size:0.75rem; padding:4px 12px; font-weight:700;">
                                    📄 View &amp; Print Invoice ↗
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
