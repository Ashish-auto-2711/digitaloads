<?php
define('PAGE_TITLE', 'Dashboard');
require_once __DIR__ . '/header.php';

$myClients     = insforge()->select('clients', ['referred_by_partner_id' => $user['id']]);
$myOrders      = insforge()->select('orders',  ['partner_id' => $user['id']]);
$myCommissions = insforge()->select('partner_commissions', ['partner_id' => $user['id']]);
$allPartners   = insforge()->select('partners');

// Commission stats
$totalApprovedComm = 0;
$totalPendingComm  = 0;
foreach ($myCommissions as $c) {
    if (!empty($c['is_admin_approved']))      $totalApprovedComm += $c['commission_amount'];
    elseif (!empty($c['is_payment_claimed'])) $totalPendingComm  += $c['commission_amount'];
}

// Leaderboard rank
usort($allPartners, fn($a,$b) => ($b['total_approved_clients']??0) - ($a['total_approved_clients']??0));
$myRank = 1;
foreach ($allPartners as $i => $p) {
    if (($p['user_id'] ?? '') === $user['id']) { $myRank = $i + 1; break; }
}

// Badge progress
$approved    = $partner['total_approved_clients'] ?? 0;
$badgeLevels = [
    ['Bronze',   0,  5,  'badge-bronze',   '#cd7f32'],
    ['Silver',   5,  15, 'badge-silver',   '#adb5bd'],
    ['Gold',     15, 30, 'badge-gold',     '#ffd700'],
    ['Platinum', 30, 999,'badge-platinum', '#6f42c1'],
];
$nextTarget   = 5;
$currentLabel = 'Bronze';
$progress     = 0;
$badgeColor   = '#cd7f32';
foreach ($badgeLevels as [$name, $min, $max, $cls, $color]) {
    if ($approved >= $min && $approved < $max) {
        $currentLabel = $name;
        $nextTarget   = $max < 999 ? $max : 30;
        $progress     = $max < 999 ? round((($approved - $min) / ($max - $min)) * 100) : 100;
        $badgeColor   = $color;
        break;
    }
}

// Recent 5 orders
usort($myOrders, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));
$recentOrders = array_slice($myOrders, 0, 5);

$clientsMap = [];
foreach ($myClients as $c) $clientsMap[$c['id']] = $c;

$showWelcomeModal = !empty($_SESSION['partner_first_welcome_' . $user['id']]) || isset($_GET['welcome']);
if (!empty($_SESSION['partner_first_welcome_' . $user['id']])) {
    unset($_SESSION['partner_first_welcome_' . $user['id']]);
}

// Status color helper
function partnerStatusBadge($status) {
    $s = strtolower($status ?? 'pending');
    $map = [
        'completed'           => ['bg'=>'#d1fae5','color'=>'#065f46','icon'=>'✅'],
        'in progress'         => ['bg'=>'#dbeafe','color'=>'#1e3a8a','icon'=>'⚡'],
        'pending'             => ['bg'=>'#fef3c7','color'=>'#92400e','icon'=>'⏳'],
        'pending verification'=> ['bg'=>'#fef3c7','color'=>'#92400e','icon'=>'⏳'],
        'cancelled'           => ['bg'=>'#fee2e2','color'=>'#991b1b','icon'=>'❌'],
    ];
    foreach ($map as $key => $v) {
        if (strpos($s, $key) !== false) {
            return '<span style="padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:800; background:'.$v['bg'].'; color:'.$v['color'].'; white-space:nowrap;">'.$v['icon'].' '.ucwords($status).'</span>';
        }
    }
    return '<span style="padding:3px 10px; border-radius:20px; font-size:0.72rem; font-weight:800; background:#f3f4f6; color:#374151;">'.ucwords($status ?? 'Pending').'</span>';
}
?>

<?php if ($showWelcomeModal): ?>
<!-- 🎉 CONGRATULATIONS WELCOME MODAL POPUP -->
<div id="partnerWelcomeModal" style="position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.7); backdrop-filter:blur(6px); z-index:999999; display:flex; align-items:center; justify-content:center; padding:1rem; box-sizing:border-box;">
    <div style="background:#FFFFFF; border-radius:28px; max-width:540px; width:100%; padding:2.5rem 2rem; box-shadow:0 24px 60px rgba(0,0,0,0.3); text-align:center; position:relative; box-sizing:border-box;">
        <button type="button" onclick="closePartnerWelcomeModal()" style="position:absolute; top:1.2rem; right:1.4rem; background:none; border:none; font-size:1.4rem; font-weight:800; cursor:pointer; color:var(--text-muted);">✕</button>
        <div style="font-size:3.5rem; margin-bottom:0.8rem;">🎉</div>
        <span class="badge-sticker badge-sales-god" style="font-size:0.82rem; padding:4px 12px; margin-bottom:1rem; display:inline-block;">APPLICATION APPROVED!</span>
        <h2 style="font-size:1.8rem; font-weight:900; color:var(--text-color); margin:0.4rem 0 0.6rem 0;">
            Congratulations, <?php echo htmlspecialchars($user['name']); ?>!
        </h2>
        <p style="color:var(--text-muted); font-size:0.95rem; line-height:1.6; margin:0 0 1.5rem 0;">
            Your Digitaload Agency Partner application has been officially verified and approved! You now have full access to your Partner Dashboard &amp; Tier Commissions.
        </p>
        <div style="display:flex; flex-direction:column; gap:0.8rem;">
            <a href="<?php echo APP_URL; ?>/partner/add-client.php" class="btn btn-primary" style="padding:0.85rem; font-weight:800; font-size:0.95rem;">
                📦 Submit First Client Order (Earn 20-35%) ➔
            </a>
            <button type="button" onclick="closePartnerWelcomeModal()" class="btn btn-outline" style="padding:0.75rem; font-weight:700; font-size:0.88rem;">
                Explore Dashboard Now
            </button>
        </div>
    </div>
</div>
<script>function closePartnerWelcomeModal(){const m=document.getElementById('partnerWelcomeModal');if(m)m.style.display='none';}</script>
<?php endif; ?>

<style>
/* ── PARTNER DASHBOARD ENHANCED STYLES ── */
.pd-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 1.4rem 1.2rem;
    border: 1px solid #eee;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
    overflow: hidden;
}
.pd-stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
.pd-stat-card .card-icon {
    width: 44px; height: 44px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; margin-bottom: 1rem;
}
.pd-stat-card .card-value { font-size: 1.8rem; font-weight: 900; line-height: 1; }
.pd-stat-card .card-label { font-size: 0.72rem; font-weight: 700; color: #888; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.3rem; }
.pd-stat-card .card-sub { font-size: 0.78rem; color: #aaa; margin-top: 0.3rem; }
.pd-stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.8rem; }
@media(max-width:900px) { .pd-stat-grid { grid-template-columns: repeat(2, 1fr); } }
@media(max-width:480px) { .pd-stat-grid { grid-template-columns: 1fr 1fr; gap: 0.7rem; } .pd-stat-card { padding: 1rem 0.9rem; } .pd-stat-card .card-value { font-size: 1.4rem; } }

.pd-hero { 
    background: linear-gradient(135deg, #1E1E1E 0%, #2c2c2c 50%, #1a1a2e 100%);
    border-radius: 20px; padding: 1.8rem 2rem; margin-bottom: 1.8rem;
    display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    position: relative; overflow: hidden;
}
.pd-hero::before {
    content: ''; position: absolute; top: -50%; right: -10%;
    width: 300px; height: 300px; border-radius: 50%;
    background: radial-gradient(circle, rgba(217,119,87,0.15) 0%, transparent 70%);
    pointer-events: none;
}
.pd-hero-title { font-size: 1.5rem; font-weight: 900; color: #fff; margin: 0 0 0.3rem 0; }
.pd-hero-sub { font-size: 0.85rem; color: rgba(255,255,255,0.6); margin: 0; }
.pd-hero-actions { display: flex; gap: 0.7rem; flex-wrap: wrap; align-items: center; }
.pd-hero-actions a {
    padding: 0.7rem 1.2rem; border-radius: 12px; font-weight: 800; font-size: 0.85rem;
    text-decoration: none; transition: all 0.2s; white-space: nowrap;
}
.pd-hero-actions .btn-earn { background: var(--secondary-accent); color: #1E1E1E; }
.pd-hero-actions .btn-earn:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(217,119,87,0.4); }
.pd-hero-actions .btn-visit { background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.25); }
.pd-hero-actions .btn-visit:hover { background: rgba(255,255,255,0.18); }

.pd-progress-wrap {
    background: #fff; border-radius: 16px; border: 1px solid #eee;
    padding: 1.4rem 1.6rem; margin-bottom: 1.8rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.pd-progress-bar-track { height: 8px; background: #f0f0f0; border-radius: 20px; overflow: hidden; margin: 0.8rem 0 0.5rem 0; }
.pd-progress-bar-fill { height: 100%; border-radius: 20px; transition: width 0.8s ease; }

.pd-table-wrap {
    background: #fff; border-radius: 18px; border: 1px solid #eee;
    padding: 1.6rem; box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}
.pd-table { width: 100%; border-collapse: collapse; font-size: 0.87rem; }
.pd-table th {
    padding: 0.7rem 1rem; text-align: left; font-size: 0.7rem; 
    text-transform: uppercase; color: #aaa; font-weight: 700;
    background: #fafafa; border-bottom: 1px solid #f0f0f0;
}
.pd-table td { padding: 0.85rem 1rem; border-bottom: 1px solid #f5f5f5; vertical-align: middle; }
.pd-table tr:last-child td { border-bottom: none; }
.pd-table tr:hover td { background: #fafafa; }
@media(max-width:600px) {
    .pd-table th:nth-child(4), .pd-table td:nth-child(4) { display: none; }
    .pd-table { font-size: 0.82rem; }
    .pd-table th, .pd-table td { padding: 0.65rem 0.6rem; }
}
</style>

<!-- ── HERO HEADER ── -->
<div class="pd-hero">
    <div>
        <div style="display:flex; align-items:center; gap:0.6rem; margin-bottom:0.5rem; flex-wrap:wrap;">
            <span class="badge-sticker <?php echo $badge['css_class']; ?>" style="font-size:0.7rem;">
                <?php echo $badge['icon']; ?> <?php echo $badge['name']; ?> PARTNER
            </span>
            <span style="background:rgba(39,174,96,0.2); color:#2ecc71; font-size:0.7rem; font-weight:800; padding:2px 9px; border-radius:20px;">✓ APPROVED</span>
        </div>
        <h1 class="pd-hero-title">Welcome back, <?php echo htmlspecialchars($user['name']); ?> 👋</h1>
        <p class="pd-hero-sub">Track your client leads, orders &amp; realized commissions in real time.</p>
    </div>
    <div class="pd-hero-actions">
        <a href="<?php echo APP_URL; ?>/" target="_blank" class="btn-visit">🌐 Visit Site ↗</a>
        <a href="<?php echo APP_URL; ?>/partner/add-client.php" class="btn-earn">+ Submit New Order &amp; Earn ➔</a>
    </div>
</div>

<!-- ── STAT CARDS ── -->
<div class="pd-stat-grid">

    <!-- Approved Earnings -->
    <div class="pd-stat-card" style="border-top: 3px solid #27ae60;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <div class="card-label">Approved Earnings</div>
                <div class="card-value" style="color:#27ae60;"><?php echo formatINR($totalApprovedComm); ?></div>
                <div class="card-sub">Realized Payout</div>
            </div>
            <div class="card-icon" style="background:#d1fae5; color:#065f46;">💰</div>
        </div>
    </div>

    <!-- Pending Commissions -->
    <div class="pd-stat-card" style="border-top: 3px solid var(--secondary-accent);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <div class="card-label">Pending Earnings</div>
                <div class="card-value" style="color:var(--secondary-accent);"><?php echo formatINR($totalPendingComm); ?></div>
                <div class="card-sub">Under Verification</div>
            </div>
            <div class="card-icon" style="background:#fff3cd; color:#92400e;">⏳</div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="pd-stat-card" style="border-top: 3px solid var(--primary-accent);">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <div class="card-label">Submitted Orders</div>
                <div class="card-value" style="color:var(--text-color);"><?php echo count($myOrders); ?></div>
                <div class="card-sub">Total Client Orders</div>
            </div>
            <div class="card-icon" style="background:#ede9fe; color:#5b21b6;">📦</div>
        </div>
    </div>

    <!-- Leaderboard Rank -->
    <div class="pd-stat-card" style="border-top: 3px solid #034694;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <div class="card-label">Leaderboard Rank</div>
                <div class="card-value" style="color:#034694;">#<?php echo $myRank; ?></div>
                <div class="card-sub"><?php echo $approved; ?> Sales Verified</div>
            </div>
            <div class="card-icon" style="background:#dbeafe; color:#1e3a8a;">🏆</div>
        </div>
    </div>
</div>

<!-- ── BADGE PROGRESS BAR ── -->
<div class="pd-progress-wrap">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem;">
        <div>
            <div style="font-size:0.8rem; font-weight:800; color:#888; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.2rem;">Badge Progress</div>
            <div style="font-size:1rem; font-weight:900; color:#1E1E1E;">
                <?php echo $badge['icon']; ?> <?php echo $currentLabel; ?> Tier
                <?php if ($currentLabel !== 'Platinum'): ?>
                → <span style="color:var(--secondary-accent);"><?php echo $nextTarget; ?> Sales for Next Level</span>
                <?php else: ?>
                <span style="color:#6f42c1;"> — Max Tier Achieved! 🎉</span>
                <?php endif; ?>
            </div>
        </div>
        <div style="text-align:right;">
            <span style="font-size:1.5rem; font-weight:900; color:<?php echo $badgeColor; ?>;"><?php echo $progress; ?>%</span>
            <div style="font-size:0.72rem; color:#aaa;"><?php echo $approved; ?> / <?php echo $nextTarget; ?> verified sales</div>
        </div>
    </div>
    <div class="pd-progress-bar-track">
        <div class="pd-progress-bar-fill" style="width:<?php echo $progress; ?>%; background:<?php echo $badgeColor; ?>;"></div>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:0.7rem; color:#aaa; font-weight:600;">
        <span>🥉 Bronze (0)</span>
        <span>🥈 Silver (5)</span>
        <span>🥇 Gold (15)</span>
        <span>💎 Platinum (30)</span>
    </div>
</div>

<!-- ── RECENT ORDERS TABLE ── -->
<div class="pd-table-wrap">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.2rem; flex-wrap:wrap; gap:0.8rem;">
        <div>
            <h3 style="font-size:1rem; font-weight:800; color:var(--text-color); margin:0;">📦 Recent Submitted Orders</h3>
            <p style="font-size:0.78rem; color:#aaa; margin:0.2rem 0 0 0;">Your last <?php echo count($recentOrders); ?> submitted orders</p>
        </div>
        <div style="display:flex; gap:0.6rem;">
            <a href="<?php echo APP_URL; ?>/partner/my-clients.php" style="font-size:0.82rem; font-weight:700; color:var(--primary-accent); text-decoration:none; padding:0.5rem 1rem; background:#f4f3ef; border-radius:8px; border:1px solid #eee;">All Leads ➔</a>
            <a href="<?php echo APP_URL; ?>/partner/add-client.php" class="btn btn-primary btn-sm" style="font-weight:800;">+ New Order</a>
        </div>
    </div>

    <?php if (empty($recentOrders)): ?>
        <div style="text-align:center; padding:3rem 1rem; color:#aaa;">
            <div style="font-size:3rem; margin-bottom:0.7rem;">📦</div>
            <h4 style="margin:0 0 0.4rem 0; color:#666; font-size:1rem;">No client orders submitted yet</h4>
            <p style="font-size:0.85rem; margin:0 0 1.2rem 0;">Submit client leads to start earning 20–35% commission on every sale.</p>
            <a href="<?php echo APP_URL; ?>/partner/add-client.php" class="btn btn-primary btn-sm" style="font-weight:800;">+ Submit First Order Now</a>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto; -webkit-overflow-scrolling:touch;">
            <table class="pd-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Service</th>
                        <th>Client</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $o):
                        $c = $clientsMap[$o['client_id']] ?? null;
                    ?>
                    <tr>
                        <td>
                            <code style="font-size:0.75rem; background:#f4f3ef; padding:2px 7px; border-radius:5px; color:var(--primary-accent); font-weight:700;">
                                #<?php echo substr(htmlspecialchars($o['id']), 0, 8); ?>
                            </code>
                        </td>
                        <td style="font-weight:700; color:var(--text-color); max-width:160px;">
                            <?php echo htmlspecialchars($o['service_name'] ?? 'Service'); ?>
                        </td>
                        <td>
                            <div style="font-weight:700; font-size:0.85rem; color:#444;"><?php echo htmlspecialchars($c['name'] ?? 'Direct Client'); ?></div>
                            <div style="font-size:0.72rem; color:#aaa;"><?php echo htmlspecialchars($c['email'] ?? ''); ?></div>
                        </td>
                        <td style="font-weight:800; color:#27ae60; white-space:nowrap;">
                            <?php echo formatINR($o['actual_price'] ?? $o['subtotal'] ?? 0); ?>
                        </td>
                        <td><?php echo partnerStatusBadge($o['status'] ?? 'Pending'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Links Row -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:0.8rem; margin-top:1.2rem;">
    <a href="<?php echo APP_URL; ?>/partner/earnings.php" style="background:#fff; border:1px solid #eee; border-radius:14px; padding:1rem 1.2rem; text-decoration:none; display:flex; align-items:center; gap:0.7rem; transition:all 0.2s; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
        <span style="font-size:1.4rem;">💰</span>
        <div>
            <div style="font-size:0.78rem; font-weight:800; color:#444;">Commission</div>
            <div style="font-size:0.7rem; color:#aaa;">View Payouts</div>
        </div>
    </a>
    <a href="<?php echo APP_URL; ?>/partner/leaderboard.php" style="background:#fff; border:1px solid #eee; border-radius:14px; padding:1rem 1.2rem; text-decoration:none; display:flex; align-items:center; gap:0.7rem; transition:all 0.2s; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
        <span style="font-size:1.4rem;">🏆</span>
        <div>
            <div style="font-size:0.78rem; font-weight:800; color:#444;">Leaderboard</div>
            <div style="font-size:0.7rem; color:#aaa;">Rank #<?php echo $myRank; ?></div>
        </div>
    </a>
    <a href="<?php echo APP_URL; ?>/partner/learning-hub.php" style="background:#fff; border:1px solid #eee; border-radius:14px; padding:1rem 1.2rem; text-decoration:none; display:flex; align-items:center; gap:0.7rem; transition:all 0.2s; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
        <span style="font-size:1.4rem;">📚</span>
        <div>
            <div style="font-size:0.78rem; font-weight:800; color:#444;">Learning Hub</div>
            <div style="font-size:0.7rem; color:#aaa;">Sales Guides</div>
        </div>
    </a>
    <a href="<?php echo APP_URL; ?>/partner/profile.php" style="background:#fff; border:1px solid #eee; border-radius:14px; padding:1rem 1.2rem; text-decoration:none; display:flex; align-items:center; gap:0.7rem; transition:all 0.2s; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
        <span style="font-size:1.4rem;">⚙️</span>
        <div>
            <div style="font-size:0.78rem; font-weight:800; color:#444;">Profile</div>
            <div style="font-size:0.7rem; color:#aaa;">Payout Bank</div>
        </div>
    </a>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
