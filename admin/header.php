<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/insforge.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

requireRole('admin');
$currentUser = getCurrentUser();
$currentPage = basename($_SERVER['PHP_SELF']);

// Notification Counts for Admin Sidebar Badges
$navEnquiriesCount = count(insforge()->select('clients'));
$navOrdersCount    = count(insforge()->select('orders', ['status' => 'Pending Verification']));
$navMessagesCount  = count(insforge()->select('messages'));
$allPartnersNav    = insforge()->select('partners');
$navAppsCount      = count(array_filter($allPartnersNav, fn($p) => empty($p['is_approved']) && ($p['status'] ?? '') !== 'approved'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('PAGE_TITLE') ? PAGE_TITLE . ' | Admin Panel' : 'Admin Mission Control | Digitaload'; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css?v=<?php echo file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : '1.0.1'; ?>">
</head>
<body style="background: #F4F3EF; margin: 0; padding: 0; font-family: var(--font-family);">
    <div class="parallax-bg"></div>

    <!-- 📱 ADMIN SIDEBAR MOBILE OVERLAY & TOPBAR -->
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay" onclick="toggleAdminSidebar()"></div>
    
    <div class="admin-mobile-topbar">
        <a href="<?php echo APP_URL; ?>/admin/index.php" class="brand-logo" style="font-size: 1.1rem; color: #fff;">
            Digitaload <span class="logo-badge" style="background:#1E1E1E; color:var(--secondary-accent); font-size:0.6rem;">ADMIN</span>
        </a>
        <button type="button" class="admin-mobile-toggle" onclick="toggleAdminSidebar()">☰ Menu</button>
    </div>

    <!-- 🖥️ ADMIN DASHBOARD SHELL LAYOUT -->
    <div class="admin-dashboard-layout">
        
        <!-- 🧭 SIDEBAR NAVIGATION -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div style="padding: 1.5rem 1.2rem; border-bottom: 1px solid var(--border-color);">
                <a href="<?php echo APP_URL; ?>/admin/index.php" class="brand-logo" style="font-size: 1.15rem;">
                    Digitaload <span class="logo-badge" style="background:#1E1E1E; color:var(--secondary-accent); font-size: 0.65rem;">ADMIN</span>
                </a>
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.4rem;">Mission Control Panel</div>
            </div>

            <nav style="flex: 1; padding: 1rem 0.8rem; overflow-y: auto;">
                <ul class="admin-sidebar-menu" style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.3rem;">
                    
                    <!-- 1: Dashboard -->
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/index.php" class="<?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>">
                            <span>📊</span> Dashboard
                        </a>
                    </li>

                    <!-- 1b: All Users Directory -->
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/all-users.php" class="<?php echo ($currentPage === 'all-users.php') ? 'active' : ''; ?>">
                            <span>👥</span> All Users &amp; Roles
                        </a>
                    </li>

                    <!-- 2: User Enquiries -->
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/enquiries.php" class="<?php echo ($currentPage === 'enquiries.php') ? 'active' : ''; ?>" style="display:flex; justify-content:space-between; align-items:center;">
                            <div><span>📩</span> User Enquiries</div>
                            <?php if ($navEnquiriesCount > 0): ?>
                                <span style="background:var(--primary-accent); color:#fff; font-size:0.68rem; font-weight:800; padding:2px 7px; border-radius:10px;"><?php echo $navEnquiriesCount; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <!-- 3: Orders -->
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/orders.php" class="<?php echo ($currentPage === 'orders.php') ? 'active' : ''; ?>" style="display:flex; justify-content:space-between; align-items:center;">
                            <div><span>📦</span> Orders</div>
                            <?php if ($navOrdersCount > 0): ?>
                                <span style="background:#f39c12; color:#fff; font-size:0.68rem; font-weight:800; padding:2px 7px; border-radius:10px;"><?php echo $navOrdersCount; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <!-- 4: Payment Status -->
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/payments.php" class="<?php echo ($currentPage === 'payments.php') ? 'active' : ''; ?>">
                            <span>💳</span> Payment Status
                        </a>
                    </li>



                    <!-- 6: Partner Management -->
                    <li style="margin-top: 0.5rem;">
                        <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); font-weight: 700; padding: 0.4rem 0.8rem 0.2rem;">
                            Partner Management
                        </div>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/partners.php?tab=applications" 
                           class="<?php echo ($currentPage === 'partners.php' && ($_GET['tab'] ?? 'applications') === 'applications') ? 'active' : ''; ?>"
                           style="padding-left: 1.5rem; font-size: 0.9rem; display:flex; justify-content:space-between; align-items:center;">
                            <div><span>📋</span> Applications</div>
                            <?php if ($navAppsCount > 0): ?>
                                <span style="background:#3498db; color:#fff; font-size:0.68rem; font-weight:800; padding:2px 7px; border-radius:10px;"><?php echo $navAppsCount; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/leads.php"
                           class="<?php echo ($currentPage === 'leads.php') ? 'active' : ''; ?>"
                           style="padding-left: 1.5rem; font-size: 0.9rem;">
                            <span>📑</span> Shared Leads Pool
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/partners.php?tab=orders"
                           class="<?php echo ($currentPage === 'partners.php' && ($_GET['tab'] ?? '') === 'orders') ? 'active' : ''; ?>"
                           style="padding-left: 1.5rem; font-size: 0.9rem;">
                            <span>🛒</span> Partner Orders
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/partners.php?tab=badges"
                           class="<?php echo ($currentPage === 'partners.php' && ($_GET['tab'] ?? '') === 'badges') ? 'active' : ''; ?>"
                           style="padding-left: 1.5rem; font-size: 0.9rem;">
                            <span>🏆</span> Badges &amp; Commission
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/admin/resources.php"
                           class="<?php echo ($currentPage === 'resources.php') ? 'active' : ''; ?>"
                           style="padding-left: 1.5rem; font-size: 0.9rem;">
                            <span>📚</span> Learning Hub Manager
                        </a>
                    </li>
                </ul>
            </nav>

            <div style="padding: 1.2rem; border-top: 1px solid var(--border-color); background: #FAF9F6; display: flex; flex-direction: column; gap: 0.6rem;">
                <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.2rem;">
                    <?php 
                        $uAvatar = !empty($currentUser['avatar_url']) ? $currentUser['avatar_url'] : (!empty($currentUser['profile_image_url']) ? $currentUser['profile_image_url'] : 'https://ui-avatars.com/api/?name=' . urlencode($currentUser['name'] ?? 'Admin') . '&background=1E1E1E&color=fff');
                    ?>
                    <img src="<?php echo htmlspecialchars($uAvatar); ?>" alt="Avatar" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1px solid var(--border-color);">
                    <div style="min-width: 0; flex: 1;">
                        <div style="font-size: 0.82rem; font-weight: 800; color: var(--text-color); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?php echo htmlspecialchars($currentUser['name'] ?? 'Admin'); ?>
                        </div>
                        <div style="font-size: 0.68rem; color: var(--text-muted);">Admin Control</div>
                    </div>
                </div>
                <a href="<?php echo APP_URL; ?>/index.php" target="_blank" class="btn btn-outline btn-sm" style="width: 100%; text-align: center; justify-content: center; background: #FFFFFF;">
                    Main Site ↗
                </a>
                <a href="<?php echo APP_URL; ?>/logout.php" class="btn btn-primary btn-sm" style="width: 100%; text-align: center; justify-content: center;">
                    Logout
                </a>
            </div>
        </aside>

        <!-- 📦 MAIN CONTENT CONTAINER -->
        <main class="admin-main-content">

<script>
function toggleAdminSidebar() {
    const sb = document.getElementById('adminSidebar');
    const ov = document.getElementById('adminSidebarOverlay');
    if (sb) sb.classList.toggle('open');
    if (ov) ov.classList.toggle('open');
}
</script>
