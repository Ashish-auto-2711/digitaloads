    <!-- 🤝 7. PRE-FOOTER PARTNER BANNER (High Conversion) -->
    <section class="pre-footer-partner-banner">
        <div class="container" style="text-align: center;">
            <span class="partner-banner-tag">DIGITALOAD PARTNER PROGRAM</span>
            <h2 style="font-size: 2.3rem; font-weight: 800; color: #FFFFFF; margin-bottom: 0.8rem;">
                Earn Up to 35% Commission Per Sale.
            </h2>
            <p style="color: #E0E0E0; max-width: 650px; margin: 0 auto 2rem auto; font-size: 1.05rem; line-height: 1.6;">
                No coding needed. Bring clients, we deliver the services, you take the profit.
            </p>
            <a href="<?php echo APP_URL; ?>/partner-program" class="btn-glowing-partner">
                Become a Partner Today 🚀
            </a>
        </div>
    </section>

    <!-- 🦶 8. FOOTER STRICT RULES (All text strictly #000000) -->
    <footer class="strict-black-footer">
        <div class="container">
            <div class="footer-grid">
                
                <!-- Column 1: Services -->
                <div class="footer-column">
                    <h4 onclick="toggleFooterAccordion(this)">
                        Services <span class="mobile-acc-icon">▼</span>
                    </h4>
                    <ul class="footer-links-list">
                        <li><a href="<?php echo APP_URL; ?>/services">Custom Website Package</a></li>
                        <li><a href="<?php echo APP_URL; ?>/services">E-Commerce Store Build</a></li>
                        <li><a href="<?php echo APP_URL; ?>/services">Brand Setup Basic</a></li>
                        <li><a href="<?php echo APP_URL; ?>/services">Brand Setup Pro</a></li>
                        <li><a href="<?php echo APP_URL; ?>/services">AI Automation &amp; SaaS</a></li>
                    </ul>
                </div>

                <!-- Column 2: Company -->
                <div class="footer-column">
                    <h4 onclick="toggleFooterAccordion(this)">
                        Company <span class="mobile-acc-icon">▼</span>
                    </h4>
                    <ul class="footer-links-list">
                        <li><a href="<?php echo APP_URL; ?>/about-us">About Us &amp; Founder</a></li>
                        <li><a href="<?php echo APP_URL; ?>/partner-program">Partner Program</a></li>
                        <li><a href="<?php echo APP_URL; ?>/contact">Contact Support</a></li>
                    </ul>
                </div>

                <!-- Column 3: Legal -->
                <div class="footer-column">
                    <h4 onclick="toggleFooterAccordion(this)">
                        Legal <span class="mobile-acc-icon">▼</span>
                    </h4>
                    <ul class="footer-links-list">
                        <li><a href="<?php echo APP_URL; ?>/privacy-policy">Privacy Policy</a></li>
                        <li><a href="<?php echo APP_URL; ?>/terms-conditions">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Info -->
                <div class="footer-column">
                    <h4 onclick="toggleFooterAccordion(this)">
                        Contact Info <span class="mobile-acc-icon">▼</span>
                    </h4>
                    <ul class="footer-links-list" style="color: #000000;">
                        <li style="color: #000000; font-weight: 600;">Digitaload Products and Services</li>
                        <li><a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team" target="_blank">💬 WhatsApp: +91 9695144087</a></li>
                        <li><a href="mailto:info@digitaload.in">✉️ Email: info@digitaload.in</a></li>
                        <li style="color: #000000;">📍 Address: Anand Nagar, Maharajganj, Uttar Pradesh 273155, India</li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Bar Copyright (Strictly #000000) -->
            <div class="footer-copyright-bar">
                © 2026 Digitaload Products and Services. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- 🍪 BOTTOM FLOATING GDPR COOKIE CONSENT BANNER -->
    <div id="digitaload-cookie-banner" style="position: fixed; bottom: 20px; right: 20px; max-width: 400px; width: calc(100% - 40px); background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 20px; padding: 1.2rem 1.4rem; box-shadow: 0 16px 48px rgba(0,0,0,0.16); z-index: 999999; display: none; box-sizing: border-box; font-family: inherit;">
        <div style="display: flex; align-items: flex-start; gap: 0.8rem; margin-bottom: 0.8rem;">
            <span style="font-size: 1.6rem; line-height: 1;">🍪</span>
            <div>
                <h4 style="font-size: 0.95rem; font-weight: 800; color: var(--text-color); margin: 0 0 0.3rem 0;">We Value Your Privacy</h4>
                <p style="font-size: 0.78rem; color: var(--text-muted); margin: 0; line-height: 1.45;">
                    Digitaload uses cookies to enhance your browsing experience, remember 30-day login sessions, and analyze site traffic.
                </p>
            </div>
        </div>
        <div style="display: flex; gap: 0.6rem; align-items: center; justify-content: flex-end;">
            <a href="<?php echo APP_URL; ?>/privacy-policy.php" style="font-size: 0.78rem; color: var(--text-muted); text-decoration: underline; margin-right: auto;">Privacy Policy</a>
            <button type="button" onclick="acceptDigitaloadCookies()" class="btn btn-primary" style="padding: 0.45rem 1rem; font-size: 0.8rem; font-weight: 800; border-radius: 10px;">
                Accept All Cookies ➔
            </button>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!localStorage.getItem('digitaload_cookie_consent')) {
            const banner = document.getElementById('digitaload-cookie-banner');
            if (banner) banner.style.display = 'block';
        }
    });

    function acceptDigitaloadCookies() {
        localStorage.setItem('digitaload_cookie_consent', 'true');
        const banner = document.getElementById('digitaload-cookie-banner');
        if (banner) {
            banner.style.opacity = '0';
            banner.style.transition = 'opacity 0.3s ease';
            setTimeout(() => { banner.style.display = 'none'; }, 300);
        }
    }
    </script>

    <!-- Main Vanilla JavaScript -->
    <script src="<?php echo APP_URL; ?>/assets/js/main.js"></script>
</body>
</html>

