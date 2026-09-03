<?php
define('PAGE_TITLE', 'Dashboard');
require_once __DIR__ . '/header.php';

// Fetch Core InsForge Collections
$orders      = insforge()->select('orders');
$clients     = insforge()->select('clients');
$partners    = insforge()->select('partners');
$commissions = insforge()->select('partner_commissions');
$users       = insforge()->select('users');

$usersMap = [];
foreach ($users as $u) $usersMap[$u['id']] = $u;

// Key Financial & Platform Metrics
$totalRevenue   = 0;
$completedVal   = 0;
foreach ($orders as $o) {
    $price = (float) ($o['actual_price'] ?? 0);
    $totalRevenue += $price;
    if (($o['status'] ?? '') === 'Completed') {
        $completedVal += $price;
    }
}

$totalOrders    = count($orders);
$totalEnquiries = count($clients);
$totalPartners  = count($partners);
$totalUsers     = count($users);

$pendingApprovals = 0;
foreach ($partners as $p) {
    if (empty($p['is_approved']) && ($p['status'] ?? '') !== 'approved') $pendingApprovals++;
}

$pendingOrders    = count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'Pending Verification'));
$completedOrders  = count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'Completed'));
$inProgressOrders = count(array_filter($orders, fn($o) => strpos(strtolower($o['status'] ?? ''), 'progress') !== false));

$pendingCommissions = 0;
foreach ($commissions as $c) {
    if (!empty($c['is_payment_claimed']) && empty($c['is_admin_approved'])) $pendingCommissions++;
}

// Recent Collections (Sorted newest first)
usort($orders, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
$recentOrders = array_slice($orders, 0, 5);

usort($clients, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
$recentEnquiries = array_slice($clients, 0, 5);

usort($partners, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
$recentPartners = array_slice($partners, 0, 4);

$clientsMap = [];
foreach ($clients as $c) $clientsMap[$c['id']] = $c;

function statusPill($s) {
    $map = [
        'Pending Verification' => ['#fff3cd','#856404'],
        'Contacted'            => ['#cce5ff','#004085'],
        'In Progress'          => ['#d4edda','#155724'],
        'Completed'            => ['#d1e7dd','#0f5132'],
        'Cancelled'            => ['#f8d7da','#721c24'],
        'new_lead'             => ['#f0f0f0','#333'],
    ];
    $c = $map[$s] ?? ['#f0f0f0','#555'];
    return "<span style='padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:800; background:{$c[0]}; color:{$c[1]};'>$s</span>";
}
?>

<!-- ─── DESKTOP HEADER & QUICK ACTIONS BANNER ────────────────────────────── -->
<div style="background: linear-gradient(135deg, #1E1E1E 0%, #2D2D2D 100%); color: #FFF; border-radius: 20px; padding: 1.8rem 2rem; margin-bottom: 1.8rem; box-shadow: 0 10px 30px rgba(0,0,0,0.12); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.2rem;">
    <div>
        <div style="display:flex; align-items:center; gap:0.6rem; margin-bottom:0.4rem;">
            <span class="badge-sticker badge-sales-god" style="font-size:0.7rem; letter-spacing:1px;">MISSION CONTROL</span>
            <span style="font-size:0.8rem; color:rgba(255,255,255,0.6);"><?php echo date('l, d F Y'); ?></span>
        </div>
        <h1 style="font-size: 1.8rem; margin: 0; font-weight: 900; color: #FFF;">
            Welcome back, <?php echo htmlspecialchars($currentUser['name'] ?? 'Admin'); ?> 👋
        </h1>
        <p style="color: rgba(255,255,255,0.7); margin: 0.3rem 0 0; font-size: 0.9rem;">
            Digitaload Agency Platform Operations &amp; Real-time Analytics
        </p>
    </div>
    <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
        <a href="<?php echo APP_URL; ?>/admin/enquiries.php?tab=users" class="btn" style="background:var(--secondary-accent); color:#1E1E1E; font-weight:800;">
            👥 Users Directory (<?php echo $totalUsers; ?>)
        </a>
    </div>
</div>

<!-- ─── 4-COLUMN METRIC CARDS GRID ───────────────────────────────────────── -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.3rem; margin-bottom: 1.8rem;">
    
    <!-- Stat 1: Revenue -->
    <div style="background: #FFF; border: 1px solid var(--border-color); border-radius: 18px; padding: 1.4rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:800; text-transform:uppercase; letter-spacing:0.5px;">Total Revenue</span>
            <div style="width:36px; height:36px; border-radius:10px; background:rgba(39,174,96,0.12); color:#27ae60; display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:bold;">💰</div>
        </div>
        <div style="font-size: 1.9rem; font-weight: 900; color: #27ae60; line-height: 1;">₹<?php echo number_format($totalRevenue, 0, '.', ','); ?></div>
        <div style="margin-top:0.8rem; font-size:0.78rem; color:var(--text-muted); display:flex; justify-content:space-between; align-items:center; border-top:1px solid #f5f2ec; padding-top:0.5rem;">
            <span>Realized Revenue</span>
            <a href="<?php echo APP_URL; ?>/admin/orders.php" style="color:var(--primary-accent); font-weight:700; text-decoration:none;">Details →</a>
        </div>
    </div>

    <!-- Stat 2: Total Orders -->
    <div style="background: #FFF; border: 1px solid var(--border-color); border-radius: 18px; padding: 1.4rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:800; text-transform:uppercase; letter-spacing:0.5px;">Total Orders</span>
            <div style="width:36px; height:36px; border-radius:10px; background:rgba(217,119,87,0.12); color:var(--primary-accent); display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:bold;">📦</div>
        </div>
        <div style="font-size: 1.9rem; font-weight: 900; color: var(--primary-accent); line-height: 1;"><?php echo $totalOrders; ?></div>
        <div style="margin-top:0.8rem; font-size:0.78rem; color:var(--text-muted); display:flex; justify-content:space-between; align-items:center; border-top:1px solid #f5f2ec; padding-top:0.5rem;">
            <span><?php echo $pendingOrders; ?> Pending Verification</span>
            <a href="<?php echo APP_URL; ?>/admin/orders.php" style="color:var(--primary-accent); font-weight:700; text-decoration:none;">View All →</a>
        </div>
    </div>

    <!-- Stat 3: User Enquiries -->
    <div style="background: #FFF; border: 1px solid var(--border-color); border-radius: 18px; padding: 1.4rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:800; text-transform:uppercase; letter-spacing:0.5px;">User Enquiries</span>
            <div style="width:36px; height:36px; border-radius:10px; background:rgba(232,185,74,0.15); color:#b78103; display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:bold;">📩</div>
        </div>
        <div style="font-size: 1.9rem; font-weight: 900; color: var(--secondary-accent); line-height: 1;"><?php echo $totalEnquiries; ?></div>
        <div style="margin-top:0.8rem; font-size:0.78rem; color:var(--text-muted); display:flex; justify-content:space-between; align-items:center; border-top:1px solid #f5f2ec; padding-top:0.5rem;">
            <span>Checkout Leads</span>
            <a href="<?php echo APP_URL; ?>/admin/enquiries.php" style="color:var(--primary-accent); font-weight:700; text-decoration:none;">View All →</a>
        </div>
    </div>

    <!-- Stat 4: Active Partners -->
    <div style="background: #FFF; border: 1px solid var(--border-color); border-radius: 18px; padding: 1.4rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.6rem;">
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:800; text-transform:uppercase; letter-spacing:0.5px;">Active Partners</span>
            <div style="width:36px; height:36px; border-radius:10px; background:rgba(52,152,219,0.12); color:#3498db; display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:bold;">🤝</div>
        </div>
        <div style="font-size: 1.9rem; font-weight: 900; color: #3498db; line-height: 1;"><?php echo $totalPartners; ?></div>
        <div style="margin-top:0.8rem; font-size:0.78rem; color:var(--text-muted); display:flex; justify-content:space-between; align-items:center; border-top:1px solid #f5f2ec; padding-top:0.5rem;">
            <span><?php echo $pendingApprovals; ?> Pending Approvals</span>
            <a href="<?php echo APP_URL; ?>/admin/partners.php?tab=applications" style="color:var(--primary-accent); font-weight:700; text-decoration:none;">Review →</a>
        </div>
    </div>

</div>

<!-- ─── ALERT BADGES ────────────────────────────────────────────────────────── -->
<?php if ($pendingOrders > 0 || $pendingApprovals > 0 || $pendingCommissions > 0): ?>
<div style="display:flex; gap:0.8rem; flex-wrap:wrap; margin-bottom:1.8rem;">
    <?php if ($pendingOrders > 0): ?>
    <a href="<?php echo APP_URL; ?>/admin/orders.php" style="background:#fff3cd; color:#856404; border:1px solid #ffc107; border-radius:12px; padding:0.7rem 1.2rem; font-size:0.85rem; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem;">
        ⏳ <?php echo $pendingOrders; ?> Orders Pending Verification
    </a>
    <?php endif; ?>
    <?php if ($pendingApprovals > 0): ?>
    <a href="<?php echo APP_URL; ?>/admin/partners.php?tab=applications" style="background:#cce5ff; color:#004085; border:1px solid #3498db; border-radius:12px; padding:0.7rem 1.2rem; font-size:0.85rem; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem;">
        📋 <?php echo $pendingApprovals; ?> Partner Applications to Review
    </a>
    <?php endif; ?>
    <?php if ($pendingCommissions > 0): ?>
    <a href="<?php echo APP_URL; ?>/admin/payments.php" style="background:#f8d7da; color:#721c24; border:1px solid #e74c3c; border-radius:12px; padding:0.7rem 1.2rem; font-size:0.85rem; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:0.5rem;">
        💳 <?php echo $pendingCommissions; ?> Commission Claims Pending
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ─── 2-COLUMN DESKTOP GRID: RECENT ORDERS & ENQUIRIES ───────────────────── -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 1.5rem; margin-bottom: 1.8rem;">

    <!-- Recent Orders Card -->
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:18px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <div style="padding:1.2rem 1.4rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center; background:#FAF9F6;">
            <h3 style="margin:0; font-size:1.05rem; font-weight:800; color:var(--text-color);">📦 Recent Orders &amp; Checkouts</h3>
            <a href="<?php echo APP_URL; ?>/admin/orders.php" style="font-size:0.82rem; color:var(--primary-accent); font-weight:700; text-decoration:none;">View All Orders →</a>
        </div>
        <?php if (empty($recentOrders)): ?>
            <div style="padding:3rem 1.5rem; text-align:center; color:var(--text-muted);">
                <div style="font-size:2.5rem; margin-bottom:0.5rem;">📦</div>
                <div style="font-size:0.95rem; font-weight:600;">No orders placed yet.</div>
            </div>
        <?php else: ?>
            <div style="display:flex; flex-direction:column;">
                <?php foreach ($recentOrders as $o):
                    $cl = $clientsMap[$o['client_id']] ?? null;
                ?>
                <div style="padding:1rem 1.4rem; border-bottom:1px solid #f5f2ec; display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <strong style="font-size:0.92rem; color:var(--text-color);"><?php echo htmlspecialchars($cl['name'] ?? 'Client'); ?></strong>
                        <div style="font-size:0.8rem; color:var(--text-muted); margin-top:2px;"><?php echo htmlspecialchars($o['service_name']); ?></div>
                        <div style="font-size:0.72rem; color:var(--text-muted); margin-top:2px;"><?php echo !empty($o['created_at']) ? date('d M Y, h:i A', strtotime($o['created_at'])) : 'Recent'; ?></div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-weight:900; color:#27ae60; font-size:0.95rem;">₹<?php echo number_format($o['actual_price'] ?? 0, 0, '.', ','); ?></div>
                        <div style="margin-top:0.3rem;"><?php echo statusPill($o['status'] ?? 'Pending'); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Enquiries Card -->
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:18px; overflow:hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <div style="padding:1.2rem 1.4rem; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center; background:#FAF9F6;">
            <h3 style="margin:0; font-size:1.05rem; font-weight:800; color:var(--text-color);">📩 Recent Form &amp; Lead Inquiries</h3>
            <a href="<?php echo APP_URL; ?>/admin/enquiries.php" style="font-size:0.82rem; color:var(--primary-accent); font-weight:700; text-decoration:none;">View All Inquiries →</a>
        </div>
        <?php if (empty($recentEnquiries)): ?>
            <div style="padding:3rem 1.5rem; text-align:center; color:var(--text-muted);">
                <div style="font-size:2.5rem; margin-bottom:0.5rem;">📩</div>
                <div style="font-size:0.95rem; font-weight:600;">No enquiries submitted yet.</div>
            </div>
        <?php else: ?>
            <div style="display:flex; flex-direction:column;">
                <?php foreach ($recentEnquiries as $c): ?>
                <div style="padding:1rem 1.4rem; border-bottom:1px solid #f5f2ec; display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <strong style="font-size:0.92rem; color:var(--text-color);"><?php echo htmlspecialchars($c['name']); ?></strong>
                        <div style="font-size:0.8rem; color:var(--text-muted); margin-top:2px;"><?php echo htmlspecialchars($c['service_type'] ?? 'General Inquiry'); ?></div>
                        <div style="font-size:0.72rem; color:var(--text-muted); margin-top:2px;"><?php echo !empty($c['created_at']) ? date('d M Y, h:i A', strtotime($c['created_at'])) : 'Recent'; ?></div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:0.82rem; font-weight:600; color:var(--text-color);"><?php echo htmlspecialchars($c['phone'] ?? ''); ?></div>
                        <div style="margin-top:0.3rem;"><?php echo statusPill($c['status'] ?? 'new_lead'); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- ─── 2-COLUMN DESKTOP GRID: ORDER STATUS SUMMARY & PARTNERS ───────────── -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 1.5rem; margin-bottom: 1.8rem;">

    <!-- Order Status Progress Breakdown -->
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:18px; padding:1.4rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h3 style="margin:0 0 1.2rem; font-size:1.05rem; font-weight:800; color:var(--text-color);">📊 Fulfillment &amp; Status Breakdown</h3>
        <?php
        $statusBreakdown = [
            'Pending Verification' => ['#f39c12', $pendingOrders],
            'In Progress'          => ['#3498db', $inProgressOrders],
            'Completed'            => ['#27ae60', $completedOrders],
            'Cancelled'            => ['#e74c3c', count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'Cancelled'))],
        ];
        foreach ($statusBreakdown as $label => [$color, $count]):
            $pct = $totalOrders > 0 ? round(($count / $totalOrders) * 100) : 0;
        ?>
        <div style="margin-bottom:1.1rem;">
            <div style="display:flex; justify-content:space-between; font-size:0.88rem; margin-bottom:0.4rem;">
                <span style="font-weight:700; color:var(--text-color);"><?php echo $label; ?></span>
                <span style="font-weight:900; color:<?php echo $color; ?>;"><?php echo $count; ?> (<?php echo $pct; ?>%)</span>
            </div>
            <div style="background:#f0ede6; border-radius:20px; height:8px; overflow:hidden;">
                <div style="background:<?php echo $color; ?>; width:<?php echo $pct; ?>%; height:8px; border-radius:20px; transition:width 0.5s;"></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Certified Partner Network -->
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:18px; padding:1.4rem; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem;">
            <h3 style="margin:0; font-size:1.05rem; font-weight:800; color:var(--text-color);">🤝 Partner Network Status</h3>
            <a href="<?php echo APP_URL; ?>/admin/partners.php?tab=applications" style="font-size:0.82rem; color:var(--primary-accent); font-weight:700; text-decoration:none;">Manage Network →</a>
        </div>
        <?php if (empty($recentPartners)): ?>
            <div style="text-align:center; color:var(--text-muted); font-size:0.9rem; padding:2rem;">No partners registered yet.</div>
        <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:0.8rem;">
            <?php foreach ($recentPartners as $p):
                $pu = $usersMap[$p['user_id']] ?? null;
                $isApproved = !empty($p['is_approved']) || ($p['status'] ?? '') === 'approved';
            ?>
            <div style="display:flex; justify-content:space-between; align-items:center; padding:0.6rem 0; border-bottom:1px solid #f5f2ec;">
                <div>
                    <strong style="font-size:0.9rem; color:var(--text-color);"><?php echo htmlspecialchars($pu['name'] ?? 'Partner'); ?></strong>
                    <div style="font-size:0.75rem; color:var(--text-muted);"><?php echo htmlspecialchars($p['city'] ?? ''); ?>, <?php echo htmlspecialchars($p['state'] ?? ''); ?></div>
                </div>
                <div>
                    <?php if ($isApproved): ?>
                        <span style="background:#d1e7dd; color:#0f5132; padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:800;">✅ Certified</span>
                    <?php else: ?>
                        <a href="<?php echo APP_URL; ?>/admin/partners.php?tab=applications" style="background:#fff3cd; color:#856404; padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:800; text-decoration:none;">⏳ Pending Review</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- ─── SYSTEM HEALTH FOOTER STRIP ───────────────────────────────────────── -->
<div style="background:#FAF9F6; border:1px solid var(--border-color); border-radius:14px; padding:0.9rem 1.4rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.8rem; font-size:0.8rem; color:var(--text-muted);">
    <div style="display:flex; gap:1.2rem; align-items:center; flex-wrap:wrap;">
        <span>🟢 InsForge BaaS Backend: <strong>Connected</strong></span>
        <span>🌐 Geo Currency Engine: <strong>INR (1x) &amp; USD (3x International)</strong></span>
        <span>🧾 GST Calculation Rate: <strong>18% Active</strong></span>
    </div>
    <div>Digitaload Mission Control System</div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
