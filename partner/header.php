<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/insforge.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/helpers.php';

$user = requireLogin();
if (($user['role'] ?? '') === 'admin') {
    header('Location: ' . APP_URL . '/admin/index.php');
    exit;
}

$partnerRecords = insforge()->select('partners', ['user_id' => $user['id']]);

$partner = $partnerRecords[0] ?? [
    'badge_tier'              => 'bronze',
    'commission_percentage'   => 20.00,
    'total_approved_clients'  => 0,
    'is_approved'             => false
];

$badge = getBadgeDetails($partner['total_approved_clients'] ?? 0);
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('PAGE_TITLE') ? PAGE_TITLE . ' | Partner Dashboard' : 'Partner Dashboard | Digitaload'; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css?v=<?php echo file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : '1.0.1'; ?>">
    <style>
    .partner-layout { display: flex; min-height: 100vh; }
    .partner-sidebar {
        width: 250px; min-height: 100vh; background: #1E1E1E; color: #fff;
        display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh;
        overflow-y: auto; flex-shrink: 0;
    }
    .partner-sidebar .sidebar-brand { padding: 1.5rem 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
    .partner-sidebar .sidebar-brand .logo { font-size: 1.1rem; font-weight: 900; color: #fff; text-decoration: none; }
    .partner-sidebar .sidebar-brand .logo span { background: var(--secondary-accent); color: #1E1E1E; padding: 1px 6px; border-radius: 4px; font-size: 0.65rem; margin-left: 4px; }
    .partner-sidebar nav { flex: 1; padding: 1rem 0.8rem; display: flex; flex-direction: column; gap: 0.2rem; }
    .partner-sidebar nav a {
        display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 0.9rem;
        color: rgba(255,255,255,0.65); text-decoration: none; border-radius: 10px;
        font-size: 0.88rem; font-weight: 600; transition: all 0.2s;
    }
    .partner-sidebar nav a:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .partner-sidebar nav a.active { background: var(--secondary-accent); color: #1E1E1E; font-weight: 800; }
    .partner-sidebar .sidebar-footer { padding: 1rem 1.2rem; border-top: 1px solid rgba(255,255,255,0.1); }
    .partner-main { flex: 1; padding: 2rem 2.5rem; background: #F4F3EF; min-height: 100vh; overflow-y: auto; }
    
    .partner-mobile-topbar { display: none; }
    .partner-sidebar-overlay { display: none; }

    @media(max-width:768px) {
        .partner-layout { flex-direction: column; }
        .partner-mobile-topbar {
            display: flex; background: #1E1E1E; color: #fff; padding: 0.8rem 1.2rem;
            position: sticky; top: 0; z-index: 999; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .partner-mobile-toggle {
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
            color: #fff; border-radius: 8px; padding: 5px 12px; font-size: 1.2rem; cursor: pointer;
        }
        .partner-sidebar {
            position: fixed; top: 0; left: -100vw; width: 270px; height: 100vh;
            z-index: 99999; transition: left 0.3s ease; display: flex !important;
            box-shadow: 10px 0 30px rgba(0,0,0,0.3);
        }
        .partner-sidebar.open { left: 0 !important; }
        .partner-sidebar-overlay {
            position: fixed; top:0; left:0; width:100vw; height:100vh;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(3px); z-index: 99998;
        }
        .partner-sidebar-overlay.open { display: block; }
        .partner-main { padding: 1rem 0.8rem 3rem 0.8rem; }
    }
    </style>
</head>
<body style="margin:0; padding:0; font-family:var(--font-family); background:#F4F3EF;">

<!-- Mobile Top Bar for Partner -->
<div class="partner-mobile-topbar">
    <a href="<?php echo APP_URL; ?>/partner/index.php" style="color:#fff; text-decoration:none; font-weight:900; font-size:1.1rem;">
        Digitaload <span style="background:var(--secondary-accent); color:#1E1E1E; padding:1px 6px; border-radius:4px; font-size:0.65rem;">PARTNER</span>
    </a>
    <button type="button" class="partner-mobile-toggle" onclick="togglePartnerSidebar()">☰</button>
</div>

<!-- Mobile Sidebar Overlay -->
<div class="partner-sidebar-overlay" id="partnerSidebarOverlay" onclick="togglePartnerSidebar()"></div>

<div class="partner-layout">

    <!-- SIDEBAR -->
    <aside class="partner-sidebar" id="partnerSidebar">
        <div class="sidebar-brand">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <a href="<?php echo APP_URL; ?>/partner/index.php" class="logo">
                    Digitaload <span>Partner</span>
                </a>
                <button type="button" onclick="togglePartnerSidebar()" style="background:transparent; border:none; color:#fff; font-size:1.2rem; cursor:pointer;" class="mobile-only-btn">✕</button>
            </div>
            <div style="margin-top:0.6rem; display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
                <span class="badge-sticker <?php echo $badge['css_class']; ?>" style="font-size:0.68rem;">
                    <?php echo $badge['icon']; ?> <?php echo $badge['name']; ?>
                </span>
                <span style="font-size:0.78rem; color:rgba(255,255,255,0.7);"><?php echo htmlspecialchars($user['name']); ?></span>
            </div>
        </div>

        <nav>
            <div style="padding: 0.2rem 0.6rem; font-size: 0.68rem; font-weight: 800; color: var(--secondary-accent); text-transform: uppercase; letter-spacing: 0.8px;">
                🤝 PARTNER PROGRAM
            </div>
            <a href="<?php echo APP_URL; ?>/partner/index.php" class="<?php echo $currentPage==='index.php'?'active':''; ?>">
                <span>📊</span> Partner Dashboard
            </a>
            <a href="<?php echo APP_URL; ?>/partner/add-client.php" class="<?php echo $currentPage==='add-client.php'?'active':''; ?>">
                <span>📦</span> Submit Client Order
            </a>
            <a href="<?php echo APP_URL; ?>/partner/my-clients.php" class="<?php echo $currentPage==='my-clients.php'?'active':''; ?>">
                <span>👥</span> My Referred Leads
            </a>
            <a href="<?php echo APP_URL; ?>/partner/leads.php" class="<?php echo $currentPage==='leads.php'?'active':''; ?>">
                <span>📋</span> Shared Leads Pool
            </a>
            <a href="<?php echo APP_URL; ?>/partner/earnings.php" class="<?php echo $currentPage==='earnings.php'?'active':''; ?>">
                <span>💰</span> Commission Payouts
            </a>
            <a href="<?php echo APP_URL; ?>/partner/leaderboard.php" class="<?php echo $currentPage==='leaderboard.php'?'active':''; ?>">
                <span>🏆</span> Badge &amp; Rank
            </a>
            <a href="<?php echo APP_URL; ?>/partner/learning-hub.php" class="<?php echo $currentPage==='learning-hub.php'?'active':''; ?>">
                <span>📚</span> Learning &amp; Assets
            </a>
            <a href="<?php echo APP_URL; ?>/partner/profile.php" class="<?php echo $currentPage==='profile.php'?'active':''; ?>">
                <span>⚙️</span> Profile &amp; Payout Bank
            </a>

            <div style="margin: 1rem 0 0.4rem 0; padding: 0.4rem 0.8rem; font-size: 0.68rem; font-weight: 800; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.8px;">
                👤 CLIENT TOOLS
            </div>
            <a href="<?php echo APP_URL; ?>/client/index.php">
                <span>📁</span> Client Projects &amp; Orders
            </a>
            <a href="<?php echo APP_URL; ?>/plans.php">
                <span>🛒</span> Buy New Services
            </a>

        </nav>

        <div class="sidebar-footer">
            <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.6rem;">
                <?php 
                    $uAvatar = !empty($user['avatar_url']) ? $user['avatar_url'] : (!empty($user['profile_image_url']) ? $user['profile_image_url'] : 'https://ui-avatars.com/api/?name=' . urlencode($user['name'] ?? 'Partner') . '&background=D97757&color=fff');
                ?>
                <img src="<?php echo htmlspecialchars($uAvatar); ?>" alt="Avatar" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(255,255,255,0.2);">
                <div style="min-width: 0; flex: 1;">
                    <div style="font-size: 0.85rem; font-weight: 800; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?php echo htmlspecialchars($user['name'] ?? 'Partner'); ?>
                    </div>
                    <div style="font-size: 0.72rem; color: rgba(255,255,255,0.5);">
                        Commission Rate: <strong style="color:var(--secondary-accent);"><?php echo number_format($partner['commission_percentage']??20,0); ?>%</strong>
                    </div>
                </div>
            </div>
            <a href="<?php echo APP_URL; ?>/" target="_blank" style="display:block; text-align:center; background:rgba(255,255,255,0.08); color:#fff; border:1px solid rgba(255,255,255,0.18); padding:0.5rem; border-radius:8px; font-size:0.8rem; text-decoration:none; font-weight:700; margin-bottom:0.5rem;">🌐 Visit Site ↗</a>
            <a href="<?php echo APP_URL; ?>/logout.php" style="display:block; text-align:center; background:rgba(231,76,60,0.15); color:#e74c3c; border:1px solid rgba(231,76,60,0.3); padding:0.5rem; border-radius:8px; font-size:0.8rem; text-decoration:none; font-weight:700;">Logout ➔</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="partner-main">

<script>
function togglePartnerSidebar() {
    const sb = document.getElementById('partnerSidebar');
    const ov = document.getElementById('partnerSidebarOverlay');
    if (sb) sb.classList.toggle('open');
    if (ov) ov.classList.toggle('open');
}
</script>
