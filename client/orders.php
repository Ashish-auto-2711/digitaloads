<?php
define('PAGE_TITLE', 'My Orders & Invoices');
require_once __DIR__ . '/header.php';

$clientEmail = strtolower(trim($currentUser['email'] ?? ''));
$clientId    = $currentUser['id'] ?? '';

// Fetch all orders matching client email or user ID
$allOrders = insforge()->select('orders');
$clientOrders = array_values(array_filter($allOrders, function($o) use ($clientEmail, $clientId) {
    $oEmail = strtolower(trim($o['client_email'] ?? ''));
    $oCid   = $o['client_id'] ?? '';
    return ($oEmail === $clientEmail || $oCid === $clientId);
}));

usort($clientOrders, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

function clientStatusPill($status) {
    $s = strtolower($status ?? '');
    if (strpos($s, 'completed') !== false) {
        return '<span style="background:#d1e7dd; color:#0f5132; padding:4px 12px; border-radius:20px; font-weight:800; font-size:0.75rem;">✔️ Delivered &amp; Active</span>';
    }
    if (strpos($s, 'progress') !== false) {
        return '<span style="background:#cce5ff; color:#004085; padding:4px 12px; border-radius:20px; font-weight:800; font-size:0.75rem;">⚡ In Progress (5-Day Delivery)</span>';
    }
    return '<span style="background:#fff3cd; color:#856404; padding:4px 12px; border-radius:20px; font-weight:800; font-size:0.75rem;">⏳ Pending Verification</span>';
}
?>

<div style="max-width: 1050px; margin: 0 auto; padding-bottom: 4rem;">

    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-color); margin: 0 0 0.3rem 0;">
                📦 My Orders &amp; Project Billing
            </h1>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
                Track your active digital website builds, e-commerce deployments, and invoice history.
            </p>
        </div>
        <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-primary" style="font-weight: 800; font-size: 0.88rem; border-radius: 12px;">
            ➕ Order New Service ➔
        </a>
    </div>

    <!-- Active Orders Table / Cards -->
    <div style="background: #FFFFFF; border-radius: 20px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03); overflow: hidden;">
        <div style="padding: 1.4rem 1.6rem; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1.1rem; font-weight: 800; margin: 0; color: var(--text-color);">
                📋 Order History (<?php echo count($clientOrders); ?>)
            </h3>
            <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">100% Hostinger SSD Speed Guarantee</span>
        </div>

        <?php if (empty($clientOrders)): ?>
            <div style="text-align: center; padding: 4rem 1.5rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🛍️</div>
                <h3 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--text-color);">No Active Orders Found</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; max-width: 460px; margin: 0 auto 1.5rem auto;">
                    You don't have any active digital packages yet. Browse our sub-second engineered website packages to get started.
                </p>
                <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-primary" style="font-weight: 800; padding: 0.8rem 1.8rem;">
                    Explore Services &amp; Packages ➔
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table style="width: 100%; min-width: 580px; border-collapse: collapse; font-size: 0.88rem;">
                    <thead>
                        <tr style="background: #FAF9F6; border-bottom: 2px solid var(--border-color);">
                            <th style="padding: 0.9rem 1.2rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted);">Package / Order ID</th>
                            <th style="padding: 0.9rem 1.2rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted);">Amount Paid</th>
                            <th style="padding: 0.9rem 1.2rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted);">Status &amp; Delivery</th>
                            <th style="padding: 0.9rem 1.2rem; text-align: left; font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted);">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientOrders as $o): 
                            $priceDisplay = !empty($o['actual_price']) ? '₹' . number_format($o['actual_price'], 0) : 'Custom Quote';
                        ?>
                        <tr style="border-bottom: 1px solid #f5f2ec;">
                            <td style="padding: 1rem 1.2rem;">
                                <strong style="font-size: 0.95rem; color: var(--text-color);"><?php echo htmlspecialchars($o['package_name'] ?? $o['service_name'] ?? 'Custom Web Project'); ?></strong><br>
                                <code style="font-size: 0.75rem; color: var(--text-muted);"><?php echo htmlspecialchars($o['id'] ?? ''); ?></code>
                            </td>
                            <td style="padding: 1rem 1.2rem; font-weight: 800; color: var(--primary-accent); font-size: 1rem; white-space: nowrap;">
                                <?php echo $priceDisplay; ?>
                            </td>
                            <td style="padding: 1rem 1.2rem; white-space: nowrap;">
                                <?php echo clientStatusPill($o['status'] ?? 'Pending Verification'); ?>
                            </td>
                            <td style="padding: 1rem 1.2rem; font-size: 0.82rem; color: var(--text-muted); white-space: nowrap;">
                                <?php echo !empty($o['created_at']) ? date('d M Y', strtotime($o['created_at'])) : '—'; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>
