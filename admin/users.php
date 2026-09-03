<?php
define('PAGE_TITLE', 'Registered Users & Login Directory');
require_once __DIR__ . '/header.php';

$activeTab = sanitize($_GET['tab'] ?? 'all'); // 'all', 'clients', 'partners', 'admins'

$msg = '';
$msgType = 'success';

// Handle Role Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user_role'])) {
    $targetUid = sanitize($_POST['user_id'] ?? '');
    $newRole   = sanitize($_POST['new_role'] ?? '');
    
    $validRoles = ['admin', 'partner', 'client'];
    if ($targetUid && in_array($newRole, $validRoles)) {
        $uArr = insforge()->select('users', ['id' => $targetUid]);
        if (!empty($uArr)) {
            insforge()->update('users', $targetUid, ['role' => $newRole]);
            $msg = "Role for user " . htmlspecialchars($uArr[0]['name'] ?? $targetUid) . " updated to: " . strtoupper($newRole);
        }
    }
}

// Handle User Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['uid'])) {
    $delUid = sanitize($_GET['uid']);
    if ($delUid !== $currentUser['id']) {
        insforge()->delete('users', $delUid);
        $msg = "User account deleted successfully.";
        $msgType = 'warning';
    } else {
        $msg = "You cannot delete your own active admin account.";
        $msgType = 'error';
    }
}

// Handle Purge Synthetic Placeholder Test Users
if (isset($_GET['action']) && $_GET['action'] === 'clean_synthetic') {
    $rawUsers = insforge()->select('users');
    $deletedCount = 0;
    foreach ($rawUsers as $u) {
        $uEmail = strtolower($u['email'] ?? '');
        $uName  = strtolower($u['name'] ?? '');
        if (strpos($uEmail, '@digitaload.in') !== false && (strpos($uEmail, 'user.google.') !== false || $uName === 'google user')) {
            if (($u['role'] ?? '') !== 'admin' && $u['id'] !== $currentUser['id']) {
                insforge()->delete('users', $u['id']);
                $deletedCount++;
            }
        }
    }
    $msg = "Cleaned up {$deletedCount} synthetic placeholder test accounts!";
    $msgType = 'success';
}

// Load all users & partners from Supabase DB
$allUsers    = insforge()->select('users');
$allPartners = insforge()->select('partners');

// Map partners: user_id => partner record
$partnerMap = [];
foreach ($allPartners as $p) {
    if (!empty($p['user_id'])) {
        $partnerMap[$p['user_id']] = $p;
    }
}

usort($allUsers, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

// Filter users by tab
$adminUsers   = array_values(array_filter($allUsers, fn($u) => ($u['role'] ?? '') === 'admin'));
$partnerUsers = array_values(array_filter($allUsers, fn($u) => ($u['role'] ?? '') === 'partner' || isset($partnerMap[$u['id']])));
$clientUsers  = array_values(array_filter($allUsers, fn($u) => ($u['role'] ?? 'client') === 'client' && !isset($partnerMap[$u['id']])));

if ($activeTab === 'clients') $filteredUsers = $clientUsers;
elseif ($activeTab === 'partners') $filteredUsers = $partnerUsers;
elseif ($activeTab === 'admins') $filteredUsers = $adminUsers;
else $filteredUsers = $allUsers;

// Stats
$totalUsers   = count($allUsers);
$adminCount   = count($adminUsers);
$partnerCount = count($partnerUsers);
$clientCount  = count($clientUsers);

function userRoleBadge($u, $partnerMap) {
    $role = strtolower($u['role'] ?? 'client');
    $uId  = $u['id'] ?? '';
    
    if ($role === 'admin' || strpos(strtolower($u['email']??''), 'ak0002711') !== false) {
        return "<span style='padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:900; background:#1E1E1E; color:#f1c40f; border:1px solid #f1c40f;'>👑 ADMIN</span>";
    }
    
    if ($role === 'partner' || isset($partnerMap[$uId])) {
        $p = $partnerMap[$uId] ?? null;
        $isApp = $p ? (($p['status']??'') === 'approved' || !empty($p['is_approved'])) : false;
        if ($isApp) {
            return "<span style='padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:900; background:#d1e7dd; color:#0f5132; border:1px solid #0f5132;'>🤝 APPROVED PARTNER</span>";
        } else {
            return "<span style='padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:800; background:#fff3cd; color:#856404; border:1px solid #856404;'>⏳ APPLICANT PARTNER</span>";
        }
    }
    
    return "<span style='padding:4px 10px; border-radius:20px; font-size:0.75rem; font-weight:800; background:#cce5ff; color:#004085; border:1px solid #004085;'>👤 CLIENT</span>";
}
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:1.8rem; margin:0; font-weight:800;">👥 User Directory &amp; Role Management</h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0;">Manage platform user accounts, assign partner roles, and inspect real Gmail credentials.</p>
    </div>
    <a href="?action=clean_synthetic" onclick="return confirm('Clean all synthetic placeholder test accounts? Genuine user accounts will be kept.')" class="btn btn-outline" style="border-color:#e67e22; color:#e67e22; font-weight:700; font-size:0.82rem; border-radius:10px;">
        🧹 Clean Synthetic Test Accounts
    </a>
</div>

<?php if ($msg): ?>
<div style="margin-bottom:1.2rem; padding:0.9rem 1.2rem; border-radius:10px; font-weight:600; font-size:0.9rem;
    background:<?php echo $msgType==='success'?'rgba(39,174,96,0.12)':($msgType==='error'?'rgba(192,57,43,0.12)':'rgba(230,126,34,0.12)'); ?>;
    border:1px solid <?php echo $msgType==='success'?'rgba(39,174,96,0.3)':($msgType==='error'?'rgba(192,57,43,0.3)':'rgba(230,126,34,0.3)'); ?>;
    color:<?php echo $msgType==='success'?'#1a7a42':($msgType==='error'?'#922b21':'#935116'); ?>;">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- Stats Grid -->
<div class="dashboard-grid-4col">
    <div class="stat-card-box" style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.1rem 1.2rem;">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Total Registered</div>
        <div class="stat-card-num" style="font-size:1.7rem; font-weight:900; color:var(--text-color); margin-top:0.3rem;"><?php echo $totalUsers; ?></div>
    </div>
    <div class="stat-card-box" style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.1rem 1.2rem;">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Regular Clients</div>
        <div class="stat-card-num" style="font-size:1.7rem; font-weight:900; color:#004085; margin-top:0.3rem;"><?php echo $clientCount; ?></div>
    </div>
    <div class="stat-card-box" style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.1rem 1.2rem;">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Partners</div>
        <div class="stat-card-num" style="font-size:1.7rem; font-weight:900; color:#0f5132; margin-top:0.3rem;"><?php echo $partnerCount; ?></div>
    </div>
    <div class="stat-card-box" style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.1rem 1.2rem;">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Admins</div>
        <div class="stat-card-num" style="font-size:1.7rem; font-weight:900; color:#f1c40f; margin-top:0.3rem;"><?php echo $adminCount; ?></div>
    </div>
</div>

<!-- 4-TAB FILTER SWITCHER -->
<div style="display:flex; gap:0.6rem; margin-bottom:1.2rem; border-bottom:2px solid var(--border-color); padding-bottom:0.8rem; flex-wrap:wrap;">
    <a href="<?php echo APP_URL; ?>/admin/users.php?tab=all" 
       class="btn <?php echo ($activeTab === 'all') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.5rem 1.2rem; font-size:0.85rem;">
        👥 All Accounts (<?php echo $totalUsers; ?>)
    </a>
    <a href="<?php echo APP_URL; ?>/admin/users.php?tab=partners" 
       class="btn <?php echo ($activeTab === 'partners') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.5rem 1.2rem; font-size:0.85rem;">
        🤝 Agency Partners (<?php echo $partnerCount; ?>)
    </a>
    <a href="<?php echo APP_URL; ?>/admin/users.php?tab=clients" 
       class="btn <?php echo ($activeTab === 'clients') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.5rem 1.2rem; font-size:0.85rem;">
        👤 Regular Clients (<?php echo $clientCount; ?>)
    </a>
    <a href="<?php echo APP_URL; ?>/admin/users.php?tab=admins" 
       class="btn <?php echo ($activeTab === 'admins') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.5rem 1.2rem; font-size:0.85rem;">
        👑 System Admins (<?php echo $adminCount; ?>)
    </a>
</div>

<!-- Search Bar -->
<div style="margin-bottom:1.2rem; background:#fff; padding:0.8rem 1rem; border-radius:12px; border:1px solid var(--border-color); display:flex; align-items:center; gap:0.8rem;">
    <span style="font-size:1.2rem;">🔍</span>
    <input type="text" id="userSearchInput" onkeyup="filterUsers()" placeholder="Search users by real name, email, phone..." class="form-control" style="border:none; padding:0; outline:none; background:transparent; font-size:0.9rem;">
</div>

<!-- Users Table -->
<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden;">
    <div class="table-scroll-wrapper">
        <table id="usersTable" style="width:100%; border-collapse:collapse; font-size:0.88rem;">
            <thead>
                <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Real Name &amp; ID</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Gmail &amp; Contact</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Role Badge</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Auth Provider</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Joined On</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Role Control / Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($filteredUsers)): ?>
                <tr><td colspan="6" style="text-align:center; padding:3rem; color:var(--text-muted);">No users found in database.</td></tr>
            <?php else: ?>
            <?php foreach ($filteredUsers as $u):
                $cleanPhone = preg_replace('/[^0-9]/', '', $u['phone'] ?? '');
                $waUrl = !empty($cleanPhone) ? "https://wa.me/" . (strlen($cleanPhone) === 10 ? "91" . $cleanPhone : $cleanPhone) : '';
                $provider = $u['auth_provider'] ?? (strpos($u['id']??'', 'google')!==false ? 'google' : 'email');
            ?>
            <tr style="border-bottom:1px solid #f5f2ec;">
                <td style="padding:0.85rem 1rem;">
                    <strong style="font-size:0.92rem; color:var(--text-color);"><?php echo htmlspecialchars($u['name'] ?? 'User'); ?></strong><br>
                    <code style="font-size:0.75rem; color:var(--text-muted);"><?php echo htmlspecialchars($u['id']); ?></code>
                </td>
                <td style="padding:0.85rem 1rem;">
                    <a href="mailto:<?php echo htmlspecialchars($u['email']??''); ?>" style="color:var(--primary-accent); font-weight:700; text-decoration:none;">📧 <?php echo htmlspecialchars($u['email']??'—'); ?></a><br>
                    <small style="color:var(--text-muted);">📱 <?php echo htmlspecialchars($u['phone']??'No Phone'); ?></small>
                </td>
                <td style="padding:0.85rem 1rem;">
                    <?php echo userRoleBadge($u, $partnerMap); ?>
                </td>
                <td style="padding:0.85rem 1rem;">
                    <?php if ($provider === 'google'): ?>
                        <span style="background:#FAF9F6; border:1px solid var(--border-color); padding:3px 9px; border-radius:10px; font-size:0.75rem; font-weight:700;">🌐 Google SSO</span>
                    <?php else: ?>
                        <span style="background:#FAF9F6; border:1px solid var(--border-color); padding:3px 9px; border-radius:10px; font-size:0.75rem; font-weight:700;">✉️ Email &amp; Pass</span>
                    <?php endif; ?>
                </td>
                <td style="padding:0.85rem 1rem; font-size:0.8rem; color:var(--text-muted);">
                    <?php echo !empty($u['created_at']) ? date('d M Y, h:i A', strtotime($u['created_at'])) : '—'; ?>
                </td>
                <td style="padding:0.85rem 1rem;">
                    <div style="display:flex; flex-direction:column; gap:0.4rem; min-width:180px;">
                        <form method="POST" style="display:flex; gap:0.4rem;">
                            <input type="hidden" name="update_user_role" value="1">
                            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($u['id']); ?>">
                            <select name="new_role" style="font-size:0.78rem; padding:4px 6px; border:1px solid var(--border-color); border-radius:6px; background:#FAF9F6; flex:1;">
                                <option value="client"  <?php echo (($u['role']??'client') === 'client') ? 'selected' : ''; ?>>Set Client</option>
                                <option value="partner" <?php echo (($u['role']??'') === 'partner') ? 'selected' : ''; ?>>Set Partner</option>
                                <option value="admin"   <?php echo (($u['role']??'') === 'admin') ? 'selected' : ''; ?>>Set Admin</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm" style="font-size:0.75rem; padding:3px 8px;">Update</button>
                        </form>

                        <div style="display:flex; gap:0.4rem;">
                            <?php if ($waUrl): ?>
                            <a href="<?php echo $waUrl; ?>" target="_blank" class="btn btn-outline btn-sm" style="font-size:0.72rem; padding:2px 6px; color:#27ae60; border-color:#27ae60;">💬 WhatsApp</a>
                            <?php endif; ?>
                            <?php if ($u['id'] !== $currentUser['id']): ?>
                            <a href="?action=delete&uid=<?php echo urlencode($u['id']); ?>" onclick="return confirm('Delete user <?php echo htmlspecialchars($u['name']); ?>?')" class="btn btn-outline btn-sm" style="font-size:0.72rem; padding:2px 6px; color:#c0392b; border-color:#c0392b;">🗑 Delete</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterUsers() {
    const input = document.getElementById('userSearchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('usersTable');
    const trs = table.getElementsByTagName('tr');

    for (let i = 1; i < trs.length; i++) {
        const tr = trs[i];
        const text = tr.innerText.toLowerCase();
        if (text.indexOf(filter) > -1) {
            tr.style.display = '';
        } else {
            tr.style.display = 'none';
        }
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
