<?php
define('PAGE_TITLE', 'Terms & Conditions');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="card" style="max-width: 900px; margin: 0 auto; padding: 3rem;">
        <h1 style="color: var(--primary-accent); margin-bottom: 0.5rem;">Terms & Conditions</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.95rem;">Effective Date: <?php echo date('F d, Y'); ?></p>

        <div class="policy-content">
            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">1. Agreement to Terms</h3>
                <p>By accessing or using Digital Road (Agency & Partner Management System), you agree to be bound by these Terms & Conditions. If you do not agree, you must discontinue use immediately.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">2. Partner Program Rules & Commission Tiers</h3>
                <p>Registered partners earn commissions on verified sales. Commission structures are based on total approved closed sales:</p>
                <ul style="margin-left: 1.5rem; display: flex; flex-direction: column; gap: 0.3rem;">
                    <li><strong>Bronze Partner (0-9 Sales):</strong> 20% Base Commission.</li>
                    <li><strong>Premium Partner (10-49 Sales):</strong> 25% Commission rate.</li>
                    <li><strong>Diamond Partner (50-99 Sales):</strong> 30% Commission rate.</li>
                    <li><strong>Sales God (100+ Sales):</strong> 35% Top Commission rate.</li>
                </ul>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">3. Offline Payment Claim Process</h3>
                <p>Partners are responsible for ticking the "Offline Payment Claim" checkbox in their dashboard upon receiving offline client payments. Commissions are officially credited to the partner's account only after Admin offline verification and approval.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">4. Profile Updates & Edit Requests</h3>
                <p>To ensure account security, partner profile updates (city, company, bank details) do not mutate active records immediately. Submitting an edit form creates an official JSON change request subject to Admin approval.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">5. Intellectual Property</h3>
                <p>All materials, software, source code, Learning Hub playbooks, and brand assets provided on Digital Road are protected by intellectual property laws. Unauthorized reproduction or external distribution of Learning Hub materials is strictly prohibited.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">6. Account Termination</h3>
                <p>We reserve the right to suspend or terminate any partner or client account found engaging in fraudulent claims, unauthorized brand representation, or breach of these terms.</p>
            </section>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
