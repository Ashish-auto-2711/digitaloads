<?php
define('PAGE_TITLE', 'Commission Earnings');
require_once __DIR__ . '/header.php';

$myCommissions = insforge()->select('partner_commissions', ['partner_id' => $user['id']]);

$totalApproved = 0;
$totalPending = 0;
$totalUnclaimed = 0;

foreach ($myCommissions as $c) {
    if ($c['is_admin_approved']) {
        $totalApproved += $c['commission_amount'];
    } elseif ($c['is_payment_claimed']) {
        $totalPending += $c['commission_amount'];
    } else {
        $totalUnclaimed += $c['commission_amount'];
    }
}
?>

<h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Partner Commission Earnings</h1>
<p style="color: var(--text-muted); margin-bottom: 2rem;">Overview of claimed, verified, and offline paid commission payouts.</p>

<div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 2.5rem;">
    <div class="card">
        <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Approved Earnings</div>
        <div style="font-size: 2.2rem; font-weight: 800; color: #27ae60; margin-top: 0.5rem;"><?php echo formatINR($totalApproved); ?></div>
        <small style="color: var(--text-light);">Admin Verified Offline Payment</small>
    </div>

    <div class="card">
        <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Pending Verification</div>
        <div style="font-size: 2.2rem; font-weight: 800; color: var(--secondary-accent); margin-top: 0.5rem;"><?php echo formatINR($totalPending); ?></div>
        <small style="color: var(--text-light);">Claimed by you, awaiting admin verification</small>
    </div>

    <div class="card">
        <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Current Tier Rate</div>
        <div style="font-size: 2.2rem; font-weight: 800; color: var(--primary-accent); margin-top: 0.5rem;"><?php echo number_format($partner['commission_percentage'], 0); ?>%</div>
        <small style="color: var(--text-light);"><?php echo $badge['name']; ?></small>
    </div>
</div>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Commission ID</th>
                <th>Order Reference</th>
                <th>Commission Amount</th>
                <th>Claim Date</th>
                <th>Approval Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($myCommissions)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        No commission transactions recorded yet.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($myCommissions as $c): ?>
                    <tr>
                        <td><code><?php echo $c['id']; ?></code></td>
                        <td><code><?php echo $c['order_id']; ?></code></td>
                        <td><strong style="color: var(--primary-accent);"><?php echo formatINR($c['commission_amount']); ?></strong></td>
                        <td><?php echo date('d M Y, h:i A', strtotime($c['claimed_at'] ?? $c['created_at'] ?? 'now')); ?></td>
                        <td>
                            <?php if ($c['is_admin_approved']): ?>
                                <span style="color: #27ae60; font-weight: bold;">✔️ Approved & Paid</span>
                            <?php else: ?>
                                <span style="color: var(--secondary-accent); font-weight: bold;">⏳ Verification Pending</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
