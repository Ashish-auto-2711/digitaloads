<?php
define('PAGE_TITLE', 'Privacy Policy');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="card" style="max-width: 900px; margin: 0 auto; padding: 3rem;">
        <h1 style="color: var(--primary-accent); margin-bottom: 0.5rem;">Privacy Policy</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.95rem;">Last Updated: <?php echo date('F d, Y'); ?></p>

        <div class="policy-content">
            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">1. Information We Collect</h3>
                <p>Digital Road ("we", "our", or "us") respects your privacy. When you register as a Partner or Client on our platform, we collect personal and business information including name, email address, phone number, city, state, company details, and banking information necessary for payout processing.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">2. Encryption & Data Security</h3>
                <p>Sensitive financial and identity verification details—including PAN Card numbers, Aadhaar numbers, and Bank Account numbers—are stored using industry-standard AES-256-CBC encryption via InsForge BaaS infrastructure. Physical media uploads are stored securely on Hostinger servers.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">3. How We Use Your Data</h3>
                <p>Your data is strictly used for:</p>
                <ul style="margin-left: 1.5rem; display: flex; flex-direction: column; gap: 0.3rem;">
                    <li>Processing partner applications and verifying business credentials.</li>
                    <li>Tracking offline payment claims and calculating dynamic commission percentages.</li>
                    <li>Sending critical account, order status, and badge upgrade alerts via Email and WhatsApp.</li>
                    <li>Generating GST-compliant invoices and legal documentation.</li>
                </ul>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">4. Third-Party Sharing</h3>
                <p>We do not sell, rent, or trade your personal or financial data to third parties. Data is shared only with trusted infrastructure providers (InsForge, Hostinger) for authentication, storage, and database execution.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">5. Cookies & Session Storage</h3>
                <p>We use secure, HttpOnly session cookies to manage user authentication without exposing tokens to client-side scripts.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">6. Contacting Us</h3>
                <p>If you have any questions regarding this Privacy Policy, contact us at <strong>info@digitaload.in</strong> or WhatsApp <strong>+91 9695144087</strong>.</p>
            </section>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
