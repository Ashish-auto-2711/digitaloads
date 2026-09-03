<?php
define('PAGE_TITLE', 'Checkout & Billing Invoice');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/sheet_logger.php';

$serviceName = sanitize($_GET['service'] ?? 'Custom Website Package');
$basePrice = floatval($_GET['price'] ?? 16999);
$extraListings = intval($_GET['extra_listings'] ?? 0);
$hasAdminPanel = !empty($_GET['admin_panel']);

$isInter = isInternationalUser();

// Price Calculations
$adminPanelCost = $hasAdminPanel ? round($basePrice * 0.5) : 0;
$extraListingsCost = $extraListings * ($isInter ? 150 : 50);

$subtotal = $basePrice + $adminPanelCost + $extraListingsCost;
$gstAmount = round($subtotal * 0.18, 2);
$grandTotal = round($subtotal + $gstAmount, 2);

$usdGrandTotal = round($grandTotal / 85, 2);
$usdSubtotal   = round($subtotal / 85, 2);
$usdGst        = round($gstAmount / 85, 2);


$success = false;
$orderId = '';
$name = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("<div style='font-family:sans-serif; text-align:center; padding:3rem;'><h2>Security Validation Failed</h2><p>Invalid CSRF security token. Please go back and try again.</p></div>");
    }
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $companyName = sanitize($_POST['company_name'] ?? '');
    $gstin = sanitize($_POST['gstin'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');
    $paymentMethod = 'Manual Verification by Digitaload Team';

    $clientId = generateUuidV4();
    $clientRecord = [
        'id' => $clientId,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'company_name' => $companyName,
        'gstin' => $gstin,
        'address' => $address,
        'city' => $city,
        'state' => $state,
        'pincode' => $pincode,
        'service_type' => $serviceName,
        'budget_range' => formatINR($grandTotal),
        'requirements' => "Order Checkout: $serviceName (Subtotal: ₹$subtotal + GST 18%: ₹$gstAmount = Total: ₹$grandTotal)",
        'status' => 'new_lead',
        'created_at' => date('Y-m-d H:i:s')
    ];
    insforge()->insert('clients', [$clientRecord]);

    $orderId = generateUuidV4();
    $orderRecord = [
        'id' => $orderId,
        'client_id' => $clientId,
        'service_name' => $serviceName,
        'subtotal' => $subtotal,
        'gst_amount' => $gstAmount,
        'actual_price' => $grandTotal,
        'payment_method' => $paymentMethod,
        'status' => 'Pending Verification',
        'created_at' => date('Y-m-d H:i:s')
    ];
    insforge()->insert('orders', [$orderRecord]);

    // Mirror log to Google Sheet
    logToSheet('Orders', [
        date('Y-m-d H:i:s'),
        $orderId,
        $name,
        $email,
        $serviceName,
        $grandTotal,
        'Pending Verification',
        $_SESSION['user']['name'] ?? '',
        'new'
    ]);

    $success = true;
}
?>

<!-- 🚀 CHECKOUT HERO SECTION -->
<section style="padding: 3.5rem 0 1.5rem 0; text-align: center;">
    <div class="container">
        <span class="badge-sticker badge-premium" style="margin-bottom: 0.8rem;">SECURE ORDER SUBMISSION</span>
        <h1 style="font-size: 2.2rem; font-weight: 800; color: var(--text-color); margin-bottom: 0.5rem;">
            Order Invoice & Billing Form
        </h1>
        <p style="color: var(--text-muted); font-size: 1rem; max-width: 620px; margin: 0 auto;">
            Fill in your billing details below. Our team will personally contact you on WhatsApp/Phone to verify requirements before payment.
        </p>
    </div>
</section>

<section style="padding: 1rem 0 5rem 0;">
    <div class="container">

        <?php if ($success): ?>
            <!-- 🎉 ORDER CONFIRMATION SUCCESS CARD -->
            <div class="glass-card text-center" style="max-width: 680px; margin: 0 auto; padding: 3rem 2rem; background: #FFFFFF; border-radius: 24px; border: 2px solid #27ae60; box-shadow: 0 20px 50px rgba(39, 174, 96, 0.15);">
                <div style="font-size: 3.5rem; margin-bottom: 1rem;">🎉</div>
                <span class="badge-sticker badge-sales-god" style="margin-bottom: 0.8rem;">ORDER SUBMITTED TO ADMIN</span>
                <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--text-color); margin-bottom: 0.5rem;">
                    Thank You, <?php echo htmlspecialchars($name); ?>!
                </h2>
                <p style="color: var(--text-muted); font-size: 1rem; margin-bottom: 1.8rem;">
                    Your order has been submitted to Digitaload Admin. Our team will <strong>manually reach out</strong> to you on WhatsApp or Phone to confirm project details and coordinate payment.
                </p>

                <!-- Invoice Summary Box -->
                <div style="background: #FAF9F6; border: 1px solid var(--border-color); border-radius: 16px; padding: 1.5rem; text-align: left; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 0.8rem; margin-bottom: 0.8rem;">
                        <strong>Order Reference ID:</strong>
                        <code style="font-size: 1rem; font-weight: 800; color: var(--primary-accent);"><?php echo $orderId; ?></code>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.4rem;">
                        <span>Selected Package:</span>
                        <strong><?php echo htmlspecialchars($serviceName); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.4rem;">
                        <span>Base Subtotal:</span>
                        <span><?php echo formatINR($subtotal); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.6rem; color: var(--text-muted);">
                        <span>GST @ 18%:</span>
                        <span><?php echo formatINR($gstAmount); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; border-top: 2px solid var(--border-color); padding-top: 0.8rem; font-size: 1.2rem; font-weight: 800; color: #27ae60;">
                        <span>Grand Total Payable:</span>
                        <span><?php echo formatINR($grandTotal); ?></span>
                    </div>
                </div>

                <div style="background: rgba(217,119,87,0.08); border: 1px solid rgba(217,119,87,0.25); border-radius: 12px; padding: 1rem; text-align: left; margin-bottom: 1.8rem; font-size: 0.88rem;">
                    <strong>⏱️ What happens next?</strong><br>
                    <span style="color: var(--text-muted);">Our team will call/WhatsApp you within 24 hours to discuss requirements, share project timeline, and coordinate payment securely — no online payment required right now.</span>
                </div>

                <?php 
                    $waMessage = urlencode("Hello Digitaload Team! I just submitted Order #$orderId for $serviceName (Total: ₹$grandTotal). Please verify and share onboarding details.");
                    $waUrl = "https://wa.me/919695144087?text=" . $waMessage;
                ?>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo $waUrl; ?>" target="_blank" class="btn btn-primary" style="background: #27ae60; border-color: #27ae60; padding: 0.9rem 2rem; font-weight: 700; font-size: 1rem;">
                        💬 Message Us on WhatsApp ➔
                    </a>
                    <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-outline" style="padding: 0.9rem 1.8rem;">
                        ← Back to Pricing
                    </a>
                </div>
            </div>

        <?php else: ?>

            <!-- 🛒 CHECKOUT GRID: ORDER SUMMARY & BILLING FORM -->
            <div class="checkout-grid">
                
                <!-- Left Column: Itemized Order Invoice Card -->
                <div class="glass-card checkout-summary-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.8rem;">
                        <h3 style="font-size: 1.15rem; margin: 0; color: var(--text-color);">📋 Order Summary</h3>
                        <span class="badge-sticker badge-bronze" style="font-size: 0.7rem;">INVOICE DRAFT</span>
                    </div>

                    <div style="margin-bottom: 1.2rem;">
                        <h4 style="margin: 0 0 0.3rem 0; font-size: 1.05rem; color: var(--primary-accent);"><?php echo htmlspecialchars($serviceName); ?></h4>
                        <small style="color: var(--text-muted);">Digitaload High-Speed Delivery Package</small>
                    </div>

                    <!-- Item Breakdown -->
                    <div style="display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.9rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 1rem; margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Package Base Rate:</span>
                            <strong><?php echo formatINR($basePrice); ?></strong>
                        </div>
                        <?php if ($hasAdminPanel): ?>
                            <div style="display: flex; justify-content: space-between; color: #27ae60;">
                                <span>+ Custom Admin Panel (+50%):</span>
                                <strong>+<?php echo formatINR($adminPanelCost); ?></strong>
                            </div>
                        <?php endif; ?>
                        <?php if ($extraListings > 0): ?>
                            <div style="display: flex; justify-content: space-between; color: var(--secondary-accent);">
                                <span>+ <?php echo $extraListings; ?> Extra Listings (₹50/ea):</span>
                                <strong>+<?php echo formatINR($extraListingsCost); ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Subtotal, GST 18%, Grand Total -->
                    <div style="display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.92rem; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span>Subtotal (Excl. Tax):</span>
                            <strong><?php echo formatINR($subtotal); ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--text-muted);">
                            <span>Govt GST @ 18%:</span>
                            <strong style="color: var(--text-color);">+<?php echo formatINR($gstAmount); ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-top: 2px solid var(--border-color); padding-top: 0.8rem; font-size: 1.3rem; font-weight: 800; color: #27ae60;">
                            <span>Grand Total:</span>
                            <span><?php echo formatINR($grandTotal); ?></span>
                        </div>
                    </div>

                    <div style="background: rgba(39,174,96,0.07); padding: 0.9rem; border-radius: 10px; border: 1px solid rgba(39,174,96,0.2); font-size: 0.8rem; color: #27ae60; text-align: center; font-weight: 600;">
                        🔒 No payment online. Team contacts you manually.
                    </div>
                </div>

                <!-- Right Column: Billing Information Form -->
                <div class="glass-card checkout-form-card">
                    
                    <h3 style="font-size: 1.3rem; color: var(--text-color); margin-bottom: 0.3rem;">👤 Billing &amp; Contact Details</h3>
                    <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1.5rem;">Fill in your details below. Our team will personally contact you to verify requirements and arrange payment.</p>

                    <form action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        
                        <div class="floating-group" style="margin-bottom: 1.2rem;">
                            <input type="text" name="name" required class="floating-input" placeholder=" ">
                            <label class="floating-label">FULL NAME / CONTACT PERSON *</label>
                        </div>

                        <div class="form-grid-two-col">
                            <div class="floating-group">
                                <input type="email" name="email" required class="floating-input" placeholder=" ">
                                <label class="floating-label">EMAIL ADDRESS *</label>
                            </div>
                            <div class="floating-group">
                                <input type="tel" name="phone" required pattern="[0-9]{10}" class="floating-input" placeholder=" ">
                                <label class="floating-label">PHONE / WHATSAPP NUMBER *</label>
                            </div>
                        </div>

                        <div class="form-grid-two-col">
                            <div class="floating-group">
                                <input type="text" name="company_name" class="floating-input" placeholder=" ">
                                <label class="floating-label">COMPANY / BUSINESS NAME (OPTIONAL)</label>
                            </div>
                            <div class="floating-group">
                                <input type="text" name="gstin" class="floating-input" placeholder=" " style="text-transform: uppercase;">
                                <label class="floating-label">GSTIN NUMBER (OPTIONAL)</label>
                            </div>
                        </div>

                        <div class="floating-group" style="margin-bottom: 1.2rem;">
                            <input type="text" name="address" required class="floating-input" placeholder=" ">
                            <label class="floating-label">BILLING STREET ADDRESS *</label>
                        </div>

                        <div class="form-grid-three-col">
                            <div class="floating-group">
                                <input type="text" name="city" required class="floating-input" placeholder=" ">
                                <label class="floating-label">CITY *</label>
                            </div>
                            <div class="floating-group">
                                <input type="text" name="state" required class="floating-input" placeholder=" ">
                                <label class="floating-label">STATE *</label>
                            </div>
                            <div class="floating-group">
                                <input type="text" name="pincode" required pattern="[0-9]{6}" class="floating-input" placeholder=" ">
                                <label class="floating-label">PINCODE *</label>
                            </div>
                        </div>

                        <!-- Manual payment info notice -->
                        <div style="margin-bottom: 1.8rem; background: rgba(39,174,96,0.06); padding: 1rem 1.2rem; border-radius: 12px; border: 1px solid rgba(39,174,96,0.25); font-size: 0.88rem; color: var(--text-color);">
                            <strong>🔒 No online payment required now</strong><br>
                            <span style="color: var(--text-muted);">After submitting, our Digitaload team will call/WhatsApp you within 24 hours to confirm project scope and coordinate secure payment — fully transparent.</span>
                        </div>

                        <button type="submit" class="sleek-black-btn" style="width: 100%; padding: 1.1rem; font-size: 1.05rem; font-weight: 800;">
                            📤 Submit Order to Admin &nbsp;·&nbsp; Total: <?php echo formatINR($grandTotal); ?> ➔
                        </button>
                    </form>

                </div>

            </div>

        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
