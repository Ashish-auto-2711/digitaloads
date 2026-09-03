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

$currentPage = basename($_SERVER['PHP_SELF']);

// Check if user has an approved partner record in Supabase DB
$isApprovedPartner = (($user['role'] ?? '') === 'partner');
if (!$isApprovedPartner && !empty($user['id'])) {
    $pCheck = insforge()->select('partners', ['user_id' => $user['id']]);
    if (!empty($pCheck) && (($pCheck[0]['status'] ?? '') === 'approved' || !empty($pCheck[0]['is_approved']))) {
        $isApprovedPartner = true;
        $_SESSION['user']['role'] = 'partner';
        insforge()->update('users', $user['id'], ['role' => 'partner']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('PAGE_TITLE') ? PAGE_TITLE . ' | Client Portal' : 'Client Portal | Digitaload'; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <style>
    .client-layout { display: flex; min-height: 100vh; }
    .client-sidebar {
        width: 260px; min-height: 100vh; background: #1E1E1E; color: #fff;
        display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh;
        overflow-y: auto; flex-shrink: 0;
    }
    .client-sidebar .sidebar-brand { padding: 1.5rem 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
    .client-sidebar .sidebar-brand .logo { font-size: 1.2rem; font-weight: 900; color: #fff; text-decoration: none; }
    .client-sidebar .sidebar-brand .logo span { background: var(--secondary-accent); color: #1E1E1E; padding: 1px 6px; border-radius: 4px; font-size: 0.65rem; margin-left: 4px; }
    .client-sidebar nav { flex: 1; padding: 1.2rem 0.8rem; display: flex; flex-direction: column; gap: 0.3rem; }
    .client-sidebar nav a {
        display: flex; align-items: center; gap: 0.7rem; padding: 0.7rem 0.9rem;
        color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 10px;
        font-size: 0.88rem; font-weight: 600; transition: all 0.2s;
    }
    .client-sidebar nav a:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .client-sidebar nav a.active { background: var(--primary-accent); color: #FFF; font-weight: 800; }
    .client-sidebar .sidebar-footer { padding: 1.2rem; border-top: 1px solid rgba(255,255,255,0.1); }
    .client-main { flex: 1; padding: 2rem 2.5rem; background: #F4F3EF; min-height: 100vh; overflow-y: auto; }

    .client-mobile-topbar { display: none; }
    .client-sidebar-overlay { display: none; }

    @media(max-width:768px) {
        .client-layout { flex-direction: column; }
        .client-mobile-topbar {
            display: flex; background: #1E1E1E; color: #fff; padding: 0.8rem 1.2rem;
            position: sticky; top: 0; z-index: 999; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .client-mobile-toggle {
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
            color: #fff; border-radius: 8px; padding: 5px 12px; font-size: 1.2rem; cursor: pointer;
        }
        .client-sidebar {
            position: fixed; top: 0; left: -100vw; width: 270px; height: 100vh;
            z-index: 99999; transition: left 0.3s ease; display: flex !important;
            box-shadow: 10px 0 30px rgba(0,0,0,0.3);
        }
        .client-sidebar.open { left: 0 !important; }
        .client-sidebar-overlay {
            position: fixed; top:0; left:0; width:100vw; height:100vh;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(3px); z-index: 99998;
        }
        .client-sidebar-overlay.open { display: block; }
        .client-main { padding: 1rem 0.8rem 3rem 0.8rem; }
    }
    </style>
</head>
<body style="margin:0; padding:0; font-family:var(--font-family); background:#F4F3EF;">

<!-- Mobile Top Bar for Client -->
<div class="client-mobile-topbar">
    <a href="<?php echo APP_URL; ?>/client/index.php" style="color:#fff; text-decoration:none; font-weight:900; font-size:1.1rem;">
        Digitaload <span style="background:var(--secondary-accent); color:#1E1E1E; padding:1px 6px; border-radius:4px; font-size:0.65rem;">CLIENT</span>
    </a>
    <button type="button" class="client-mobile-toggle" onclick="toggleClientSidebar()">☰</button>
</div>

<!-- Mobile Sidebar Overlay -->
<div class="client-sidebar-overlay" id="clientSidebarOverlay" onclick="toggleClientSidebar()"></div>

<div class="client-layout">

    <!-- SIDEBAR -->
    <aside class="client-sidebar" id="clientSidebar">
        <div class="sidebar-brand">
            <div style="display:flex; justify-space-between; align-items:center;">
                <a href="<?php echo APP_URL; ?>/client/index.php" class="logo">
                    Digitaload <span>CLIENT</span>
                </a>
            </div>
        </div>

        <nav>
            <div style="padding: 0.2rem 0.6rem; font-size: 0.68rem; font-weight: 800; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.8px;">
                👤 CLIENT TOOLS
            </div>
            <a href="<?php echo APP_URL; ?>/client/index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">
                <span>📊</span> Overview &amp; Projects
            </a>
            <a href="<?php echo APP_URL; ?>/plans.php">
                <span>🛒</span> Buy New Services
            </a>
            <a href="<?php echo APP_URL; ?>/client/orders.php" class="<?php echo $currentPage === 'orders.php' ? 'active' : ''; ?>">
                <span>📦</span> My Orders &amp; Billing
            </a>


            <!-- DYNAMIC PARTNER SECTION FOR APPROVED PARTNERS -->
            <?php if ($isApprovedPartner): ?>
                <div style="margin: 1.2rem 0 0.4rem 0; padding: 0.4rem 0.8rem; font-size: 0.68rem; font-weight: 800; color: var(--secondary-accent); text-transform: uppercase; letter-spacing: 0.8px; background: rgba(255,255,255,0.06); border-radius: 6px;">
                    🤝 APPROVED PARTNER TABS
                </div>
                <a href="<?php echo APP_URL; ?>/partner/index.php" style="background: rgba(39, 174, 96, 0.15); border: 1px solid rgba(39, 174, 96, 0.3); color: #2ecc71; font-weight: 800;">
                    <span>🤝</span> Partner Dashboard
                </a>
                <a href="<?php echo APP_URL; ?>/partner/add-client.php">
                    <span>➕</span> Submit Partner Order
                </a>
                <a href="<?php echo APP_URL; ?>/partner/earnings.php">
                    <span>💰</span> Commission Payouts
                </a>
                <a href="<?php echo APP_URL; ?>/partner/leaderboard.php">
                    <span>🏆</span> Partner Leaderboard
                </a>
                <a href="<?php echo APP_URL; ?>/partner/profile.php">
                    <span>⚙️</span> Partner Profile &amp; Bank
                </a>
            <?php else: ?>
                <div style="margin-top: 1rem;">
                    <a href="<?php echo APP_URL; ?>/partner-application.php" style="background: rgba(255,255,255,0.06); border: 1px dashed rgba(255,255,255,0.2); font-size: 0.82rem;">
                        <span>🤝</span> Join Partner Program (Earn 20-35%)
                    </a>
                </div>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <div style="margin-bottom: 0.8rem;">
                <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.4rem;">
                    <?php 
                        $uAvatar = !empty($user['avatar_url']) ? $user['avatar_url'] : (!empty($user['profile_image_url']) ? $user['profile_image_url'] : 'https://ui-avatars.com/api/?name=' . urlencode($user['name'] ?? 'Client') . '&background=D97757&color=fff');
                    ?>
                    <img src="<?php echo htmlspecialchars($uAvatar); ?>" alt="Avatar" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid rgba(255,255,255,0.2);">
                    <div style="min-width: 0; flex: 1;">
                        <div style="font-size: 0.85rem; font-weight: 800; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?php echo htmlspecialchars($user['name']); ?>
                        </div>
                        <div style="font-size: 0.72rem; color: rgba(255,255,255,0.6); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </div>
                    </div>
                </div>
                <?php if ($isApprovedPartner): ?>
                    <span style="background: #27ae60; color: #fff; font-size: 0.65rem; font-weight: 800; padding: 2px 8px; border-radius: 10px; display: inline-block; margin-top: 4px;">
                        ✓ APPROVED PARTNER
                    </span>
                <?php endif; ?>
            </div>

            <div style="display: flex; gap: 0.4rem; flex-direction: column;">
                <a href="<?php echo APP_URL; ?>/" target="_blank" style="display: block; text-align: center; background: rgba(255,255,255,0.08); color: #fff; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 0.5rem; text-decoration: none; font-size: 0.8rem; font-weight: 700;">🌐 Visit Site ↗</a>
                <a href="<?php echo APP_URL; ?>/logout.php" style="display: block; width: 100%; text-align: center; background: rgba(231,76,60,0.15); color: #e74c3c; border: 1px solid rgba(231,76,60,0.3); border-radius: 8px; padding: 0.5rem; text-decoration: none; font-size: 0.8rem; font-weight: 700;">
                    Logout ➔
                </a>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <main class="client-main">
        <script>
        function toggleClientSidebar() {
            document.getElementById('clientSidebar').classList.toggle('open');
            document.getElementById('clientSidebarOverlay').classList.toggle('open');
        }
        </script>
