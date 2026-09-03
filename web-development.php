<?php
define('PAGE_TITLE', 'Web Development Services');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="section-title fade-in-element">
        <h2>Web Development Services</h2>
        <p>High-performance, mobile-optimized websites built for high conversion speed</p>
    </div>

    <!-- Sub-services Grid -->
    <div class="grid-container" style="margin-bottom: 4rem;">
        <!-- Portfolio Web -->
        <div class="card card-hover fade-in-element">
            <h3 style="margin-bottom: 0.5rem;">Portfolio Website</h3>
            <p style="color: var(--text-muted); margin-bottom: 1rem;">Showcase your personal brand, agency, or professional work with elegant visuals.</p>
            <div style="font-size: 1.3rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.5rem;">Client: ₹15,000</div>
            <div style="font-size: 0.95rem; color: var(--secondary-accent); font-weight: bold; margin-bottom: 1.5rem;">Partner Price: ₹12,000 (Earn ₹3,000)</div>
            <ul style="list-style: none; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.9rem;">
                <li>✔️ Up to 5 Custom Pages</li>
                <li>✔️ 100% Mobile Responsive</li>
                <li>✔️ Contact Form & WhatsApp CTA</li>
                <li>✔️ Free Hostinger Setup Support</li>
            </ul>
            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-primary" style="width: 100%;">Enquire / Register Lead</a>
        </div>

        <!-- E-Commerce Web -->
        <div class="card card-hover fade-in-element" style="border: 2px solid var(--primary-accent);">
            <div style="position: absolute; top: 15px; right: 15px; background: var(--primary-accent); color: #fff; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: bold;">HIGH COMMISSION</div>
            <h3 style="margin-bottom: 0.5rem;">E-Commerce Web Store</h3>
            <p style="color: var(--text-muted); margin-bottom: 1rem;">Full online store with payment gateway integration, order tracking, and admin catalog.</p>
            <div style="font-size: 1.3rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.5rem;">Client: ₹25,000</div>
            <div style="font-size: 0.95rem; color: var(--secondary-accent); font-weight: bold; margin-bottom: 1.5rem;">Partner Price: ₹20,000 (Earn ₹5,000)</div>
            <ul style="list-style: none; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.9rem;">
                <li>✔️ Unlimited Product Catalog</li>
                <li>✔️ Razorpay / PhonePe Integration</li>
                <li>✔️ Automated Invoice Generation</li>
                <li>✔️ Order Management Dashboard</li>
            </ul>
            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-primary" style="width: 100%;">Enquire / Register Lead</a>
        </div>

        <!-- Custom Web Application -->
        <div class="card card-hover fade-in-element">
            <h3 style="margin-bottom: 0.5rem;">Custom Web Application</h3>
            <p style="color: var(--text-muted); margin-bottom: 1rem;">Bespoke web applications, portal platforms, and SaaS MVPs built with PHP + InsForge BaaS.</p>
            <div style="font-size: 1.3rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.5rem;">Custom Quote</div>
            <div style="font-size: 0.95rem; color: var(--secondary-accent); font-weight: bold; margin-bottom: 1.5rem;">Partner Rate: Up to 35% Commission</div>
            <ul style="list-style: none; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.9rem;">
                <li>✔️ Role-Based User Access</li>
                <li>✔️ Database Architecture & Auth</li>
                <li>✔️ REST API & Webhook Integrations</li>
                <li>✔️ Scalable Architecture</li>
            </ul>
            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-outline" style="width: 100%;">Get Custom Quote</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
