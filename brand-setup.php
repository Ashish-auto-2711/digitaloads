<?php
define('PAGE_TITLE', 'Brand Setup Packages');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="section-title fade-in-element">
        <h2>Brand Setup Packages</h2>
        <p>Complete legal registration, marketplace onboarding, and online branding</p>
    </div>

    <div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); margin-bottom: 4rem;">
        <!-- Basic Plan -->
        <div class="card fade-in-element">
            <h3 style="font-size: 1.6rem; margin-bottom: 0.5rem;">Basic Brand Setup</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Ideal for new business startups establishing online credentials</p>
            <div style="font-size: 2rem; font-weight: 800; color: var(--primary-accent); margin: 1rem 0 0.5rem 0;">₹10,000</div>
            <div style="color: var(--secondary-accent); font-weight: bold; margin-bottom: 1.5rem;">Partner Price: ₹8,000 (Earn ₹2,000)</div>

            <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.8rem; margin-bottom: 2rem;">
                <li>✔️ Social Media Registration (Instagram, FB, Twitter)</li>
                <li>✔️ Google My Business (GMB) Setup & Verification</li>
                <li>✔️ LinkedIn Company Page Configuration</li>
                <li>✔️ Logo & HD Banner Design</li>
                <li>✔️ Link-in-Bio Micro Website</li>
            </ul>

            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-outline" style="width: 100%;">Select Basic Package</a>
        </div>

        <!-- Pro Plan -->
        <div class="card fade-in-element" style="border: 2px solid var(--primary-accent);">
            <div style="position: absolute; top: 15px; right: 15px; background: var(--primary-accent); color: #fff; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: bold;">BEST VALUE</div>
            <h3 style="font-size: 1.6rem; margin-bottom: 0.5rem;">Pro Brand Setup</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Complete business legal documents & multi-channel marketplace launch</p>
            <div style="font-size: 2rem; font-weight: 800; color: var(--primary-accent); margin: 1rem 0 0.5rem 0;">₹30,000</div>
            <div style="color: var(--secondary-accent); font-weight: bold; margin-bottom: 1.5rem;">Partner Price: ₹24,000 (Earn ₹6,000)</div>

            <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.8rem; margin-bottom: 2rem;">
                <li>✔️ Everything included in Basic Plan</li>
                <li>✔️ Amazon Seller Account Onboarding</li>
                <li>✔️ Flipkart Seller Account Setup</li>
                <li>✔️ Udemy Instructor Account Configuration</li>
                <li>✔️ Legal Documents (MSME & Shop Establishment Reg)</li>
                <li>✔️ Payment Gateway Approval & Integration</li>
                <li>✔️ 1-Page Custom Brand Website</li>
            </ul>

            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-primary" style="width: 100%;">Select Pro Package</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
