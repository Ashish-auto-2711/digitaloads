<?php
define('PAGE_TITLE', 'Refund & Cancellation Policy');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="card" style="max-width: 900px; margin: 0 auto; padding: 3rem;">
        <h1 style="color: var(--primary-accent); margin-bottom: 0.5rem;">Refund & Cancellation Policy</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem; font-size: 0.95rem;">Last Updated: <?php echo date('F d, Y'); ?></p>

        <div class="policy-content">
            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">1. Digital Agency Service Orders</h3>
                <p>Digital Road provides customized software engineering, brand setup, and AI workflow services. Due to the bespoke nature of custom digital developments, payments for initiated or completed service orders are generally non-refundable once development milestone work has commenced.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">2. Cancellation Requests</h3>
                <p>Clients or partners may request order cancellation within 24 hours of initial lead registration provided technical work has not been assigned. Approved cancellations before project start will receive a 100% refund minus transaction processing fees.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">3. Partner Commission Clawbacks</h3>
                <p>If a client order is legally cancelled or refunded due to client breach, any unverified or claimed partner commission associated with that order will be adjusted accordingly in the Admin Panel.</p>
            </section>

            <section>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-color);">4. Submitting a Refund Claim</h3>
                <p>For billing or refund inquiries, please email <strong>billing@digitalroad.in</strong> or chat directly with our technical team via the Client/Partner Dashboard.</p>
            </section>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
