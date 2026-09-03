<?php
define('PAGE_TITLE', 'My Dashboard');
require_once __DIR__ . '/header.php';

// $user is set by requireLogin() in header.php
$clientEmail = strtolower(trim($user['email'] ?? ''));
$clientId    = $user['id'] ?? '';

// Fetch orders matching this client
$allOrders = insforge()->select('orders') ?: [];
$myOrders  = array_values(array_filter($allOrders, function($o) use ($clientEmail, $clientId) {
    $oEmail = strtolower(trim($o['client_email'] ?? ''));
    $oCid   = $o['client_id'] ?? '';
    return ($oEmail === $clientEmail || $oCid === $clientId);
}));
usort($myOrders, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));

$totalInvested  = array_sum(array_column($myOrders, 'actual_price'));
$completedCount = count(array_filter($myOrders, fn($o) => strpos(strtolower($o['status']??''), 'complet') !== false));
$activeCount    = count($myOrders) - $completedCount;

function clientStatusPill($status) {
    $s = strtolower($status ?? 'pending');
    if (strpos($s, 'complet') !== false) {
        return '<span style="padding:4px 12px; border-radius:20px; font-size:0.78rem; font-weight:800; background:#d1e7dd; color:#0f5132;">✅ Completed</span>';
    } elseif (strpos($s, 'progress') !== false) {
        return '<span style="padding:4px 12px; border-radius:20px; font-size:0.78rem; font-weight:800; background:#cce5ff; color:#004085;">⚡ In Progress</span>';
    } else {
        return '<span style="padding:4px 12px; border-radius:20px; font-size:0.78rem; font-weight:800; background:#fff3cd; color:#856404;">⏳ Pending</span>';
    }
}
?>

<?php if ($isApprovedPartner): ?>
<!-- APPROVED PARTNER HERO BANNER -->
<div style="background:linear-gradient(135deg,#1E1E1E 0%,#2A2A2A 100%); border:1px solid var(--secondary-accent); border-radius:18px; padding:1.5rem 1.8rem; color:#fff; margin-bottom:2rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.2rem; box-shadow:0 10px 30px rgba(0,0,0,0.15);">
    <div>
        <div style="display:flex; align-items:center; gap:0.6rem; margin-bottom:0.4rem;">
            <span style="background:#27ae60; color:#fff; font-size:0.72rem; font-weight:800; padding:3px 10px; border-radius:20px;">✓ APPROVED AGENCY PARTNER</span>
            <span style="color:rgba(255,255,255,0.7); font-size:0.8rem;">Commission Tier: <strong>20% - 35%</strong></span>
        </div>
        <h3 style="margin:0; font-size:1.3rem; font-weight:800; color:#fff;">Welcome to your Dual Client &amp; Partner Hub!</h3>
        <p style="margin:0.3rem 0 0 0; color:rgba(255,255,255,0.75); font-size:0.88rem;">Access your Partner Commission Hub, submit client leads, or track order progress below.</p>
    </div>
    <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
        <a href="<?php echo APP_URL; ?>/partner/index.php" class="btn btn-primary" style="font-weight:800; padding:0.7rem 1.2rem; border-radius:12px;">🤝 Partner Dashboard ➔</a>
        <a href="<?php echo APP_URL; ?>/partner/add-client.php" class="btn btn-outline" style="color:#fff; border-color:rgba(255,255,255,0.4); font-weight:700; padding:0.7rem 1.2rem; border-radius:12px;">+ Submit Partner Order</a>
    </div>
</div>
<?php endif; ?>

<!-- PAGE HEADER -->
<div style="margin-bottom:1.8rem; display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:1.8rem; margin:0; font-weight:800; color:var(--text-color);">📦 My Dashboard</h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0; font-size:0.9rem;">Welcome back, <strong><?php echo htmlspecialchars($user['name'] ?? 'there'); ?></strong>! Track your projects &amp; orders below.</p>
    </div>
    <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-primary" style="font-weight:700; font-size:0.88rem; border-radius:12px; padding:0.7rem 1.4rem;">
        + Order New Service ↗
    </a>
</div>

<!-- STAT CARDS ROW -->
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:1.8rem;">
    <!-- Total Orders -->
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:16px; padding:1.3rem 1.4rem; box-shadow:0 2px 12px rgba(0,0,0,0.03); display:flex; flex-direction:column; gap:0.3rem;">
        <div style="font-size:1.6rem; line-height:1;">📦</div>
        <div style="font-size:0.73rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.5px; margin-top:0.4rem;">Total Orders</div>
        <div style="font-size:2rem; font-weight:900; color:var(--text-color); line-height:1.1;"><?php echo count($myOrders); ?></div>
    </div>
    <!-- Active Projects -->
    <div style="background:#fff; border:1px solid var(--border-color); border-top:3px solid var(--primary-accent); border-radius:16px; padding:1.3rem 1.4rem; box-shadow:0 2px 12px rgba(0,0,0,0.03); display:flex; flex-direction:column; gap:0.3rem;">
        <div style="font-size:1.6rem; line-height:1;">⚡</div>
        <div style="font-size:0.73rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.5px; margin-top:0.4rem;">Active Projects</div>
        <div style="font-size:2rem; font-weight:900; color:var(--primary-accent); line-height:1.1;"><?php echo $activeCount; ?></div>
    </div>
    <!-- Completed -->
    <div style="background:#fff; border:1px solid var(--border-color); border-top:3px solid #27ae60; border-radius:16px; padding:1.3rem 1.4rem; box-shadow:0 2px 12px rgba(0,0,0,0.03); display:flex; flex-direction:column; gap:0.3rem;">
        <div style="font-size:1.6rem; line-height:1;">✅</div>
        <div style="font-size:0.73rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.5px; margin-top:0.4rem;">Completed</div>
        <div style="font-size:2rem; font-weight:900; color:#27ae60; line-height:1.1;"><?php echo $completedCount; ?></div>
    </div>
    <!-- Total Invested -->
    <div style="background:#fff; border:1px solid var(--border-color); border-top:3px solid var(--secondary-accent); border-radius:16px; padding:1.3rem 1.4rem; box-shadow:0 2px 12px rgba(0,0,0,0.03); display:flex; flex-direction:column; gap:0.3rem;">
        <div style="font-size:1.6rem; line-height:1;">💰</div>
        <div style="font-size:0.73rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.5px; margin-top:0.4rem;">Total Invested</div>
        <div style="font-size:2rem; font-weight:900; color:var(--secondary-accent); line-height:1.1;"><?php echo formatINR($totalInvested); ?></div>
    </div>
</div>

<!-- QUICK ACTION CARDS -->
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.8rem;">
    <a href="<?php echo APP_URL; ?>/plans.php" style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.2rem 1.4rem; text-decoration:none; color:var(--text-color); display:flex; align-items:center; gap:1rem; transition:all 0.2s; box-shadow:0 2px 10px rgba(0,0,0,0.02);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.02)'">
        <div style="width:42px; height:42px; border-radius:12px; background:rgba(224,125,60,0.12); display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0;">🛒</div>
        <div>
            <div style="font-weight:800; font-size:0.92rem;">Buy New Service</div>
            <div style="font-size:0.77rem; color:var(--text-muted); margin-top:2px;">Browse plans & pricing</div>
        </div>
    </a>
    <a href="<?php echo APP_URL; ?>/client/orders.php" style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.2rem 1.4rem; text-decoration:none; color:var(--text-color); display:flex; align-items:center; gap:1rem; transition:all 0.2s; box-shadow:0 2px 10px rgba(0,0,0,0.02);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 10px rgba(0,0,0,0.02)'">
        <div style="width:42px; height:42px; border-radius:12px; background:rgba(3,70,148,0.10); display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0;">📋</div>
        <div>
            <div style="font-weight:800; font-size:0.92rem;">View All Orders</div>
            <div style="font-size:0.77rem; color:var(--text-muted); margin-top:2px;">Full billing history</div>
        </div>
    </a>
</div>

<!-- ORDERS TABLE CARD -->
<div style="background:#fff; border:1px solid var(--border-color); border-radius:18px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.03);">
    <div style="padding:1.3rem 1.6rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.8rem;">
        <div>
            <h3 style="font-size:1.05rem; font-weight:800; margin:0; color:var(--text-color);">📋 Your Orders &amp; Projects (<?php echo count($myOrders); ?>)</h3>
            <p style="font-size:0.78rem; color:var(--text-muted); margin:2px 0 0 0;">Real-time progress for all your Digitaload services</p>
        </div>
        <a href="<?php echo APP_URL; ?>/client/orders.php" style="font-size:0.8rem; font-weight:700; color:var(--primary-accent); text-decoration:none;">View All ➔</a>
    </div>

    <?php if (empty($myOrders)): ?>
        <div style="text-align:center; padding:3.5rem 1.5rem;">
            <div style="font-size:3rem; margin-bottom:0.8rem;">📁</div>
            <h4 style="margin:0 0 0.4rem; font-size:1.05rem; color:var(--text-color);">No active orders yet</h4>
            <p style="font-size:0.88rem; color:var(--text-muted); margin-bottom:1.4rem; max-width:400px; margin-left:auto; margin-right:auto;">Explore our digital web development, e-commerce, and AI automation packages to get started.</p>
            <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-primary" style="font-weight:800;">Browse Services &amp; Plans ➔</a>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.88rem;">
                <thead>
                    <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                        <th style="padding:0.85rem 1.2rem; text-align:left; font-size:0.72rem; text-transform:uppercase; color:var(--text-muted); letter-spacing:0.5px;">Service / Order ID</th>
                        <th style="padding:0.85rem 1.2rem; text-align:left; font-size:0.72rem; text-transform:uppercase; color:var(--text-muted); letter-spacing:0.5px;">Amount</th>
                        <th style="padding:0.85rem 1.2rem; text-align:left; font-size:0.72rem; text-transform:uppercase; color:var(--text-muted); letter-spacing:0.5px;">Status</th>
                        <th style="padding:0.85rem 1.2rem; text-align:left; font-size:0.72rem; text-transform:uppercase; color:var(--text-muted); letter-spacing:0.5px;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($myOrders as $o): ?>
                    <tr style="border-bottom:1px solid #f5f2ec; transition:background 0.15s;" onmouseover="this.style.background='#FAFAF7'" onmouseout="this.style.background='transparent'">
                        <td style="padding:1rem 1.2rem;">
                            <strong style="font-size:0.92rem; color:var(--text-color);"><?php echo htmlspecialchars($o['package_name'] ?? $o['service_name'] ?? 'Custom Project'); ?></strong><br>
                            <code style="font-size:0.72rem; color:var(--text-muted);"><?php echo htmlspecialchars($o['id'] ?? '—'); ?></code>
                        </td>
                        <td style="padding:1rem 1.2rem; font-weight:800; color:var(--primary-accent); font-size:0.98rem;">
                            <?php echo !empty($o['actual_price']) ? '₹' . number_format($o['actual_price'], 0) : 'Custom Quote'; ?>
                        </td>
                        <td style="padding:1rem 1.2rem;">
                            <?php echo clientStatusPill($o['status'] ?? 'pending'); ?>
                        </td>
                        <td style="padding:1rem 1.2rem; font-size:0.82rem; color:var(--text-muted);">
                            <?php echo !empty($o['created_at']) ? date('d M Y', strtotime($o['created_at'])) : '—'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
@media(max-width:768px) {
    div[style*="grid-template-columns:repeat(4,1fr)"],
    div[style*="grid-template-columns:repeat(3,1fr)"] {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}
@media(max-width:480px) {
    div[style*="grid-template-columns:repeat(4,1fr)"],
    div[style*="grid-template-columns:repeat(3,1fr)"] {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php require_once __DIR__ . '/footer.php'; ?>

