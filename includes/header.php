<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth_middleware.php';

$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('PAGE_TITLE') ? PAGE_TITLE : 'Digitaload - High-Speed Web Development & Partner Program | India'; ?></title>
    
    <!-- 🔍 SEO Meta Tags -->
    <meta name="description" content="Digitaload is India's leading zero-framework digital agency & partner network. High-speed websites built in 5 days with zero monthly retainers. Earn up to 35% commission as an approved agency partner.">
    <meta name="keywords" content="Digitaload, Digitaload India, web development agency India, partner program, agency commission, website design 5 days, Hostinger SSD website, high speed website, e-commerce development, Ashish Kumar CEO">
    <meta name="author" content="Digitaload (Ashish Kumar)">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    
    <!-- 🔗 Canonical URL -->
    <?php
    $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
    $canonicalUrl = 'https://digitaload.in' . strtok($currentUri, '?');
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">
    
    <!-- 🌐 OpenGraph / Social Media Cards -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Digitaload">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:title" content="<?php echo defined('PAGE_TITLE') ? PAGE_TITLE : 'Digitaload - High-Speed Web Development & Partner Program'; ?>">
    <meta property="og:description" content="Get high-converting 5-day custom websites & earn up to 35% commission per sale in India's top partner program.">
    <meta property="og:image" content="https://digitaload.in/assets/images/og-banner.jpg">

    <!-- 🐦 Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo defined('PAGE_TITLE') ? PAGE_TITLE : 'Digitaload - High-Speed Web Development'; ?>">
    <meta name="twitter:description" content="5-Day Delivery Websites & 20-35% Partner Commissions. Join Digitaload today.">
    <meta name="twitter:image" content="https://digitaload.in/assets/images/og-banner.jpg">

    <!-- 📊 JSON-LD Schema.org Structured Data for Google Rich Snippets -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "@id": "https://digitaload.in/#organization",
          "name": "Digitaload",
          "url": "https://digitaload.in/",
          "logo": "https://digitaload.in/assets/images/logo.png",
          "founder": {
            "@type": "Person",
            "name": "Ashish Kumar",
            "jobTitle": "Founder & CEO",
            "description": "B.Tech in Artificial Intelligence & Machine Learning"
          },
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+91-9695144087",
            "contactType": "customer service",
            "email": "info@digitaload.in",
            "areaServed": "IN",
            "availableLanguage": ["English", "Hindi"]
          }
        },
        {
          "@type": "WebSite",
          "@id": "https://digitaload.in/#website",
          "url": "https://digitaload.in/",
          "name": "Digitaload",
          "description": "High-Speed Web Development & Partner Platform",
          "publisher": {"@id": "https://digitaload.in/#organization"}
        },
        {
          "@type": "LocalBusiness",
          "@id": "https://digitaload.in/#localbusiness",
          "name": "Digitaload Headquarters",
          "url": "https://digitaload.in/",
          "telephone": "+91-9695144087",
          "email": "info@digitaload.in",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Hazratganj",
            "addressLocality": "Lucknow",
            "addressRegion": "Uttar Pradesh",
            "postalCode": "226001",
            "addressCountry": "IN"
          },
          "priceRange": "₹₹"
        }
      ]
    }
    </script>

    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css?v=<?php echo file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : '1.0.1'; ?>">
</head>
<body>
    <!-- 🎨 1. STICKY PARALLAX BACKGROUND EFFECT -->
    <div class="parallax-bg"></div>

    <!-- Top Announcement Utility Bar -->
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div class="top-bar-left">
                <span>🚀 Earn up to <strong>35% Commission</strong> per Sale</span>
                <span style="opacity: 0.4;">|</span>
                <span>🔒 High-Speed Cloud Infrastructure</span>
            </div>
            <div class="top-bar-right">
                <a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team" target="_blank">💬 WhatsApp: +91 9695144087</a>
                <span style="opacity: 0.4;">|</span>
                <a href="mailto:info@digitaload.in">✉️ info@digitaload.in</a>
                <span style="opacity: 0.4;">|</span>
                
                <!-- Desktop Switchers Container -->
                <div class="top-bar-switchers">
                    <!-- 🌐 CURRENCY SWITCHER UI -->
                    <div class="currency-switcher-pill">
                        <button type="button" class="curr-btn active" data-currency="INR">INR ₹</button>
                        <button type="button" class="curr-btn" data-currency="USD">USD $</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Navbar -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="<?php echo APP_URL; ?>/index.php" class="brand-logo">
                Digitaload <span class="logo-badge">Agency</span>
            </a>
            
            <!-- Desktop Navigation Links -->
            <ul class="nav-links">
                <li><a href="<?php echo APP_URL; ?>/">Home</a></li>
                <li><a href="<?php echo APP_URL; ?>/services">Services &amp; Plans</a></li>
                <li><a href="<?php echo APP_URL; ?>/partner-program">Partner Program</a></li>
                <li><a href="<?php echo APP_URL; ?>/about-us">About Us</a></li>
                <li><a href="<?php echo APP_URL; ?>/contact">Contact Us</a></li>
            </ul>

            <!-- Header Action Buttons -->
            <div class="nav-actions">
                <?php if ($currentUser): ?>
                    <?php 
                        $dashboardUrl = APP_URL . '/client/index.php';
                        if ($currentUser['role'] === 'admin') $dashboardUrl = APP_URL . '/admin/index.php';
                        if ($currentUser['role'] === 'partner') $dashboardUrl = APP_URL . '/partner/index.php';
                        $uAvatar = !empty($currentUser['avatar_url']) ? $currentUser['avatar_url'] : (!empty($currentUser['profile_image_url']) ? $currentUser['profile_image_url'] : 'https://ui-avatars.com/api/?name=' . urlencode($currentUser['name'] ?? 'User') . '&background=D97757&color=fff');
                    ?>
                    <a href="<?php echo $dashboardUrl; ?>" class="btn btn-primary btn-sm desktop-only-btn" style="display: inline-flex; align-items: center; gap: 0.45rem;">
                        <img src="<?php echo htmlspecialchars($uAvatar); ?>" alt="Avatar" style="width: 22px; height: 22px; border-radius: 50%; object-fit: cover;">
                        <?php echo htmlspecialchars($currentUser['name'] ?? ucfirst($currentUser['role'])); ?>
                    </a>
                    <a href="<?php echo APP_URL; ?>/logout.php" class="btn btn-outline btn-sm desktop-only-btn">Logout</a>
                <?php else: ?>
                    <a href="<?php echo APP_URL; ?>/login" class="btn btn-primary btn-sm desktop-only-btn">Login</a>
                <?php endif; ?>

                <!-- Mobile Hamburger Button -->
                <button class="hamburger-btn" onclick="toggleMobileMenu()" aria-label="Toggle Navigation Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Slide-In Navigation Drawer -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay" onclick="toggleMobileMenu()"></div>
    <div class="mobile-menu-drawer" id="mobileMenuDrawer">
        <div class="drawer-header">
            <a href="<?php echo APP_URL; ?>/" class="brand-logo" style="font-size: 1.1rem;">
                Digitaload <span class="logo-badge">Agency</span>
            </a>
            <button class="drawer-close-btn" onclick="toggleMobileMenu()">✕</button>
        </div>

        <!-- Mobile Currency Switcher Bar -->
        <div class="mobile-menu-switchers">
            <div class="currency-switcher-pill">
                <button type="button" class="curr-btn active" data-currency="INR">INR ₹</button>
                <button type="button" class="curr-btn" data-currency="USD">USD $</button>
            </div>
        </div>

        <ul class="drawer-links">
            <li><a href="<?php echo APP_URL; ?>/" onclick="toggleMobileMenu()">🏠 Home</a></li>
            <?php if ($currentUser): ?>
                <li><a href="<?php echo $dashboardUrl; ?>" onclick="toggleMobileMenu()">📊 Dashboard (<?php echo ucfirst($currentUser['role']); ?>)</a></li>
            <?php endif; ?>
            <li><a href="<?php echo APP_URL; ?>/services" onclick="toggleMobileMenu()">💻 Services &amp; Detailed Plans</a></li>
            <li><a href="<?php echo APP_URL; ?>/partner-program" onclick="toggleMobileMenu()">🤝 Partner Program &amp; Earnings</a></li>
            <li><a href="<?php echo APP_URL; ?>/about-us" onclick="toggleMobileMenu()">👥 About Us &amp; Founders</a></li>
            <li><a href="<?php echo APP_URL; ?>/contact" onclick="toggleMobileMenu()">📞 Contact Us</a></li>
        </ul>

        <div class="drawer-footer">
            <?php if ($currentUser): ?>
                <a href="<?php echo $dashboardUrl; ?>" class="btn btn-primary" style="width: 100%; margin-bottom: 0.6rem; text-align: center; justify-content: center;">Dashboard (<?php echo ucfirst($currentUser['role']); ?>)</a>
                <a href="<?php echo APP_URL; ?>/logout.php" class="btn btn-outline" style="width: 100%; text-align: center; justify-content: center;">Logout</a>
            <?php else: ?>
                <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-primary" style="width: 100%; text-align: center; justify-content: center;">Login to Account</a>
            <?php endif; ?>

            <div style="margin-top: 1.2rem; text-align: center; font-size: 0.85rem;">
                <a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team" target="_blank" style="color: #27ae60; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="16" height="16" fill="#27ae60"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3 18.6-68.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                    WhatsApp: +91 9695144087
                </a>
            </div>
        </div>
    </div>

    <!-- 💬 OFFICIAL WHATSAPP FLOATING WIDGET (ICON ONLY) -->
    <a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team" target="_blank" class="floating-whatsapp-btn" title="Chat with us on WhatsApp (+91 9695144087)" aria-label="Chat on WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="28" height="28" fill="#FFFFFF">
            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3 18.6-68.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
        </svg>
    </a>

    <!-- Fail-Safe Mobile Menu Toggle Script -->
    <script>
    function toggleMobileMenu() {
        var overlay = document.getElementById('mobileMenuOverlay');
        var drawer  = document.getElementById('mobileMenuDrawer');
        if (!overlay || !drawer) return;

        var isOpen = drawer.classList.contains('open');
        if (isOpen) {
            /* CLOSE */
            overlay.classList.remove('open');
            drawer.classList.remove('open');
            document.body.classList.remove('menu-open');
            document.documentElement.style.overflow = '';
        } else {
            /* OPEN */
            overlay.classList.add('open');
            drawer.classList.add('open');
            document.body.classList.add('menu-open');
            document.documentElement.style.overflow = 'hidden';
        }
    }
    window.toggleMobileMenu = toggleMobileMenu;

    /* Also close menu if user resizes to desktop */
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            var overlay = document.getElementById('mobileMenuOverlay');
            var drawer  = document.getElementById('mobileMenuDrawer');
            if (overlay) overlay.classList.remove('open');
            if (drawer)  drawer.classList.remove('open');
            document.body.classList.remove('menu-open');
            document.documentElement.style.overflow = '';
        }
    });
    </script>


