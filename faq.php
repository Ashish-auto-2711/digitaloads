<?php
define('PAGE_TITLE', 'Frequently Asked Questions');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="section-title fade-in-element">
        <h2>Frequently Asked Questions</h2>
        <p>Comprehensive answers regarding our Partner Network, Payment Verification, Security & Tech Stack</p>
    </div>

    <!-- Interactive Search / Filter Bar placeholder -->
    <div style="max-width: 850px; margin: 0 auto 2.5rem auto;">
        <div class="accordion">
            <!-- Category 1: Partner Program & Earnings -->
            <div style="font-weight: 800; font-size: 1.2rem; color: var(--primary-accent); margin: 1rem 0 0.5rem 0;">🤝 Partner Program & Earnings</div>
            
            <div class="accordion-item open">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    1. How does the Digital Road Partner Program work?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    When you register as a certified Partner, you gain immediate access to discounted partner pricing (20% base discount). You register client leads in your dashboard, collect payment directly from the client offline, and check the "Offline Payment Claimed" box. Once Admin verifies the claim, your verified sales count increases and your commission tier levels up automatically!
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    2. What are the 4 Partner Badge & Commission Tiers?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    Commission rates increase automatically with verified closed sales:
                    <br>🥉 <strong>Bronze Partner (0-9 Sales):</strong> 20% Base Commission (e.g. Earn ₹3,000 on ₹15,000 Custom Website).
                    <br>🥈 <strong>Premium Partner (10-49 Sales):</strong> 25% Commission (e.g. Earn ₹3,750 on ₹15,000 Custom Website).
                    <br>💎 <strong>Diamond Partner (50-99 Sales):</strong> 30% Commission (e.g. Earn ₹4,500 on ₹15,000 Custom Website).
                    <br>👑 <strong>Sales God (100+ Sales):</strong> 35% Top Commission Rate (e.g. Earn ₹5,250 on ₹15,000 Custom Website).
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    3. Are there any upfront joining or hidden maintenance fees?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    No! Joining the Digital Road Partner Network is 100% free with zero registration or maintenance charges.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    4. How are custom high-ticket AI & SaaS project commissions calculated?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    For enterprise web applications, custom chatbots, or SaaS developments quoted outside standard packages, the custom price is entered by Admin in your order record, and your active tier commission percentage (20%-35%) is applied automatically.
                </div>
            </div>

            <!-- Category 2: Offline Payment Claims -->
            <div style="font-weight: 800; font-size: 1.2rem; color: var(--primary-accent); margin: 2rem 0 0.5rem 0;">💳 Offline Payments & Claim Verification</div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    5. How do I claim offline payments from my clients?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    Navigate to <strong>My Clients</strong> in your Partner Dashboard. Each registered client order has a "Offline Payment Claim" column. Simply click the <strong>☑️ Tick Payment Claimed</strong> button. Admin receives an instant notification to verify the offline payment.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    6. How long does Admin verification take?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    Admin offline payment verifications are processed within 1 to 4 business hours. Once verified, your status updates to "Approved & Paid" and your partner badge tier progress updates in real time.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    7. What happens if a client requests an edit or custom quote?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    You can message Admin directly using the built-in <strong>Admin Messages</strong> chat in your Partner Dashboard. Admin will update the client order scope and actual price accordingly.
                </div>
            </div>

            <!-- Category 3: Base64 Learning Hub -->
            <div style="font-weight: 800; font-size: 1.2rem; color: var(--primary-accent); margin: 2rem 0 0.5rem 0;">📖 In-Browser Learning Hub</div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    8. How does the in-browser Learning Hub protect sales materials?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    The Learning Hub converts training PDFs, pitch playbooks, and contract templates into Base64 binary streams on the server. They are rendered inside a secure in-browser modal (`<iframe>`) so partners can study materials directly without downloading raw local files.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    9. Can I request custom marketing collateral or pitch decks?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    Yes! Admin regularly publishes updated sales playbooks in the Learning Hub. You can also request specific co-branded proposals via Admin Messages.
                </div>
            </div>

            <!-- Category 4: Security & Tech Stack -->
            <div style="font-weight: 800; font-size: 1.2rem; color: var(--primary-accent); margin: 2rem 0 0.5rem 0;">🔒 Security & InsForge BaaS Architecture</div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    10. How is sensitive financial and identity data encrypted?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    Sensitive partner verification data—including PAN card numbers, Aadhaar details, and Bank Account numbers—is encrypted using AES-256-CBC encryption via InsForge BaaS before storing.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    11. Why do profile updates require Admin approval?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    To prevent unauthorized account hijacking or fraudulent payout bank changes, updating critical profile details creates an official JSON edit request. Admin reviews changes via a visual JSON diff panel before approving mutations.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    12. Where are physical images and PDFs stored?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    Physical asset uploads (GST certificates, logos, invoices) are stored securely on Hostinger public storage, while InsForge BaaS manages relational database records and authentication schemas.
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
