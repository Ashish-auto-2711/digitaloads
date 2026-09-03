<?php
define('PAGE_TITLE', 'Partner Profile & Account Settings');
require_once __DIR__ . '/header.php';

$userId = $user['id'];

// Load fresh user data from Supabase DB
$userRecords = insforge()->select('users', ['id' => $userId]);
$userData = $userRecords[0] ?? $user;

// Load partner data
$partnerRecords = insforge()->select('partners', ['user_id' => $userId]);
$partnerData = $partnerRecords[0] ?? [];

$msg = '';
$msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ─── 1. UPDATE PERSONAL DETAILS & PROFILE PICTURE ───────────────────────
    if ($action === 'update_profile') {
        $name  = sanitize($_POST['name'] ?? '');
        $email = strtolower(trim(sanitize($_POST['email'] ?? '')));
        $phone = sanitize($_POST['phone'] ?? '');
        $city  = sanitize($_POST['city'] ?? '');
        $state = sanitize($_POST['state'] ?? '');
        $salesChannel = sanitize($_POST['sales_channel'] ?? '');
        $businessNiche = sanitize($_POST['business_niche'] ?? '');
        $bio = sanitize($_POST['bio'] ?? '');

        // Profile Image Upload Handling
        $profileImageUrl = $userData['profile_image_url'] ?? '';
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $newFileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                $destPath = UPLOAD_DIR . $newFileName;
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $destPath)) {
                    // Compress image using helper
                    compressImage($destPath, $destPath, 80);
                    $profileImageUrl = UPLOAD_URL . $newFileName;
                }
            }
        }

        if (empty($name) || empty($email)) {
            $msg = "Full Name and Email Address are required.";
            $msgType = 'danger';
        } else {
            // Update users table in Supabase DB
            insforge()->update('users', $userId, [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'profile_image_url' => $profileImageUrl
            ]);

            // Update partners table
            if (!empty($partnerData)) {
                insforge()->update('partners', $partnerData['id'], [
                    'display_name' => $name,
                    'profile_picture' => $profileImageUrl,
                    'city' => $city,
                    'state' => $state,
                    'sales_channel' => $salesChannel,
                    'business_niche' => $businessNiche,
                    'bio' => $bio
                ]);
            }

            // Sync Active Session
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['phone'] = $phone;
            $_SESSION['user']['profile_image_url'] = $profileImageUrl;

            $msg = "Profile details updated successfully!";
            
            // Reload fresh data
            $userRecords = insforge()->select('users', ['id' => $userId]);
            $userData = $userRecords[0] ?? $user;
            $partnerRecords = insforge()->select('partners', ['user_id' => $userId]);
            $partnerData = $partnerRecords[0] ?? [];
        }
    }

    // ─── 2. UPDATE PAYOUT & BANK ACCOUNT DETAILS ────────────────────────────
    elseif ($action === 'update_payout') {
        $panNumber = strtoupper(sanitize($_POST['pan_number'] ?? ''));
        $bankAcc = sanitize($_POST['bank_acc_number'] ?? '');
        $bankIfsc = strtoupper(sanitize($_POST['bank_ifsc'] ?? ''));
        $holderName = sanitize($_POST['account_holder_name'] ?? '');

        if (!empty($partnerData)) {
            insforge()->update('partners', $partnerData['id'], [
                'pan_number' => encryptData($panNumber),
                'bank_acc_number' => encryptData($bankAcc),
                'bank_ifsc' => $bankIfsc,
                'account_holder_name' => $holderName
            ]);
            $msg = "Bank Account & Payout details updated securely!";
            $partnerRecords = insforge()->select('partners', ['user_id' => $userId]);
            $partnerData = $partnerRecords[0] ?? [];
        }
    }

    // ─── 3. CHANGE PASSWORD ──────────────────────────────────────────────────
    elseif ($action === 'change_password') {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass     = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if (empty($currentPass) || empty($newPass)) {
            $msg = "Please enter your current and new password.";
            $msgType = 'danger';
        } elseif ($newPass !== $confirmPass) {
            $msg = "New password and confirmation do not match.";
            $msgType = 'danger';
        } elseif (strlen($newPass) < 6) {
            $msg = "New password must be at least 6 characters long.";
            $msgType = 'danger';
        } else {
            // Verify current password hash
            if (!empty($userData['password_hash']) && !password_verify($currentPass, $userData['password_hash'])) {
                $msg = "Current password is incorrect.";
                $msgType = 'danger';
            } else {
                $newHash = password_hash($newPass, PASSWORD_DEFAULT);
                insforge()->update('users', $userId, ['password_hash' => $newHash]);
                
                // Password hash updated above — no auth API call needed.

                $msg = "Password updated successfully!";
            }
        }
    }
}

// Decrypt bank payout details for display
$decryptedPan  = !empty($partnerData['pan_number']) ? decryptData($partnerData['pan_number']) : '';
$decryptedBank = !empty($partnerData['bank_acc_number']) ? decryptData($partnerData['bank_acc_number']) : '';
?>

<div style="max-width: 960px; margin: 0 auto; padding-bottom: 4rem;">
    
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--text-color); margin: 0 0 0.3rem 0;">
                ⚙️ Partner Profile &amp; Account Settings
            </h1>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">
                Manage your display profile, payout banking details, and account security.
            </p>
        </div>
        <div class="badge-sticker <?php echo $badge['css_class']; ?>">
            <?php echo $badge['icon']; ?> <?php echo $badge['name']; ?> (<?php echo number_format($partnerData['commission_percentage'] ?? 20, 0); ?>% Commission)
        </div>
    </div>

    <?php if (!empty($msg)): ?>
        <div style="padding: 1rem 1.2rem; border-radius: 14px; font-size: 0.9rem; font-weight: 700; margin-bottom: 1.8rem; <?php echo $msgType==='danger' ? 'background:#f8d7da; color:#721c24; border:1px solid #f5c6cb;' : 'background:#d1e7dd; color:#0f5132; border:1px solid #badbcc;'; ?>">
            <?php echo htmlspecialchars($msg); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.8rem;">
        
        <!-- CARD 1: PERSONAL PROFILE & AVATAR -->
        <div class="glass-card" style="background: #FFFFFF; padding: 1.8rem; border-radius: 20px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.03);">
            <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-color); margin-bottom: 1.4rem; border-left: 4px solid var(--primary-accent); padding-left: 0.6rem;">
                👤 Personal Profile Details
            </h3>

            <form method="POST" action="profile.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update_profile">

                <!-- Profile Picture Preview & Upload -->
                <div style="display: flex; align-items: center; gap: 1.2rem; margin-bottom: 1.5rem; background: #FAF9F6; padding: 1rem; border-radius: 16px; border: 1px dashed var(--border-color);">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: var(--primary-accent); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; font-weight: 800; overflow: hidden; flex-shrink: 0; border: 2px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                        <?php if (!empty($userData['profile_image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($userData['profile_image_url']); ?>" alt="Profile" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <?php echo strtoupper(substr($userData['name'] ?? 'P', 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--text-color); margin-bottom: 0.3rem;">Profile Picture / Avatar</label>
                        <input type="file" name="profile_image" accept="image/*" style="font-size: 0.8rem;">
                    </div>
                </div>

                <div class="auth-input-group">
                    <label class="form-label">Full Display Name *</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($userData['name'] ?? ''); ?>">
                </div>

                <div class="auth-input-group" style="margin-top: 1rem;">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>">
                </div>

                <div class="auth-input-group" style="margin-top: 1rem;">
                    <label class="form-label">Phone / WhatsApp Number</label>
                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>" placeholder="+91 9811122233">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; margin-top: 1rem;">
                    <div>
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($partnerData['city'] ?? ''); ?>" placeholder="e.g. Lucknow">
                    </div>
                    <div>
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($partnerData['state'] ?? ''); ?>" placeholder="e.g. Uttar Pradesh">
                    </div>
                </div>

                <div class="auth-input-group" style="margin-top: 1rem;">
                    <label class="form-label">Primary Sales Channel</label>
                    <input type="text" name="sales_channel" class="form-control" value="<?php echo htmlspecialchars($partnerData['sales_channel'] ?? ''); ?>" placeholder="e.g. Direct Meetings, Social Media">
                </div>

                <div class="auth-input-group" style="margin-top: 1rem;">
                    <label class="form-label">Business Niche / Bio</label>
                    <textarea name="bio" class="form-control" rows="3" placeholder="Short description of your partner agency or business reach..."><?php echo htmlspecialchars($partnerData['bio'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 0.8rem; font-weight: 800;">
                    Save Profile Changes ➔
                </button>
            </form>
        </div>

        <div>
            <!-- CARD 2: PAYOUT & BANKING DETAILS -->
            <div class="glass-card" style="background: #FFFFFF; padding: 1.8rem; border-radius: 20px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.03); margin-bottom: 1.8rem;">
                <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-color); margin-bottom: 1.4rem; border-left: 4px solid #27ae60; padding-left: 0.6rem;">
                    🏦 Payout &amp; Bank Details (Encrypted)
                </h3>

                <form method="POST" action="profile.php">
                    <input type="hidden" name="action" value="update_payout">

                    <div class="auth-input-group">
                        <label class="form-label">PAN Card Number</label>
                        <input type="text" name="pan_number" class="form-control" value="<?php echo htmlspecialchars($decryptedPan); ?>" placeholder="ABCDE1234F" style="text-transform: uppercase;">
                    </div>

                    <div class="auth-input-group" style="margin-top: 1rem;">
                        <label class="form-label">Account Holder Name</label>
                        <input type="text" name="account_holder_name" class="form-control" value="<?php echo htmlspecialchars($partnerData['account_holder_name'] ?? ''); ?>" placeholder="As per bank records">
                    </div>

                    <div class="auth-input-group" style="margin-top: 1rem;">
                        <label class="form-label">Bank Account Number</label>
                        <input type="text" name="bank_acc_number" class="form-control" value="<?php echo htmlspecialchars($decryptedBank); ?>" placeholder="91823712893712">
                    </div>

                    <div class="auth-input-group" style="margin-top: 1rem;">
                        <label class="form-label">Bank IFSC Code</label>
                        <input type="text" name="bank_ifsc" class="form-control" value="<?php echo htmlspecialchars($partnerData['bank_ifsc'] ?? ''); ?>" placeholder="SBIN0001234" style="text-transform: uppercase;">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 0.8rem; font-weight: 800; background: #27ae60; border-color: #27ae60;">
                        Update Payout Details ➔
                    </button>
                </form>
            </div>

            <!-- CARD 3: CHANGE PASSWORD -->
            <div class="glass-card" style="background: #FFFFFF; padding: 1.8rem; border-radius: 20px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.03);">
                <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-color); margin-bottom: 1.4rem; border-left: 4px solid var(--secondary-accent); padding-left: 0.6rem;">
                    🔒 Change Security Password
                </h3>

                <form method="POST" action="profile.php">
                    <input type="hidden" name="action" value="change_password">

                    <div class="auth-input-group">
                        <label class="form-label">Current Password *</label>
                        <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                    </div>

                    <div class="auth-input-group" style="margin-top: 1rem;">
                        <label class="form-label">New Password *</label>
                        <input type="password" name="new_password" class="form-control" required placeholder="Minimum 6 characters">
                    </div>

                    <div class="auth-input-group" style="margin-top: 1rem;">
                        <label class="form-label">Confirm New Password *</label>
                        <input type="password" name="confirm_password" class="form-control" required placeholder="Repeat new password">
                    </div>

                    <button type="submit" class="btn btn-outline" style="width: 100%; margin-top: 1.5rem; padding: 0.8rem; font-weight: 800;">
                        Update Password ➔
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
