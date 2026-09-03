<?php
define('PAGE_TITLE', 'Partner Testimonials');
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 4rem 1.5rem;">
    <div class="section-title fade-in-element">
        <h2>Partner Success Stories</h2>
        <p>Discover how certified partners nationwide are scaling their revenue with Digital Road</p>
    </div>

    <div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); margin-bottom: 3rem;">
        <div class="card card-hover fade-in-element">
            <div style="margin-bottom: 1rem;">
                <span class="badge-sticker badge-sales-god">👑 Sales God (100+ Sales)</span>
            </div>
            <p style="font-style: italic; color: var(--text-muted); margin-bottom: 1.5rem;">
                "Joining Digital Road's partner network was the single best decision for my digital agency. The instant offline payment claim verification and 35% top commission tier allowed me to hire 3 full-time sales reps."
            </p>
            <strong>- Amit Singhania</strong>
            <div style="font-size: 0.85rem; color: var(--text-light);">Certified Sales God Partner | New Delhi</div>
        </div>

        <div class="card card-hover fade-in-element">
            <div style="margin-bottom: 1rem;">
                <span class="badge-sticker badge-diamond">💎 Diamond Partner (50 Sales)</span>
            </div>
            <p style="font-style: italic; color: var(--text-muted); margin-bottom: 1.5rem;">
                "The Learning Hub with in-browser Base64 PDF guides gave me the exact scripts I needed to pitch local retail clients. I reached Diamond Partner status within 60 days!"
            </p>
            <strong>- Rohit Verma</strong>
            <div style="font-size: 0.85rem; color: var(--text-light);">Diamond Partner | Mumbai</div>
        </div>

        <div class="card card-hover fade-in-element">
            <div style="margin-bottom: 1rem;">
                <span class="badge-sticker badge-premium">🥈 Premium Partner (15 Sales)</span>
            </div>
            <p style="font-style: italic; color: var(--text-muted); margin-bottom: 1.5rem;">
                "Transparent partner pricing, 20% to 25% discount margins, and automated WhatsApp payment notifications make managing client leads completely stress-free."
            </p>
            <strong>- Priya Sharma</strong>
            <div style="font-size: 0.85rem; color: var(--text-light);">Premium Partner | Bengaluru</div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
