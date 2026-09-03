<?php
define('PAGE_TITLE', 'Services & Transparent Pricing');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';

$isInter = isInternationalUser();
?>

<style>
/* ===== PRICING PAGE TAB SWITCHER ===== */
.tab-switcher-pill-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 2.5rem;
}
.tab-switcher-pill {
    display: inline-flex;
    background: #EDEDE8;
    border-radius: 50px;
    padding: 5px;
    gap: 4px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
}
.tab-switcher-btn {
    background: transparent;
    border: none;
    padding: 0.65rem 1.4rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--text-muted, #666);
    cursor: pointer;
    transition: all 0.25s ease;
    white-space: nowrap;
    font-family: inherit;
}
.tab-switcher-btn:hover {
    color: var(--text-color, #1a1a1a);
    background: rgba(255,255,255,0.6);
}
.tab-switcher-btn.active {
    background: #fff;
    color: var(--text-color, #1a1a1a);
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    font-weight: 800;
}

/* ===== PRICING CARDS GRID ===== */
.tab-content-panel {
    display: none;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    max-width: 1200px;
    margin: 0 auto;
}
.tab-content-panel.active-tab-panel {
    display: grid;
}

/* ===== INDIVIDUAL PRICING CARD ===== */
.pricing-card {
    border-radius: 20px;
    padding: 1.8rem;
    background: #fff;
    border: 1px solid #E8E6DF;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.pricing-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.09);
}
.pricing-card-top-orange { border-top: 4px solid var(--primary-accent, #E07D3C); }
.pricing-card-top-gold   { border-top: 4px solid var(--secondary-accent, #D4AF37); }
.pricing-card-top-blue   { border-top: 4px solid #034694; }
.pricing-card-top-purple { border-top: 4px solid #A855F7; }

/* ===== ADMIN PANEL TOGGLE SWITCH ===== */
.switch { position: relative; display: inline-block; width: 42px; height: 24px; flex-shrink: 0; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
    position: absolute; cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background: #ccc; transition: 0.3s; border-radius: 24px;
}
.slider:before {
    position: absolute; content: "";
    height: 18px; width: 18px; left: 3px; bottom: 3px;
    background: white; transition: 0.3s; border-radius: 50%;
}
input:checked + .slider { background: var(--primary-accent, #E07D3C); }
input:checked + .slider:before { transform: translateX(18px); }

/* ===== MOBILE OPTIMIZED ===== */
@media(max-width: 768px) {

    /* 🏷️ TABS: FORCE 3-COLUMN SINGLE ROW ON MOBILE */
    .tab-switcher-pill-wrapper {
        padding: 0 8px;
    }
    .tab-switcher-pill {
        display: flex !important;
        flex-direction: row !important;
        border-radius: 50px !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 4px !important;
        gap: 3px !important;
        box-sizing: border-box !important;
    }
    .tab-switcher-btn {
        flex: 1 !important;
        min-width: 0 !important;
        border-radius: 50px !important;
        text-align: center !important;
        padding: 0.6rem 0.3rem !important;
        font-size: 0.72rem !important;
        font-weight: 700 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        line-height: 1.3 !important;
    }

    /* 💰 PRICING CARD TEXT: +2px INCREASE */
    .pricing-card h3 { font-size: 1.5rem !important; }
    .pricing-card > p,
    .pricing-card p:not(.toggle-label) { font-size: 0.92rem !important; }
    .dynamic-price { font-size: 2.5rem !important; }
    .original-price { font-size: 0.9rem !important; }
    .pricing-card .badge-sticker { font-size: 0.78rem !important; }
    .toggle-label-text { font-size: 0.88rem !important; }

    /* 📦 SINGLE COLUMN CARD GRID */
    .tab-content-panel { grid-template-columns: 1fr !important; }
}
</style>

<!-- 🚀 HERO SECTION -->
<section style="padding: 4.5rem 0 2.5rem 0; text-align: center;">
    <div class="container">
        <span class="badge-sticker badge-premium" style="margin-bottom: 1.2rem;">NO HIDDEN RETAINERS</span>
        <h1 style="font-size: 2.8rem; font-weight: 800; color: var(--text-color); margin-bottom: 1rem; line-height: 1.25;">
            Transparent Digital Services &amp; Packages
        </h1>
        <p style="color: var(--text-muted); max-width: 720px; margin: 0 auto; font-size: 1.1rem; line-height: 1.6;">
            Sub-second engineered websites, e-commerce engines, and AI chatbots with complete Hostinger SSD optimization.
        </p>
    </div>
</section>

<!-- 💰 1. PRICING PAGE: PREMIUM TABBED ARCHITECTURE -->
<section style="padding: 1rem 0 5rem 0;">
    <div class="container">


        <!-- Tab Switcher UI -->
        <div class="tab-switcher-pill-wrapper">
            <div class="tab-switcher-pill">
                <button type="button" class="tab-switcher-btn active" onclick="switchPricingTab('tab-web-apps', this)">💻 Websites &amp; Apps</button>
                <button type="button" class="tab-switcher-btn" onclick="switchPricingTab('tab-ai-automation', this)">🤖 AI &amp; Automation</button>
                <button type="button" class="tab-switcher-btn" onclick="switchPricingTab('tab-brand-social', this)">🚀 Brand &amp; Social</button>
            </div>
        </div>

        <!-- TAB 1: WEBSITES & APPS -->
        <div id="tab-web-apps" class="tab-content-panel active-tab-panel">
            
            <?php $p1 = getCalculatedPrice(9999, false); ?>
            <!-- Card 1: Starter Website -->
            <div class="glass-card pricing-card pricing-card-top-orange text-center">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-bronze">STARTER</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">⚡ 5 Days Delivery</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">Starter Website</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">Single page high-speed portfolio or landing page.</p>
                
                <div class="dynamic-price" data-base-inr="9999" data-is-automation="0" style="font-size: 2.3rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.2rem;">
                    <?php echo $p1['combined_display']; ?>
                </div>
                <div class="original-price" data-base-inr="12499" style="font-size: 0.85rem; color: var(--text-light); text-decoration: line-through; margin-bottom: 0.8rem;">
                    <?php echo $p1['mrp_display']; ?>
                </div>
                
                <!-- Admin Toggle Switch -->
                <label class="admin-toggle-wrapper" style="margin: 0.4rem 0 1.2rem 0; padding: 0.6rem 0.8rem; background: rgba(244,243,239,0.7); border-radius: 12px; border: 1px dashed var(--border-color); cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                    <span class="toggle-label toggle-label-text">Add Custom Admin Panel</span>
                    <span class="switch">
                        <input type="checkbox" class="admin-panel-toggle" data-base-price="<?php echo $p1['inr']; ?>" onchange="recalculateCardPrice(this.closest('.glass-card') || this.closest('.pricing-card'))">
                        <span class="slider round"></span>
                    </span>
                </label>

                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ 1 Year Free Premium Hosting on Hostinger SSD</li>
                    <li>✔️ 100% Mobile Optimized &amp; Responsive Layout</li>
                    <li>✔️ SEO Optimized (Meta Tags &amp; Google Indexing)</li>
                    <li>✔️ Sub-Second (&lt;0.8s) PageSpeed Performance</li>
                    <li>✔️ Free SSL Certificate &amp; Domain Integration</li>
                    <li>✔️ Contact Form &amp; WhatsApp Widget Integration</li>
                    <li>✔️ Google Search Console &amp; Sitemap Setup</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ Multi-Page Navigation Structure</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ Custom Admin Panel Engine</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ E-Commerce Payment Gateway &amp; Shopping Cart</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/checkout.php?service=Starter%20Website&price=<?php echo $p1['inr']; ?>" class="btn btn-primary" style="width: 100%;">Get Started ➔</a>
            </div>

            <?php $p2 = getCalculatedPrice(16999, false); ?>
            <!-- Card 2: Custom Website Package -->
            <div class="glass-card pricing-card pricing-card-top-gold text-center" style="border: 2px solid var(--secondary-accent);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-premium">POPULAR</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">⚡ 5 Days Delivery</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">Custom Website Package</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">Ideal for small businesses needing full online presence.</p>
                
                <div class="dynamic-price" data-base-inr="16999" data-is-automation="0" style="font-size: 2.3rem; font-weight: 800; color: var(--secondary-accent); margin-bottom: 0.2rem;">
                    <?php echo $p2['combined_display']; ?>
                </div>
                <div class="original-price" data-base-inr="21248" style="font-size: 0.85rem; color: var(--text-light); text-decoration: line-through; margin-bottom: 0.8rem;">
                    <?php echo $p2['mrp_display']; ?>
                </div>
                
                <!-- Admin Toggle Switch -->
                <label class="admin-toggle-wrapper" style="margin: 0.4rem 0 1.2rem 0; padding: 0.6rem 0.8rem; background: rgba(244,243,239,0.7); border-radius: 12px; border: 1px dashed var(--border-color); cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                    <span class="toggle-label toggle-label-text">Add Custom Admin Panel</span>
                    <span class="switch">
                        <input type="checkbox" class="admin-panel-toggle" data-base-price="<?php echo $p2['inr']; ?>" onchange="recalculateCardPrice(this.closest('.glass-card') || this.closest('.pricing-card'))">
                        <span class="slider round"></span>
                    </span>
                </label>

                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ 1 Year Free Premium Hosting on Hostinger SSD</li>
                    <li>✔️ Up to 5 Custom Pages (Home, About, Services, Gallery, Contact)</li>
                    <li>✔️ Advanced SEO Optimization &amp; Social OpenGraph Tags</li>
                    <li>✔️ 100% Mobile-First Responsive Design across all screens</li>
                    <li>✔️ Sub-Second (&lt;0.8s) PageSpeed with Zero Framework Bloat</li>
                    <li>✔️ Contact Form with Instant Email &amp; WhatsApp Lead Alerts</li>
                    <li>✔️ Free SSL Certificate &amp; Custom Domain Mapping</li>
                    <li>✔️ Google Business Profile &amp; Google Maps Embedding</li>
                    <li>✔️ 1 Year Free Technical Support &amp; Minor Updates</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ E-Commerce Payment Gateway &amp; Product Catalog</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/checkout.php?service=Custom%20Website&price=<?php echo $p2['inr']; ?>" class="btn btn-primary" style="width: 100%;">Get Started ➔</a>
            </div>

            <?php $p3 = getCalculatedPrice(27999, false); ?>
            <!-- Card 3: E-Commerce Web Package -->
            <div class="glass-card pricing-card pricing-card-top-orange text-center">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-sales-god">BEST VALUE</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">⚡ 5 Days Delivery</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">E-Commerce Web Package</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">Full online store engine with payment gateway.</p>
                
                <div class="dynamic-price" id="ecomPlanPrice" data-base-inr="27999" data-is-automation="0" style="font-size: 2.3rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.2rem;">
                    <?php echo $p3['combined_display']; ?>
                </div>
                <div class="original-price" data-base-inr="34998" style="font-size: 0.85rem; color: var(--text-light); text-decoration: line-through; margin-bottom: 0.8rem;">
                    <?php echo $p3['mrp_display']; ?>
                </div>
                
                <!-- Admin Toggle Switch -->
                <label class="admin-toggle-wrapper" style="margin: 0.4rem 0 0.8rem 0; padding: 0.6rem 0.8rem; background: rgba(244,243,239,0.7); border-radius: 12px; border: 1px dashed var(--border-color); cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                    <span class="toggle-label toggle-label-text">Add Custom Admin Panel</span>
                    <span class="switch">
                        <input type="checkbox" class="admin-panel-toggle" data-base-price="<?php echo $p3['inr']; ?>" onchange="recalculateCardPrice(this.closest('.glass-card') || this.closest('.pricing-card'))">
                        <span class="slider round"></span>
                    </span>
                </label>

                <!-- 🛒 Additional Product Listings Counter Widget for E-Commerce -->
                <div style="margin: 0.4rem 0 1.2rem 0; padding: 0.8rem 1rem; background: rgba(244,243,239,0.85); border-radius: 12px; border: 1px dashed var(--primary-accent); text-align: left;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                        <span style="font-size: 0.82rem; font-weight: 700; color: var(--text-color);">Add Extra Listings (<?php echo $isInter ? '$1.76 / ₹150' : '₹50'; ?>/list)</span>
                        <span style="font-size: 0.75rem; color: #27ae60; font-weight: 700; background: rgba(39,174,96,0.12); padding: 2px 8px; border-radius: 6px;">🎁 10 Free Included</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.6rem;">
                        <button type="button" onclick="adjustEcomExtraListings(-1)" style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border-color); background: #FFFFFF; font-weight: 800; cursor: pointer; font-size: 1.1rem;">-</button>
                        <input type="number" id="ecomExtraListingsInput" value="0" min="0" onchange="updateEcomPlanPrice()" oninput="updateEcomPlanPrice()" style="width: 65px; text-align: center; font-weight: 700; padding: 4px; border-radius: 8px; border: 1px solid var(--border-color); margin: 0; font-size: 0.95rem;">
                        <button type="button" onclick="adjustEcomExtraListings(1)" style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border-color); background: #FFFFFF; font-weight: 800; cursor: pointer; font-size: 1.1rem;">+</button>
                        <span style="font-size: 0.82rem; color: var(--text-muted); font-weight: 700;" id="ecomExtraCostLabel">+<?php echo $isInter ? '$0 / ₹0' : '₹0'; ?> extra</span>
                    </div>
                </div>

                <ul style="list-style: none; text-align: left; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ Complete E-Commerce Store with Product Catalog</li>
                    <li>✔️ Razorpay / Cashfree / Stripe Payment Gateway Setup</li>
                    <li>✔️ Automated WhatsApp &amp; Email Order Confirmation Alerts</li>
                    <li>✔️ Product Search, Category Filters &amp; Shopping Cart</li>
                    <li>✔️ E-Commerce SEO Optimization (Product Schema Markup)</li>
                    <li>✔️ 100% Mobile Optimized Shopping &amp; Instant Checkout</li>
                    <li>✔️ 1 Year High-Speed Hostinger SSD Hosting &amp; Free SSL</li>
                    <li>✔️ Inventory Tracker &amp; Customer Order History Dashboard</li>
                    <li>✔️ Security Hardened Gateway &amp; Fraud Protection</li>
                    <li>✔️ 🛍️ <strong>Bulk Wholesale Products Access:</strong> Order trending bulk products for your store</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/checkout.php?service=E-Commerce%20Web%20Package&price=<?php echo $p3['inr']; ?>" id="ecomOrderBtn" class="btn btn-primary" style="width: 100%;">Get Started ➔</a>

                <!-- 🛍️ CREATIVE WHOLESALE SOURCING BANNER -->
                <div style="margin-top: 1rem; background: linear-gradient(135deg, rgba(39,174,96,0.1) 0%, rgba(39,174,96,0.03) 100%); border: 1px solid rgba(39,174,96,0.3); border-radius: 12px; padding: 0.65rem 0.85rem; text-align: left;">
                    <div style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.25rem;">
                        <span style="font-size: 1rem;">🏬</span>
                        <strong style="color: #27ae60; font-size: 0.82rem;">Don't Have Products to Sell Yet?</strong>
                    </div>
                    <p style="font-size: 0.74rem; color: var(--text-muted); margin: 0 0 0.5rem 0; line-height: 1.35;">
                        No problem! Explore 1,000+ trending products ready to order in bulk at margin-ready prices.
                    </p>
                    <a href="https://wholesaler.digitaload.in/" target="_blank" class="btn btn-primary" style="background: #27ae60; border-color: #27ae60; width: 100%; font-size: 0.76rem; font-weight: 700; padding: 0.45rem 0.8rem; display: flex; align-items: center; justify-content: center; gap: 4px;">
                        🛍️ Explore Wholesale Products ➔
                    </a>
                </div>
            </div>

            <!-- Card 4: Custom App Development -->
            <div class="glass-card pricing-card pricing-card-top-blue text-center">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-diamond">ENTERPRISE</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">⚡ 5 Days Delivery</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">Custom App Development</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1.2rem;">Native &amp; Cross-platform mobile applications.</p>
                <div style="font-size: 2.2rem; font-weight: 800; color: #034694; margin-bottom: 0.2rem;">Custom Quote</div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">Based on app complexity</div>
                
                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ Native &amp; Cross-Platform Android &amp; iOS Mobile Apps</li>
                    <li>✔️ Real-time Cloud Database, Storage &amp; User Auth APIs</li>
                    <li>✔️ Push Notifications, In-App Messaging &amp; User Analytics</li>
                    <li>✔️ 100% Mobile UI/UX Design System &amp; Micro-Animations</li>
                    <li>✔️ Google Play Store &amp; Apple App Store Publishing Support</li>
                    <li>✔️ In-App Purchases &amp; Payment Gateway Integration</li>
                    <li>✔️ SEO-Ready App Landing Page &amp; Deep Linking Setup</li>
                    <li>✔️ Custom API Microservices &amp; Admin Backend Portal</li>
                    <li>✔️ Cloud Server Provisioning &amp; 99.9% Uptime SLA</li>
                    <li>✔️ 1 Year Priority Maintenance &amp; Update Warranty</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/contact-us.php?service=Custom%20App" class="btn btn-primary" style="width: 100%;">Request Quote ➔</a>
            </div>

        </div>

        <!-- TAB 2: AI AGENTS & AUTOMATION (4x INTERNATIONAL MULTIPLIER) -->
        <div id="tab-ai-automation" class="tab-content-panel" style="display: none;">
            
            <?php $p4 = getCalculatedPrice(19999, true); ?>
            <!-- Card 1: AI WhatsApp Bot (AUTOMATION - 4x) -->
            <div class="glass-card pricing-card pricing-card-top-purple text-center">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-sales-god">AI BOT (4x INT)</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">🤖 7 Days Setup</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">AI WhatsApp &amp; Web Bot</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1.2rem;">24/7 Lead capture &amp; support automation.</p>
                
                <div class="dynamic-price" data-base-inr="19999" data-is-automation="1" style="font-size: 2.3rem; font-weight: 800; color: #A855F7; margin-bottom: 0.2rem;">
                    <?php echo $p4['combined_display']; ?>
                </div>
                <div class="original-price" data-base-inr="24998" style="font-size: 0.85rem; color: var(--text-light); text-decoration: line-through; margin-bottom: 1.5rem;">
                    <?php echo $p4['mrp_display']; ?>
                </div>
                
                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ Custom Trained on your Business Knowledge Base &amp; FAQs</li>
                    <li>✔️ WhatsApp Cloud API &amp; High-Speed Website Chat Widget</li>
                    <li>✔️ 24/7 Automated Lead Capture &amp; Instant Qualification</li>
                    <li>✔️ Automatic Lead Logging to Google Sheets / Email / CRM</li>
                    <li>✔️ Multi-language Natural Language Processing (NLP)</li>
                    <li>✔️ Handover to Human Agent Support Escalation</li>
                    <li>✔️ 100% Mobile Optimized Chat UI Widget</li>
                    <li>✔️ CRM Integration &amp; Analytics Tracking</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ Inbound &amp; Outbound Voice AI Calling</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ Telephony Trunk Line Integration</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/checkout.php?service=AI%20WhatsApp%20%26%20Web%20Bot&price=<?php echo $p4['inr']; ?>" class="btn btn-primary" style="width: 100%;">Build AI Bot ➔</a>
            </div>

            <?php $p5 = getCalculatedPrice(45000, true); ?>
            <!-- Card 2: AI Voice Calling Agent (AUTOMATION - 4x) -->
            <div class="glass-card pricing-card pricing-card-top-purple text-center">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-sales-god">VOICE AI (4x INT)</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">🤖 7 Days Setup</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">AI Voice Calling Agent</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1.2rem;">Automate outbound &amp; inbound calls.</p>
                
                <div class="dynamic-price" data-base-inr="45000" data-is-automation="1" style="font-size: 2.3rem; font-weight: 800; color: #A855F7; margin-bottom: 0.2rem;">
                    <?php echo $p5['combined_display']; ?>
                </div>
                <div class="original-price" data-base-inr="56250" style="font-size: 0.85rem; color: var(--text-light); text-decoration: line-through; margin-bottom: 1.5rem;">
                    <?php echo $p5['mrp_display']; ?>
                </div>
                
                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ Ultra-Realistic Human Voice AI (Inbound &amp; Outbound)</li>
                    <li>✔️ Automated Cold &amp; Warm Lead Qualification Calls</li>
                    <li>✔️ Direct Calendar Appointment &amp; Callback Booking</li>
                    <li>✔️ Real-Time Call Transcription &amp; Sentiment Analytics</li>
                    <li>✔️ Telephony Integration (Twilio / Exotel / Tata Tele)</li>
                    <li>✔️ CRM Sync &amp; Instant Mobile Lead Notification Dashboard</li>
                    <li>✔️ Multi-language Voice Dialect Support</li>
                    <li>✔️ Call Recording Storage &amp; Compliance Audit</li>
                    <li>✔️ Automated Follow-up SMS &amp; WhatsApp Dispatch</li>
                    <li>✔️ Custom Call Script Logic &amp; Flow Builder</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/checkout.php?service=AI%20Voice%20Calling%20Agent&price=<?php echo $p5['inr']; ?>" class="btn btn-primary" style="width: 100%;">Demo Voice AI ➔</a>
            </div>

            <!-- Card 3: Custom Enterprise (Dark Grey Card) -->
            <div class="glass-card pricing-card text-center" style="background: #1a1a1a; color: #FFFFFF; border-top: 4px solid #A855F7;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-diamond">ENTERPRISE</span>
                    <span class="badge-sticker badge-premium" style="background: rgba(255,255,255,0.15); color: #FFFFFF;">🤖 7 Days Setup</span>
                </div>
                <h3 style="font-size: 1.4rem; color: #FFFFFF; margin-bottom: 0.5rem;">Custom Enterprise Solution</h3>
                <p style="color: #CCCCCC; font-size: 0.88rem; margin-bottom: 1.2rem;">Advanced SaaS, custom workflows, and complex backend automations.</p>
                <div style="font-size: 2.2rem; font-weight: 800; color: #FFFFFF; margin-bottom: 0.2rem;">Let's Talk</div>
                <div style="font-size: 0.85rem; color: #AAAAAA; margin-bottom: 1.5rem;">Tailored enterprise architecture</div>
                
                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem; color: #E0E0E0;">
                    <li>✔️ Custom SaaS Architecture, Workflow Automation &amp; Web Apps</li>
                    <li>✔️ Multi-Tenant User Management &amp; Role-Based Access</li>
                    <li>✔️ Enterprise Payment Gateway &amp; Subscription Billing</li>
                    <li>✔️ Automated PDF Invoicing &amp; Analytics Engine</li>
                    <li>✔️ Dedicated Isolated Cloud Server &amp; 99.9% Uptime Guarantee</li>
                    <li>✔️ 24/7 Priority Technical Support &amp; Maintenance</li>
                    <li>✔️ Custom API Integration with ERP / SAP / CRM Systems</li>
                    <li>✔️ Enterprise Security Audits &amp; Data Encryption</li>
                    <li>✔️ Custom SLA &amp; Dedicated Project Manager</li>
                    <li>✔️ White-label Portal &amp; Custom Branding</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/contact-us.php?service=Custom%20Enterprise" class="btn btn-outline" style="width: 100%; color: #FFFFFF; border-color: #FFFFFF;">Contact for Quote ➔</a>
            </div>

        </div>

        <!-- TAB 3: BRAND & SOCIAL SETUP -->
        <div id="tab-brand-social" class="tab-content-panel" style="display: none; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); max-width: 950px; margin: 0 auto;">
            
            <?php $p6 = getCalculatedPrice(9999, false); ?>
            <!-- Card 1: Brand Setup Basic -->
            <div class="glass-card pricing-card pricing-card-top-orange text-center">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-bronze">STARTER KIT</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">⚡ 5 Days Delivery</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">Brand Setup - Basic</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 1rem;">Logo, Socials, Link-in-Bio, GMB Setup.</p>
                
                <div class="dynamic-price" data-base-inr="9999" data-is-automation="0" style="font-size: 2.3rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.2rem;">
                    <?php echo $p6['combined_display']; ?>
                </div>
                <div class="original-price" data-base-inr="12499" style="font-size: 0.85rem; color: var(--text-light); text-decoration: line-through; margin-bottom: 1.2rem;">
                    <?php echo $p6['mrp_display']; ?>
                </div>

                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ Professional Brand Logo Design &amp; High-Res Vector Assets</li>
                    <li>✔️ Google My Business (GMB) Verification &amp; Local SEO Listing</li>
                    <li>✔️ Instagram, Facebook &amp; LinkedIn Business Setup</li>
                    <li>✔️ Custom Mobile Link-in-Bio Landing Page (100% Responsive)</li>
                    <li>✔️ Brand Color Palette &amp; Typography Guidelines</li>
                    <li>✔️ WhatsApp Business Profile &amp; Catalog Setup</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ Amazon &amp; Flipkart Seller Marketplace Setup</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ Legal MSME Registration &amp; Shop License</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ 1-Page Lead Generation Website</li>
                    <li style="color: var(--text-muted); opacity: 0.65; text-decoration: line-through;">❌ Bulk Wholesale Products Access</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/checkout.php?service=Brand%20Setup%20-%20Basic&price=<?php echo $p6['inr']; ?>" class="btn btn-primary" style="width: 100%;">Order Basic Kit ➔</a>
            </div>

            <?php $p7 = getCalculatedPrice(49999, false); ?>
            <!-- Card 2: Brand Setup Pro -->
            <div class="glass-card pricing-card pricing-card-top-gold text-center" id="brand-pro-card" style="border: 2px solid var(--secondary-accent);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                    <span class="badge-sticker badge-sales-god">ENTERPRISE KIT</span>
                    <span class="badge-sticker badge-premium" style="background: #F4F3EF; color: #1a1a1a;">⚡ 7 Days Delivery</span>
                </div>
                <h3 style="font-size: 1.4rem; color: var(--text-color); margin-bottom: 0.5rem;">Brand Setup - Pro</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin-bottom: 0.8rem;">Marketplace setup, MSME, Landing Page.</p>
                
                <div class="dynamic-price" id="proPlanPrice" data-base-inr="49999" data-is-automation="0" style="font-size: 2.3rem; font-weight: 800; color: var(--secondary-accent); margin-bottom: 0.2rem;">
                    <?php echo $p7['combined_display']; ?>
                </div>
                <div class="original-price" data-base-inr="62498" style="font-size: 0.85rem; color: var(--text-light); text-decoration: line-through; margin-bottom: 0.8rem;">
                    <?php echo $p7['mrp_display']; ?>
                </div>

                <!-- 🛒 Additional Product Listings Counter Widget -->
                <div style="margin: 0.8rem 0 1.2rem 0; padding: 0.8rem 1rem; background: rgba(244,243,239,0.85); border-radius: 12px; border: 1px dashed var(--secondary-accent); text-align: left;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                        <span style="font-size: 0.82rem; font-weight: 700; color: var(--text-color);">Add Extra Listings (<?php echo $isInter ? '$1.76 / ₹150' : '₹50'; ?>/list)</span>
                        <span style="font-size: 0.75rem; color: #27ae60; font-weight: 700; background: rgba(39,174,96,0.12); padding: 2px 8px; border-radius: 6px;">🎁 10 Free Included</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.6rem;">
                        <button type="button" onclick="adjustExtraListings(-1)" style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border-color); background: #FFFFFF; font-weight: 800; cursor: pointer; font-size: 1.1rem;">-</button>
                        <input type="number" id="extraListingsInput" value="0" min="0" onchange="updateProPlanPrice()" oninput="updateProPlanPrice()" style="width: 65px; text-align: center; font-weight: 700; padding: 4px; border-radius: 8px; border: 1px solid var(--border-color); margin: 0; font-size: 0.95rem;">
                        <button type="button" onclick="adjustExtraListings(1)" style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border-color); background: #FFFFFF; font-weight: 800; cursor: pointer; font-size: 1.1rem;">+</button>
                        <span style="font-size: 0.82rem; color: var(--text-muted); font-weight: 700;" id="extraCostLabel">+<?php echo $isInter ? '$0 / ₹0' : '₹0'; ?> extra</span>
                    </div>
                </div>

                <ul style="list-style: none; text-align: left; margin-bottom: 1.8rem; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.88rem;">
                    <li>✔️ Everything in Basic Kit + Amazon &amp; Flipkart Seller Setup</li>
                    <li>✔️ 🎁 <strong>10 Free Product/Service Listings</strong> included with plan</li>
                    <li>✔️ 🛍️ <strong>Trending Wholesale Products:</strong> Access to trusted bulk products for your reseller/e-commerce business</li>
                    <li>✔️ Legal Documentation (MSME Reg &amp; Shop Est License)</li>
                    <li>✔️ Payment Gateway &amp; Business Bank Integration</li>
                    <li>✔️ 1-Page High-Speed Lead Generation Website on Hostinger SSD</li>
                    <li>✔️ Comprehensive On-Page &amp; Local SEO Optimization</li>
                    <li>✔️ Social Media Post Templates &amp; Complete Brand Identity</li>
                    <li>✔️ Verified GST Tax Setup &amp; E-Commerce Onboarding</li>
                    <li>✔️ 1 Year Dedicated Account Manager &amp; Growth Support</li>
                </ul>

                <a href="<?php echo APP_URL; ?>/checkout.php?service=Brand%20Setup%20-%20Pro&price=<?php echo $p7['inr']; ?>" id="brandProOrderBtn" class="btn btn-primary" style="width: 100%;">Order Pro Kit ➔</a>
            </div>

        </div>

    </div>
</section>

<script>
const IS_INTERNATIONAL = <?php echo $isInter ? 'true' : 'false'; ?>;
const GENERAL_MULTIPLIER = IS_INTERNATIONAL ? 3 : 1;
const AUTOMATION_MULTIPLIER = IS_INTERNATIONAL ? 4 : 1;
const USD_RATE = 85;

function formatDualPrice(inrAmount) {
    if (IS_INTERNATIONAL) {
        const usd = Math.round(inrAmount / USD_RATE);
        return '$' + usd.toLocaleString('en-US') + ' <span style="font-size:0.55em; color:var(--text-muted); font-weight:600;">(₹' + inrAmount.toLocaleString('en-IN') + ' INR)</span>';
    }
    return '₹' + inrAmount.toLocaleString('en-IN');
}

function adjustEcomExtraListings(delta) {
    const input = document.getElementById('ecomExtraListingsInput');
    if (!input) return;
    let val = parseInt(input.value) || 0;
    val = Math.max(0, val + delta);
    input.value = val;
    updateEcomPlanPrice();
}

function updateEcomPlanPrice() {
    const input = document.getElementById('ecomExtraListingsInput');
    const priceEl = document.getElementById('ecomPlanPrice');
    const costLabel = document.getElementById('ecomExtraCostLabel');
    const orderBtn = document.getElementById('ecomOrderBtn');
    if (!input || !priceEl) return;
    
    let extraCount = parseInt(input.value) || 0;
    if (extraCount < 0) { extraCount = 0; input.value = 0; }
    
    const baseInr = 27999 * GENERAL_MULTIPLIER;
    const listingCostInr = (extraCount * 50) * GENERAL_MULTIPLIER;
    const totalPriceInr = baseInr + listingCostInr;
    
    priceEl.innerHTML = formatDualPrice(totalPriceInr);
    if (costLabel) {
        costLabel.innerHTML = extraCount > 0 ? '+' + formatDualPrice(listingCostInr) + ' extra' : '+₹0 extra';
    }
    if (orderBtn) {
        orderBtn.href = "<?php echo APP_URL; ?>/checkout.php?service=E-Commerce%20Web%20Package&price=" + totalPriceInr;
    }
}

function adjustExtraListings(delta) {
    const input = document.getElementById('extraListingsInput');
    if (!input) return;
    let val = parseInt(input.value) || 0;
    val = Math.max(0, val + delta);
    input.value = val;
    updateProPlanPrice();
}

function updateProPlanPrice() {
    const input = document.getElementById('extraListingsInput');
    const priceEl = document.getElementById('proPlanPrice');
    const costLabel = document.getElementById('extraCostLabel');
    const orderBtn = document.getElementById('brandProOrderBtn');
    if (!input || !priceEl) return;
    
    let extraCount = parseInt(input.value) || 0;
    if (extraCount < 0) { extraCount = 0; input.value = 0; }
    
    const baseInr = 49999 * GENERAL_MULTIPLIER;
    const listingCostInr = (extraCount * 50) * GENERAL_MULTIPLIER;
    const totalPriceInr = baseInr + listingCostInr;
    
    priceEl.innerHTML = formatDualPrice(totalPriceInr);
    if (costLabel) {
        costLabel.innerHTML = extraCount > 0 ? '+' + formatDualPrice(listingCostInr) + ' extra' : '+₹0 extra';
    }
    if (orderBtn) {
        orderBtn.href = "<?php echo APP_URL; ?>/checkout.php?service=Brand%20Setup%20-%20Pro&price=" + totalPriceInr;
    }
}

// ===== TAB SWITCHER =====
function switchPricingTab(tabId, clickedBtn) {
    // Hide all tab panels
    document.querySelectorAll('.tab-content-panel').forEach(function(panel) {
        panel.classList.remove('active-tab-panel');
        panel.style.display = 'none';
    });
    // Remove active from all buttons
    document.querySelectorAll('.tab-switcher-btn').forEach(function(btn) {
        btn.classList.remove('active');
    });
    // Show selected tab
    var target = document.getElementById(tabId);
    if (target) {
        target.classList.add('active-tab-panel');
        target.style.display = 'grid';
    }
    // Activate clicked button
    if (clickedBtn) clickedBtn.classList.add('active');
}

// ===== ADMIN PANEL PRICE TOGGLE =====
function recalculateCardPrice(card) {
    if (!card) return;
    if (typeof window.recalculateCardPriceMain === 'function') {
        window.recalculateCardPriceMain(card);
        return;
    }
    var toggle = card.querySelector('.admin-panel-toggle');
    var priceEl = card.querySelector('.dynamic-price');
    var orderBtn = card.querySelector('.btn-primary');
    if (!toggle || !priceEl) return;

    var basePrice = parseInt(priceEl.getAttribute('data-base-inr') || toggle.getAttribute('data-base-price') || '0');
    var isAutomation = priceEl.getAttribute('data-is-automation') === '1';
    var mult = isAutomation ? AUTOMATION_MULTIPLIER : GENERAL_MULTIPLIER;
    var baseCalculated = basePrice * mult;
    if (toggle.checked) {
        baseCalculated = Math.round(baseCalculated * 1.5);
    }
    var totalInr = baseCalculated;

    priceEl.innerHTML = formatDualPrice(totalInr);
    if (orderBtn && orderBtn.href) {
        var href = orderBtn.href.replace(/price=\d+/, 'price=' + totalInr);
        orderBtn.href = href;
    }
}

// Initialise on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Ensure first tab is visible
    var firstPanel = document.querySelector('.tab-content-panel.active-tab-panel');
    if (firstPanel) firstPanel.style.display = 'grid';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
