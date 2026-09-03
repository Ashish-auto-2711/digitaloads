<?php
http_response_code(404);
define('PAGE_TITLE', '404 - Page Not Found | Digitaload');
require_once __DIR__ . '/includes/header.php';
?>

<section style="padding: 6rem 1rem; text-align: center; background: linear-gradient(180deg, #FFFFFF 0%, #F4F3EF 100%); min-height: 70vh; display: flex; align-items: center; justify-content: center;">
    <div class="container" style="max-width: 680px;">
        <div style="background: rgba(255, 255, 255, 0.9); border: 1px solid var(--border-color, #eee); border-radius: 24px; padding: 3rem 2rem; box-shadow: 0 10px 40px rgba(0,0,0,0.06); backdrop-filter: blur(10px);">
            
            <div style="font-size: 5rem; line-height: 1; margin-bottom: 1rem;">🔍</div>
            
            <span style="background: #fee2e2; color: #991b1b; font-size: 0.75rem; font-weight: 800; padding: 4px 12px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 1rem;">
                ERROR 404 • PAGE NOT FOUND
            </span>

            <h1 style="font-size: 2.2rem; font-weight: 900; color: #1a1a1a; margin: 0 0 0.8rem 0;">
                Oops! The road ends here.
            </h1>

            <p style="color: var(--text-muted, #666); font-size: 1.05rem; line-height: 1.6; margin: 0 0 2rem 0;">
                The page you are looking for might have been moved, renamed, or is temporarily unavailable. Don't worry, let's get you back on track!
            </p>

            <!-- Quick Action Links -->
            <div style="display: flex; gap: 0.8rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2.5rem;">
                <a href="<?php echo APP_URL; ?>/index.php" class="btn btn-primary" style="font-weight: 800; padding: 0.8rem 1.6rem; border-radius: 12px;">
                    🏠 Return to Homepage
                </a>
                <a href="<?php echo APP_URL; ?>/services.php" class="btn btn-outline" style="font-weight: 800; padding: 0.8rem 1.6rem; border-radius: 12px;">
                    ⚡ Explore Services
                </a>
                <a href="<?php echo APP_URL; ?>/partner-application.php" class="btn btn-outline" style="font-weight: 800; padding: 0.8rem 1.6rem; border-radius: 12px; color: var(--primary-accent); border-color: var(--primary-accent);">
                    🤝 Partner Portal
                </a>
            </div>

            <!-- Direct Assistance Box -->
            <div style="background: #FAF9F6; border: 1px solid #eee; border-radius: 14px; padding: 1.2rem; font-size: 0.9rem; color: #555;">
                Need urgent help or looking for a custom solution? <br>
                💬 <strong>Direct WhatsApp:</strong> 
                <a href="https://wa.me/919695144087?text=Hi%20Digitaload%20Team%2C%20I%20came%20across%20a%20missing%20page" target="_blank" style="color: var(--primary-accent); font-weight: 800; text-decoration: underline;">
                    +91 9695144087
                </a>
            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
