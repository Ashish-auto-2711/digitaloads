<?php
define('PAGE_TITLE', 'Detailed Partner Application');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/notification.php';
require_once __DIR__ . '/includes/sheet_logger.php';

$currentUser = getCurrentUser();
$message = '';
$error = '';
$success = false;

// ─── LOGIN ENFORCEMENT ────────────────────────────────────────────────────────
if (!$currentUser) {
    ?>
    <section style="padding: 4.5rem 1rem; text-align: center; min-height: 70vh; display: flex; align-items: center; justify-content: center;">
        <div class="container" style="max-width: 520px;">
            <div style="background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 24px; padding: 3rem 2.2rem; box-shadow: 0 16px 48px rgba(0,0,0,0.06);">
                <div style="font-size: 3.5rem; margin-bottom: 0.8rem;">🔐</div>
                <span class="badge-sticker badge-premium" style="margin-bottom: 0.8rem;">ACCOUNT LOGIN REQUIRED</span>
                <h2 style="font-size: 1.8rem; font-weight: 900; margin: 0.5rem 0 1rem; color: var(--text-color);">
                    Sign In to Apply
                </h2>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;">
                    To fill out the Partner Application form and join our Certified Partner Network, please sign in to your Digitaload account or create a free profile first.
                </p>
                <a href="<?php echo APP_URL; ?>/login.php?redirect=partner-application.php" class="sleek-black-btn" style="padding: 1rem 2rem; font-size: 1rem; text-decoration: none; font-weight: 800; display: inline-block; width: 100%; box-sizing: border-box; text-align: center;">
                    Sign In / Create Account to Apply ➔
                </a>
            </div>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// ─── HANDLE FORM SUBMISSION ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log('[CHECKPOINT] STEP 1: POST received');
    
    $csrfCheck = verifyCsrfToken($_POST['csrf_token'] ?? '');
    error_log('[CHECKPOINT] STEP 2: CSRF check result: ' . ($csrfCheck ? 'true' : 'false'));

    if (!$csrfCheck) {
        $error = 'Security validation failed (CSRF token missing or expired). Please try again.';
        error_log('CSRF FAILED: submitted=' . ($_POST['csrf_token'] ?? 'MISSING') . ' session=' . ($_SESSION['csrf_token'] ?? 'MISSING'));
    } else {
        $name = sanitize($_POST['name'] ?? $currentUser['name']);
        $email = sanitize($_POST['email'] ?? $currentUser['email']);
        $phone = sanitize($_POST['phone'] ?? $currentUser['phone'] ?? '');
        $city = sanitize($_POST['city'] ?? '');
        $state = sanitize($_POST['state'] ?? '');
        $linkedin_url = sanitize($_POST['linkedin_url'] ?? '');
        $social_url = sanitize($_POST['social_url'] ?? '');
        $sales_channel = sanitize($_POST['sales_channel'] ?? '');

        $owns_business = sanitize($_POST['owns_business'] ?? 'No');
        $business_niche = sanitize($_POST['business_niche'] ?? '');
        $monthly_reach = sanitize($_POST['monthly_reach'] ?? '0-5');
        $reason_to_join = sanitize($_POST['reason_to_join'] ?? '');

        $pan_number = sanitize($_POST['pan_number'] ?? '');
        $bank_acc_number = sanitize($_POST['bank_acc_number'] ?? '');
        $bank_ifsc = sanitize($_POST['bank_ifsc'] ?? '');
        $account_holder_name = sanitize($_POST['account_holder_name'] ?? '');

        if (empty($name) || empty($email) || empty($phone) || empty($city) || empty($state) || empty($sales_channel)) {
            $error = "Please fill in all required fields marked with *.";
            error_log('[CHECKPOINT] STEP 3: validation FAILED - error=' . $error);
        } else {
            error_log('[CHECKPOINT] STEP 3: validation passed');
            $userId = $currentUser['id'];

            try {
                error_log('[DEBUG PARTNER APP] POST payload: ' . json_encode($_POST));
                error_log('[DEBUG PARTNER APP] User ID: ' . json_encode($userId));

                // Update user email, phone, and role in Supabase DB & Session
                $userUpRes = insforge()->update('users', $userId, ['role' => 'partner', 'email' => $email, 'phone' => $phone]);
                error_log('[DEBUG PARTNER APP] User update res: ' . json_encode($userUpRes));

                $_SESSION['user']['email'] = $email;
                $_SESSION['user']['phone'] = $phone;
                $_SESSION['user']['name']  = $name;

                // Combine social URLs
                $channelFullInfo = $sales_channel . ($social_url ? " | Social: $social_url" : '');

                // Check if partner record exists
                $existingPartner = insforge()->select('partners', ['user_id' => $userId]);
                error_log('[DEBUG PARTNER APP] Existing partner check res: ' . json_encode($existingPartner));

                $partnerData = [
                    'user_id'             => $userId,
                    'city'                => $city,
                    'state'               => $state,
                    'pan_number'          => encryptData($pan_number),
                    'bank_account_number' => encryptData($bank_acc_number),
                    'bank_ifsc'           => strtoupper($bank_ifsc),
                    'bank_account_name'   => $account_holder_name,
                    'badge_tier'          => 'bronze',
                    'is_approved'         => false,
                    'bio'                 => "Business: $owns_business | Niche: $business_niche | Reach: $monthly_reach | Channel: $channelFullInfo | LinkedIn: $linkedin_url | Reason: " . substr($reason_to_join, 0, 150)
                ];

                if (empty($existingPartner)) {
                    $partnerData['id']         = generateUuidV4();
                    $partnerData['created_at'] = date('Y-m-d H:i:s');
                    error_log('[CHECKPOINT] STEP 4: about to insert partners');
                    error_log('[DEBUG PARTNER APP] BEFORE INSERT partners payload: ' . json_encode($partnerData));
                    $insRes = insforge()->insert('partners', [$partnerData]);
                    error_log('[CHECKPOINT] STEP 5: insert result: ' . json_encode($insRes));
                } else {
                    error_log('[CHECKPOINT] STEP 4: about to update partners');
                    error_log('[DEBUG PARTNER APP] BEFORE UPDATE partners payload: ' . json_encode($partnerData));
                    $upRes = insforge()->update('partners', $existingPartner[0]['id'], $partnerData);
                    error_log('[CHECKPOINT] STEP 5: update result: ' . json_encode($upRes));
                }
            } catch (Throwable $e) {
                error_log('[DEBUG PARTNER APP] EXCEPTION: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            }

            // Mirror log to Google Sheet
            error_log('[CHECKPOINT] STEP 6: about to log to sheet');
            logToSheet('Partner_Applications', [
                date('Y-m-d H:i:s'),
                $name,
                $email,
                $phone,
                $city,
                $business_niche,
                $reason_to_join,
                'pending'
            ]);
            error_log('[CHECKPOINT] STEP 7: sheet log done');

            // Update session
            $_SESSION['user']['role'] = 'partner';

            $success = true;
            NotificationSystem::sendAdminAlert("New Partner Application: $name ($email) - $city, $state");
        }
    }
}
?>

<section style="padding: 3.5rem 0 5rem 0;">
    <div class="container">
        
        <!-- Header Banner -->
        <div style="text-align: center; max-width: 760px; margin: 0 auto 3rem auto;">
            <span class="badge-sticker badge-sales-god" style="margin-bottom: 1rem;">PARTNER ONBOARDING</span>
            <h1 style="font-size: 2.6rem; font-weight: 800; color: var(--text-color); margin-bottom: 0.8rem; line-height: 1.25;">
                Detailed Partner Application
            </h1>
            <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.6;">
                Logged in as <strong><?php echo htmlspecialchars($currentUser['name']); ?></strong> (<?php echo htmlspecialchars($currentUser['email']); ?>). Complete the application below.
            </p>
        </div>

        <?php if ($success): ?>
            <div class="glass-card" style="max-width: 680px; margin: 0 auto; padding: 3rem; text-align: center; border: 2px solid #27ae60; background: #f0fff4;">
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">🎉</div>
                <h2 style="color: #27ae60; margin-bottom: 0.8rem; font-weight: 800;">Application Submitted Successfully!</h2>
                <p style="color: var(--text-color); margin-bottom: 1.8rem; line-height: 1.6;">
                    Welcome onboard, <strong><?php echo htmlspecialchars($name); ?></strong>! Your partner profile has been created and submitted for verification.
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo APP_URL; ?>/partner/index.php" class="btn btn-primary" style="padding: 0.8rem 2rem;">Go to Partner Dashboard ➔</a>
                    <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-outline" style="padding: 0.8rem 2rem;">Browse Plans &amp; Services</a>
                </div>
            </div>
        <?php else: ?>

            <div class="glass-card partner-form-card">
                
                <?php if ($error): ?>
                    <div style="background: #fff0f0; border: 1px solid #ff4d4d; color: #cc0000; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; text-align: center; font-weight: 600;">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- The Single-Page Form -->
                <form method="POST" id="detailedPartnerForm">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    
                    <!-- SECTION 1: PERSONAL & CONTACT INFORMATION -->
                    <div style="margin-bottom: 2.5rem;">
                        <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; color: var(--text-color); border-left: 4px solid var(--primary-accent); padding-left: 0.8rem; font-weight: 800;">
                            1. Personal &amp; Contact Information
                        </h3>
                        
                        <div class="partner-grid-two-col">
                            <div>
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($currentUser['name']); ?>">
                            </div>
                            <div>
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($currentUser['email']); ?>" placeholder="yourname@gmail.com">
                            </div>
                        </div>

                        <div class="partner-grid-two-col" style="margin-top: 1rem;">
                            <div>
                                <label class="form-label">Phone / WhatsApp Number *</label>
                                <input type="tel" name="phone" class="form-control" required placeholder="+91 9811122233" value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>">
                            </div>
                            <div>
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-control" required placeholder="e.g. Lucknow">
                            </div>
                        </div>

                        <div class="partner-grid-two-col" style="margin-top: 1rem;">
                            <div>
                                <label class="form-label">State / Region *</label>
                                <input type="text" name="state" class="form-control" required placeholder="e.g. Uttar Pradesh">
                            </div>
                            <div>
                                <label class="form-label">Primary Sales / Lead Generation Channel *</label>
                                <select name="sales_channel" class="form-control" required>
                                    <option value="">-- Select Primary Channel --</option>
                                    <option value="Direct Client Meetings / Local Agency Network">Direct Client Meetings / Local Agency Network</option>
                                    <option value="Social Media Outlets (Instagram, LinkedIn, YouTube)">Social Media Outlets (Instagram, LinkedIn, YouTube)</option>
                                    <option value="WhatsApp Business Groups & Community Marketing">WhatsApp Business Groups &amp; Community Marketing</option>
                                    <option value="Cold Outreach / Telecalling & Email Pitching">Cold Outreach / Telecalling &amp; Email Pitching</option>
                                    <option value="Software Reseller / IT Services Partner">Software Reseller / IT Services Partner</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin-top: 1rem;">
                            <label class="form-label">LinkedIn Profile or Website URL (Optional)</label>
                            <input type="url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/in/username">
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">

                    <!-- SECTION 2: BUSINESS CONTEXT & NETWORK REACH -->
                    <div style="margin-bottom: 2.5rem;">
                        <h3 style="font-size: 1.25rem; margin-bottom: 1.5rem; color: var(--text-color); border-left: 4px solid var(--secondary-accent); padding-left: 0.8rem; font-weight: 800;">
                            2. Business Context &amp; Network Reach
                        </h3>

                        <div class="partner-grid-two-col">
                            <div>
                                <label class="form-label">Do you own a registered agency or business?</label>
                                <select name="owns_business" class="form-control">
                                    <option value="No">No, I work independently / Freelancer</option>
                                    <option value="Yes">Yes, I own a registered Agency / Business</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Primary Niche / Target Industry</label>
                                <input type="text" name="business_niche" class="form-control" placeholder="e.g. E-Commerce, Local Businesses, Real Estate">
                            </div>
                        </div>

                        <div style="margin-top: 1rem;">
                            <label class="form-label">Estimated Monthly Client Reach</label>
                            <select name="monthly_reach" class="form-control">
                                <option value="1-5 clients">1-5 Potential Clients / Month</option>
                                <option value="5-15 clients">5-15 Potential Clients / Month</option>
                                <option value="15-30 clients">15-30 Potential Clients / Month</option>
                                <option value="30+ clients">30+ High Volume Network / Month</option>
                            </select>
                        </div>

                        <div style="margin-top: 1rem;">
                            <label class="form-label">Why do you want to join the Digitaload Partner Network?</label>
                            <textarea name="reason_to_join" rows="3" class="form-control" placeholder="Tell us about your background, client base, or sales goals..."></textarea>
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">

                    <!-- SECTION 3: SECURE VERIFICATION & PAYOUT BANKING -->
                    <div style="margin-bottom: 2rem;">
                        <h3 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--text-color); border-left: 4px solid var(--primary-accent); padding-left: 0.8rem; font-weight: 800;">
                            3. Secure Verification &amp; Bank Payout Data
                        </h3>

                        <div style="background: rgba(39, 174, 96, 0.08); border: 1px solid rgba(39, 174, 96, 0.3); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.85rem; color: #1a7a42; display: flex; gap: 0.8rem; align-items: center;">
                            <span style="font-size: 1.8rem;">🔒</span>
                            <div>
                                <strong>Bank Details for Direct Commission Payouts:</strong><br>
                                Your PAN &amp; Bank details are encrypted securely in our database for automated commission transfers.
                            </div>
                        </div>

                        <div class="partner-grid-two-col">
                            <div>
                                <label class="form-label">PAN Card Number</label>
                                <input type="text" name="pan_number" class="form-control" placeholder="e.g. ABCDE1234F" style="text-transform: uppercase;">
                            </div>
                            <div>
                                <label class="form-label">Account Holder Name</label>
                                <input type="text" name="account_holder_name" class="form-control" placeholder="As per bank passbook">
                            </div>
                        </div>

                        <div class="partner-grid-two-col" style="margin-top: 1rem;">
                            <div>
                                <label class="form-label">Bank Account Number</label>
                                <input type="text" name="bank_acc_number" class="form-control" placeholder="Enter bank account number">
                            </div>
                            <div>
                                <label class="form-label">IFSC Code</label>
                                <input type="text" name="bank_ifsc" class="form-control" placeholder="e.g. SBIN0001234" style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div style="margin-top: 2.5rem; text-align: center;">
                        <button type="submit" class="sleek-black-btn" style="padding: 1.1rem 3rem; font-size: 1.1rem; font-weight: 800; width: 100%; box-sizing: border-box; text-align: center; cursor: pointer; border-radius: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                            🚀 Submit Complete Partner Application ➔
                        </button>
                    </div>

                </form>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
