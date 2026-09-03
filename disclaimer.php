<?php
define('PAGE_TITLE', 'Earnings & Service Disclaimer');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="card" style="max-width: 900px; margin: 0 auto; padding: 3rem;">
        <h1 style="color: var(--primary-accent); margin-bottom: 0.5rem;">Earnings & Service Disclaimer</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.95rem;">Last Revised: <?php echo date('F d, Y'); ?></p>

        <div class="policy-content">
            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">1. Partner Earnings Disclaimer</h3>
                <p>Any earnings, commission representations, or income figures displayed on Digital Road (including badge tier examples: 20%, 25%, 30%, 35%) are estimates of what certified partners can earn. Individual results depend entirely on personal sales effort, market conditions, and client engagement. We make no guaranteed income promises.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">2. Pricing & Placeholder Rates</h3>
                <p>Service prices displayed (e.g. Custom Website ₹15,000 | E-commerce ₹25,000) are standard base rates. Custom agency requirements, enterprise integrations, or additional scope add-ons will be quoted separately in the Admin Panel.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">3. Technical & Hosting Availability</h3>
                <p>While Digital Road utilizes high-availability InsForge BaaS and Hostinger storage, we are not liable for temporary service interruptions caused by third-party network providers, server maintenance, or force majeure events.</p>
            </section>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
