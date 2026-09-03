<?php
define('PAGE_TITLE', 'AI Automation & Custom Apps');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="section-title fade-in-element">
        <h2>AI Automation & Custom Software</h2>
        <p>Empower agencies and clients with autonomous AI workflows and smart web applications</p>
    </div>

    <div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); margin-bottom: 4rem;">
        <!-- AI Lead Capture Chatbots -->
        <div class="card card-hover fade-in-element">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">🤖</div>
            <h3 style="margin-bottom: 0.5rem;">AI Customer & Sales Chatbots</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                Custom trained chatbots for 24/7 client support, lead qualification, and appointment booking directly into WhatsApp or Web.
            </p>
            <div style="font-weight: bold; color: var(--primary-accent); margin-bottom: 1.5rem;">Custom Quote (Partner Comm: 20%-35%)</div>
            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-outline" style="width: 100%;">Enquire Now</a>
        </div>

        <!-- Workflow & Webhook Automation -->
        <div class="card card-hover fade-in-element">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">⚡</div>
            <h3 style="margin-bottom: 0.5rem;">Workflow & Webhook Automation</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                Automate repetitive backend tasks, CRM lead sync, invoice dispatches, and WhatsApp messaging triggers without manual effort.
            </p>
            <div style="font-weight: bold; color: var(--primary-accent); margin-bottom: 1.5rem;">Custom Quote (Partner Comm: 20%-35%)</div>
            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-outline" style="width: 100%;">Enquire Now</a>
        </div>

        <!-- Custom SaaS & Web Portals -->
        <div class="card card-hover fade-in-element">
            <div style="font-size: 2.2rem; margin-bottom: 0.8rem;">💻</div>
            <h3 style="margin-bottom: 0.5rem;">Custom Web Portals & SaaS MVPs</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                Build custom multi-tenant portals, agency dashboards, and SaaS applications powered by InsForge PostgreSQL BaaS.
            </p>
            <div style="font-weight: bold; color: var(--primary-accent); margin-bottom: 1.5rem;">Custom Quote (Partner Comm: 20%-35%)</div>
            <a href="<?php echo APP_URL; ?>/partner-program.php" class="btn btn-primary" style="width: 100%;">Get Custom Quote</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
