<?php
define('PAGE_TITLE', 'My Clients & Claims');
require_once __DIR__ . '/header.php';

$msg = '';

// Handle offline payment claim toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim_order_id'])) {
    $claimOrderId = $_POST['claim_order_id'];
    $orders = insforge()->select('orders', ['id' => $claimOrderId]);
    if (!empty($orders)) {
        $ord = $orders[0];
        $commissionAmount = calculateCommission($ord['actual_price'], $partner['commission_percentage']);

        $existingComms = insforge()->select('partner_commissions', ['order_id' => $claimOrderId]);
        if (empty($existingComms)) {
            insforge()->insert('partner_commissions', [
                'id' => 'pc-' . uniqid(),
                'order_id' => $claimOrderId,
                'partner_id' => $user['id'],
                'commission_amount' => $commissionAmount,
                'is_payment_claimed' => true,
                'is_admin_approved' => false,
                'claimed_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            insforge()->update('partner_commissions', $existingComms[0]['id'], [
                'is_payment_claimed' => true,
                'claimed_at' => date('Y-m-d H:i:s')
            ]);
        }
        $msg = "Offline payment claimed! Admin has been notified to verify offline payment.";
    }
}

// Fetch partner's clients & orders
$myClients = insforge()->select('clients', ['referred_by_partner_id' => $user['id']]);
$myOrders = insforge()->select('orders', ['partner_id' => $user['id']]);

$ordersByClient = [];
foreach ($myOrders as $o) {
    $ordersByClient[$o['client_id']][] = $o;
}

$allCommissions = insforge()->select('partner_commissions', ['partner_id' => $user['id']]);
$commissionsByOrder = [];
foreach ($allCommissions as $c) {
    $commissionsByOrder[$c['order_id']] = $c;
}
?>

<h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">My Clients & Offline Claims</h1>
<p style="color: var(--text-muted); margin-bottom: 2rem;">Track client project statuses and check the payment claim box when client completes payment.</p>

<?php if (!empty($msg)): ?>
    <div style="background: rgba(39, 174, 96, 0.15); color: #27ae60; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Client Name</th>
                <th>Contact</th>
                <th>Service Name</th>
                <th>Client Price</th>
                <th>Partner Commission</th>
                <th>Status</th>
                <th>Offline Payment Claim</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($myClients)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        No clients registered yet. <a href="<?php echo APP_URL; ?>/partner/add-client.php">Add your first client lead</a>.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($myClients as $c): ?>
                    <?php 
                        $clientOrders = $ordersByClient[$c['id']] ?? [];
                        if (empty($clientOrders)) {
                            $clientOrders = [[
                                'id' => 'no-order',
                                'service_name' => $c['service_type'],
                                'actual_price' => 15000,
                                'status' => 'Enquiry'
                            ]];
                        }
                    ?>
                    <?php foreach ($clientOrders as $ord): ?>
                        <?php 
                            $commRecord = $commissionsByOrder[$ord['id']] ?? null;
                            $isClaimed = $commRecord['is_payment_claimed'] ?? false;
                            $isApproved = $commRecord['is_admin_approved'] ?? false;
                            $expectedComm = calculateCommission($ord['actual_price'], $partner['commission_percentage']);
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                            <td style="font-size: 0.85rem;">
                                <?php echo htmlspecialchars($c['email']); ?><br>
                                <span style="color: var(--text-muted);"><?php echo htmlspecialchars($c['phone']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($ord['service_name']); ?></td>
                            <td><?php echo formatINR($ord['actual_price']); ?></td>
                            <td><strong style="color: var(--primary-accent);"><?php echo formatINR($expectedComm); ?></strong> (<?php echo number_format($partner['commission_percentage'],0); ?>%)</td>
                            <td>
                                <span style="padding: 3px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: bold; background: #FAF9F6; border: 1px solid var(--border-color);">
                                    <?php echo $ord['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($isApproved): ?>
                                    <span style="color: #27ae60; font-weight: bold;">✔️ Admin Approved</span>
                                <?php elseif ($isClaimed): ?>
                                    <span style="color: var(--secondary-accent); font-weight: bold;">⏳ Verification Pending</span>
                                <?php else: ?>
                                    <form method="POST" action="">
                                        <input type="hidden" name="claim_order_id" value="<?php echo $ord['id']; ?>">
                                        <button type="submit" class="btn btn-secondary btn-sm">
                                            ☑️ Tick Payment Claimed
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
