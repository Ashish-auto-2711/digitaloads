<?php
define('PAGE_TITLE', 'All Users & Role Management');
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../config/insforge.php';

$allUsers = insforge()->select('users');

// Sort users: Leader first, then admins, then partners, then clients
usort($allUsers, function($a, $b) {
    if (strtolower($a['email']) === 'ak0002711@gmail.com') return -1;
    if (strtolower($b['email']) === 'ak0002711@gmail.com') return 1;
    return strcmp($a['name'], $b['name']);
});
?>

<!-- 🌟 ALL USERS & ROLE MANAGEMENT HEADER -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <span class="badge-sticker badge-premium" style="margin-bottom: 0.5rem;">INSFORGE USER DIRECTORY</span>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-color); margin: 0;">
            All Registered Users &amp; Roles
        </h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0.3rem 0 0 0;">
            Manage access control, promote partners &amp; sub-admins. Leader role is permanent.
        </p>
    </div>
    <div style="background: #FFFFFF; padding: 0.6rem 1.2rem; border-radius: 14px; border: 1px solid var(--border-color); font-weight: 700; font-size: 0.88rem;">
        Total Registered Users: <span style="color: var(--primary-accent);"><?php echo count($allUsers); ?></span>
    </div>
</div>

<!-- 🍞 FRONTEND TOAST NOTIFICATION CONTAINER -->
<div id="toastNotification" style="display: none; position: fixed; bottom: 2rem; right: 2rem; z-index: 99999; padding: 1rem 1.5rem; border-radius: 12px; font-weight: 700; font-size: 0.9rem; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: all 0.3s ease;"></div>

<!-- 📋 USERS DIRECTORY TABLE -->
<div class="glass-card" style="background: #FFFFFF; border-radius: 20px; padding: 1.5rem; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
    <div class="table-responsive" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px;">
                    <th style="padding: 1rem 0.8rem;">User</th>
                    <th style="padding: 1rem 0.8rem;">Email</th>
                    <th style="padding: 1rem 0.8rem;">Phone</th>
                    <th style="padding: 1rem 0.8rem;">Provider</th>
                    <th style="padding: 1rem 0.8rem;">Current Role</th>
                    <th style="padding: 1rem 0.8rem;">Change Role</th>
                    <th style="padding: 1rem 0.8rem;">Created At</th>
                    <th style="padding: 1rem 0.8rem;">Last Login</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allUsers)): ?>
                    <tr>
                        <td colspan="8" style="padding: 3rem; text-align: center; color: var(--text-muted);">
                            No users found in InsForge database.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($allUsers as $u): 
                        $isLeader = (strtolower($u['email'] ?? '') === 'ak0002711@gmail.com');
                        $currentRole = strtolower($u['role'] ?? 'client');
                        $avatarUrl = !empty($u['avatar_url']) ? $u['avatar_url'] : (!empty($u['profile_image_url']) ? $u['profile_image_url'] : 'https://ui-avatars.com/api/?name=' . urlencode($u['name'] ?? 'User') . '&background=D97757&color=fff');
                        $authProvider = $u['auth_provider'] ?? 'email';
                    ?>
                        <tr style="border-bottom: 1px solid var(--border-color); transition: background 0.2s ease;">
                            <!-- User Name & Avatar -->
                            <td style="padding: 0.9rem 0.8rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="<?php echo htmlspecialchars($u['name'] ?? ''); ?>" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border-color);" loading="lazy">
                                    <div>
                                        <strong style="color: var(--text-color); display: block; font-size: 0.92rem;">
                                            <?php echo htmlspecialchars($u['name'] ?? 'Unnamed'); ?>
                                        </strong>
                                        <?php if ($isLeader): ?>
                                            <span style="font-size: 0.68rem; background: #1E1E1E; color: #FFD700; padding: 1px 6px; border-radius: 6px; font-weight: 800;">PRIMARY LEADER</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td style="padding: 0.9rem 0.8rem; font-weight: 600; color: #2c3e50;">
                                <?php echo htmlspecialchars($u['email'] ?? '-'); ?>
                            </td>

                            <!-- Phone -->
                            <td style="padding: 0.9rem 0.8rem; color: var(--text-muted);">
                                <?php echo htmlspecialchars($u['phone'] ?? '-'); ?>
                            </td>

                            <!-- Provider Badge -->
                            <td style="padding: 0.9rem 0.8rem;">
                                <?php if (strtolower($authProvider) === 'google'): ?>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; background: #e8f0fe; color: #1a73e8; padding: 3px 8px; border-radius: 10px; font-size: 0.75rem; font-weight: 700;">
                                        🌐 Google
                                    </span>
                                <?php else: ?>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; background: #f1f3f5; color: #495057; padding: 3px 8px; border-radius: 10px; font-size: 0.75rem; font-weight: 700;">
                                        ✉️ Email
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Current Role Badge -->
                            <td style="padding: 0.9rem 0.8rem;" id="role-badge-<?php echo $u['id']; ?>">
                                <?php if ($currentRole === 'admin'): ?>
                                    <span style="background: #1E1E1E; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 800;">Admin</span>
                                <?php elseif ($currentRole === 'partner'): ?>
                                    <span style="background: var(--secondary-accent); color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 800;">Partner</span>
                                <?php else: ?>
                                    <span style="background: #e9ecef; color: #495057; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700;">Client</span>
                                <?php endif; ?>
                            </td>

                            <!-- Change Role Dropdown / Disabled -->
                            <td style="padding: 0.9rem 0.8rem;">
                                <?php if ($isLeader): ?>
                                    <span style="font-size: 0.78rem; font-weight: 800; color: #27ae60; background: #e8f8f0; padding: 4px 10px; border-radius: 8px;">
                                        🔒 Permanent Admin
                                    </span>
                                <?php else: ?>
                                    <select onchange="updateUserRole('<?php echo $u['id']; ?>', this.value, this)" style="padding: 0.4rem 0.7rem; border-radius: 8px; border: 1px solid var(--border-color); font-size: 0.82rem; font-weight: 700; background: #FAF9F6; cursor: pointer;">
                                        <option value="client" <?php echo ($currentRole === 'client') ? 'selected' : ''; ?>>Client</option>
                                        <option value="partner" <?php echo ($currentRole === 'partner') ? 'selected' : ''; ?>>Partner</option>
                                        <option value="admin" <?php echo ($currentRole === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                <?php endif; ?>
                            </td>

                            <!-- Created At -->
                            <td style="padding: 0.9rem 0.8rem; color: var(--text-muted); font-size: 0.78rem;">
                                <?php echo !empty($u['created_at']) ? date('M d, Y H:i', strtotime($u['created_at'])) : '-'; ?>
                            </td>

                            <!-- Last Login At -->
                            <td style="padding: 0.9rem 0.8rem; color: var(--text-muted); font-size: 0.78rem;">
                                <?php echo !empty($u['last_login_at']) ? date('M d, Y H:i', strtotime($u['last_login_at'])) : '-'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function showToast(message, isSuccess = true) {
    const toast = document.getElementById('toastNotification');
    toast.style.display = 'block';
    toast.style.background = isSuccess ? '#1E1E1E' : '#e74c3c';
    toast.style.color = '#FFFFFF';
    toast.innerText = (isSuccess ? '✅ ' : '⚠️ ') + message;
    
    setTimeout(() => {
        toast.style.display = 'none';
    }, 4000);
}

function updateUserRole(userId, newRole, selectElem) {
    selectElem.disabled = true;

    fetch('<?php echo APP_URL; ?>/admin/update-user-role.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            user_id: userId,
            new_role: newRole
        })
    })
    .then(res => res.json())
    .then(data => {
        selectElem.disabled = false;
        if (data.success) {
            showToast(data.message, true);
            
            // Update badge UI dynamically
            const badgeCell = document.getElementById('role-badge-' + userId);
            if (badgeCell) {
                if (newRole === 'admin') {
                    badgeCell.innerHTML = '<span style="background: #1E1E1E; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 800;">Admin</span>';
                } else if (newRole === 'partner') {
                    badgeCell.innerHTML = '<span style="background: var(--secondary-accent); color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 800;">Partner</span>';
                } else {
                    badgeCell.innerHTML = '<span style="background: #e9ecef; color: #495057; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700;">Client</span>';
                }
            }
        } else {
            showToast(data.error || 'Failed to update role.', false);
        }
    })
    .catch(err => {
        selectElem.disabled = false;
        showToast('Network error while updating user role.', false);
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
