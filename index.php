<?php
define('PAGE_TITLE', 'Digital Agency & Partner Platform');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/config.php';
?>

<!-- 🖼️ MODULE 2: CLEAN CENTER-ALIGNED PREMIUM HERO BANNER -->
<section class="hero-carousel-wrapper" style="margin-bottom: 0; padding: 6.5rem 0 5rem 0; text-align: center;">
    <div class="hero-bg-slide"></div>
    <div class="hero-bg-slide"></div>
    <div class="hero-bg-slide"></div>
    <div class="hero-bg-slide"></div>
    <div class="hero-bg-slide"></div>

    <div class="container" style="position: relative; z-index: 5;">
        <div class="hero-content reveal-up" style="max-width: 850px; margin: 0 auto; text-align: center;">
            
            <h1 style="font-size: 3.4rem; font-weight: 800; color: #FFFFFF; line-height: 1.18; margin: 0 auto 1.4rem auto; letter-spacing: -0.5px;">
                High-Speed Digital Engineering.<br>
                <span style="background: linear-gradient(135deg, #FFD700 0%, #D97757 50%, #E8B94A 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Crafted For Maximum Conversion.</span>
            </h1>

            <p style="font-size: 1.15rem; color: #EAEAEA; margin: 0 auto 2.2rem auto; line-height: 1.65; max-width: 720px;">
                We build zero-bloat custom websites, high-converting e-commerce engines, and AI chatbots engineered for Hostinger SSD servers. Complete transparency with zero recurring retainer traps.
            </p>
            
            <div class="hero-cta" style="justify-content: center; gap: 1rem;">
                <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-primary" style="padding: 0.95rem 2.2rem; font-size: 1rem; box-shadow: 0 8px 30px rgba(217, 119, 87, 0.4);">
                    Explore Services & Pricing ➔
                </a>
                <a href="https://wa.me/919695144087?text=Hello%20Digitaload%20Team%2C%20I%20would%20like%20to%20inquire%20about%20your%20services" target="_blank" class="btn btn-outline" style="color: #FFFFFF; border-color: rgba(255,255,255,0.45); padding: 0.95rem 2rem; font-size: 1rem; backdrop-filter: blur(8px); display: inline-flex; align-items: center; gap: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="18" height="18" fill="#27ae60"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3 18.6-68.1-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                    Chat on WhatsApp 💬
                </a>
            </div>

        </div>
    </div>
</section>

<!-- 📊 PROOF STATS BAR (Reduced text desktop, compact padding, count-up animation) -->
<section style="padding: 2rem 0; margin-top: -2.5rem; position: relative; z-index: 10;">
    <div class="container">
        <div class="reveal-up stats-grid stats-four-col" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 16px; padding: 1.1rem 1rem; text-align: center; box-shadow: 0 8px 25px rgba(0,0,0,0.05);">
            
            <div class="stat-box" style="border-right: 1px solid var(--border-color); padding: 0.3rem;">
                <div class="stat-number count-up" data-target="0.8" data-prefix="<" data-suffix="s" style="font-size: 1.7rem; font-weight: 800; color: #D97757; margin-bottom: 0.1rem; line-height: 1.2;">&lt;0.8s</div>
                <div class="stat-title" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;">PageSpeed Load</div>
            </div>

            <div class="stat-box" style="border-right: 1px solid var(--border-color); padding: 0.3rem;">
                <div class="stat-number count-up" data-target="5" data-suffix=" Days" style="font-size: 1.7rem; font-weight: 800; color: #034694; margin-bottom: 0.1rem; line-height: 1.2;">5 Days</div>
                <div class="stat-title" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;">Fast Delivery</div>
            </div>

            <div class="stat-box" style="border-right: 1px solid var(--border-color); padding: 0.3rem;">
                <div class="stat-number" style="font-size: 1.7rem; font-weight: 800; color: #E8B94A; margin-bottom: 0.1rem; line-height: 1.2;">20-35%</div>
                <div class="stat-title" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;">Commission</div>
            </div>

            <div class="stat-box" style="padding: 0.3rem;">
                <div class="stat-number count-up" data-target="100" data-suffix="%" style="font-size: 1.7rem; font-weight: 800; color: #27ae60; margin-bottom: 0.1rem; line-height: 1.2;">100%</div>
                <div class="stat-title" style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;">Hostinger SSD</div>
            </div>

        </div>
    </div>
</section>

<!-- 🧩 MODULE 3: PREMIUM MARQUEE TICKER -->
<div class="marquee-ticker-dark">
    <div class="marquee-ticker-track">
        <div class="marquee-ticker-item">WEB DEVELOPMENT <span>•</span> AI AUTOMATION <span>•</span> E-COMMERCE EXPERTS <span>•</span> BRAND SETUP <span>•</span> 100+ HAPPY CLIENTS <span>•</span> 5-DAY DELIVERY <span>•</span></div>
        <div class="marquee-ticker-item">WEB DEVELOPMENT <span>•</span> AI AUTOMATION <span>•</span> E-COMMERCE EXPERTS <span>•</span> BRAND SETUP <span>•</span> 100+ HAPPY CLIENTS <span>•</span> 5-DAY DELIVERY <span>•</span></div>
        <div class="marquee-ticker-item">WEB DEVELOPMENT <span>•</span> AI AUTOMATION <span>•</span> E-COMMERCE EXPERTS <span>•</span> BRAND SETUP <span>•</span> 100+ HAPPY CLIENTS <span>•</span> 5-DAY DELIVERY <span>•</span></div>
        <div class="marquee-ticker-item">WEB DEVELOPMENT <span>•</span> AI AUTOMATION <span>•</span> E-COMMERCE EXPERTS <span>•</span> BRAND SETUP <span>•</span> 100+ HAPPY CLIENTS <span>•</span> 5-DAY DELIVERY <span>•</span></div>
    </div>
</div>

<!-- 📦 MODULE 4: BENTO BOX SERVICES GRID -->
<section style="padding: 5rem 0;">
    <div class="container">
        <div class="section-title reveal-up">
            <h2>Our Core Digital Offerings</h2>
            <p>Engineered with zero external library bloat for sub-second page load speeds</p>
        </div>

        <div class="bento-grid">
            
            <!-- Card 1: Custom Website Package (Large 2x2) -->
            <div class="bento-card-large reveal-left" style="background-image: url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=80');">
                <div class="bento-overlay"></div>
                <div class="bento-content">
                    <span class="badge-sticker badge-premium" style="margin-bottom: 0.8rem;">MOST POPULAR</span>
                    <h3 style="font-size: 1.8rem; font-weight: 800; color: #FFFFFF; margin-bottom: 0.6rem;">Custom Website Package</h3>
                    <p style="color: #E0E0E0; font-size: 0.95rem; margin-bottom: 1.2rem; line-height: 1.5;">
                        Ideal for small to medium businesses needing a high-speed, mobile-first online presence with sub-second Hostinger deployment.
                    </p>
                    <a href="<?php echo APP_URL; ?>/plans.php" class="btn btn-primary btn-sm">View Package Details ➔</a>
                </div>
            </div>

            <!-- Card 2: E-Commerce Store Build (Wide 2x1) -->
            <div class="bento-card-wide reveal-up">
                <span class="badge-sticker badge-sales-god" style="margin-bottom: 0.6rem; width: fit-content;">HIGH CONVERSION</span>
                <h3 style="font-size: 1.4rem; font-weight: 800; color: var(--text-color); margin-bottom: 0.4rem;">E-Commerce Web Package</h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">
                    Full online store with payment gateway integration, product catalog management, and automated order notifications.
                </p>
                <a href="<?php echo APP_URL; ?>/plans.php" style="font-weight: 700; font-size: 0.9rem; color: var(--primary-accent);">Learn More ➔</a>
            </div>

            <!-- Card 3: AI Automation & SaaS (Dark 1x1) -->
            <div class="bento-card-dark reveal-scale">
                <div style="font-size: 2rem; margin-bottom: 0.4rem;">🤖</div>
                <h3 style="font-size: 1.2rem; font-weight: 800; color: #FFFFFF; margin-bottom: 0.4rem;">AI Automation</h3>
                <p style="color: #CCCCCC; font-size: 0.85rem; margin-bottom: 0.8rem;">Intelligent customer support chatbots & lead workflow automation.</p>
                <a href="<?php echo APP_URL; ?>/plans.php" style="color: var(--secondary-accent); font-weight: 700; font-size: 0.85rem;">Explore AI ➔</a>
            </div>

            <!-- Card 4: Complete Brand Setup (Orange 1x1) -->
            <div class="bento-card-orange reveal-scale">
                <div style="font-size: 2rem; margin-bottom: 0.4rem;">🚀</div>
                <h3 style="font-size: 1.2rem; font-weight: 800; color: #FFFFFF; margin-bottom: 0.4rem;">Brand Setup</h3>
                <p style="color: #FFE6DC; font-size: 0.85rem; margin-bottom: 0.8rem;">Social profiles, GMB listing, logo asset creation & legal templates.</p>
                <a href="<?php echo APP_URL; ?>/plans.php" style="color: #FFFFFF; font-weight: 700; font-size: 0.85rem;">View Kits ➔</a>
            </div>

        </div>
    </div>
</section>

<!-- ⏳ MODULE 5: HORIZONTAL PROCESS TIMELINE -->
<!-- ⏳ MODULE 5: HORIZONTAL PROCESS TIMELINE INFOGRAPHIC PIPELINE -->
<section style="padding: 4.5rem 0; background: rgba(255,255,255,0.7); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-title reveal-up">
            <h2>How We Deliver Projects</h2>
            <p>Our streamlined 4-step execution timeline guarantees 5-day delivery</p>
        </div>

        <div class="process-pipeline-wrapper reveal-up">
            
            <!-- Step 1 -->
            <div class="process-pipeline-step">
                <div class="step-badge">01</div>
                <div class="step-icon-circle" style="background: rgba(217, 119, 87, 0.12); color: #D97757;">💬</div>
                <h4 class="step-heading">Consultation</h4>
                <p class="step-text">Requirements gathering & brand scope alignment.</p>
            </div>

            <div class="process-arrow-divider">➔</div>

            <!-- Step 2 -->
            <div class="process-pipeline-step" style="border-color: var(--secondary-accent);">
                <div class="step-badge" style="background: #FFF8F0; color: var(--secondary-accent);">02</div>
                <div class="step-icon-circle" style="background: rgba(232, 185, 74, 0.15); color: #D97757;">💻</div>
                <h4 class="step-heading">Design & Dev</h4>
                <p class="step-text">Vanilla CSS/JS zero-bloat coding & layout assembly.</p>
            </div>

            <div class="process-arrow-divider">➔</div>

            <!-- Step 3 -->
            <div class="process-pipeline-step">
                <div class="step-badge">03</div>
                <div class="step-icon-circle" style="background: rgba(56, 189, 248, 0.15); color: #034694;">🚀</div>
                <h4 class="step-heading">Testing & Launch</h4>
                <p class="step-text">Hostinger SSD server mapping & SSL configuration.</p>
            </div>

            <div class="process-arrow-divider">➔</div>

            <!-- Step 4 -->
            <div class="process-pipeline-step" style="border-color: var(--primary-accent);">
                <div class="step-badge" style="background: #FFF8F0; color: var(--primary-accent);">04</div>
                <div class="step-icon-circle" style="background: rgba(39, 174, 96, 0.15); color: #27ae60;">📈</div>
                <h4 class="step-heading">Growth & Support</h4>
                <p class="step-text">Post-delivery technical support & partner profit release.</p>
            </div>

        </div>
    </div>
</section>

<!-- 👤 FOUNDER & CEO SPOTLIGHT SECTION (MOBILE-OPTIMIZED) -->
<section style="padding: 4rem 0; background: linear-gradient(135deg, #FAF9F6 0%, #FFFFFF 100%); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="glass-card reveal-up" style="padding: 2.2rem; background: #FFFFFF; border-radius: 24px; box-shadow: 0 12px 40px rgba(0,0,0,0.06); border: 1px solid var(--border-color);">
            <div class="founder-spotlight-grid">
                
                <!-- Left: CEO Image Frame -->
                <div style="text-align: center;">
                    <img src="https://i.ibb.co/4ZXf8HPQ/5.jpg" alt="Ashish Kumar - Founder & CEO" style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 4px solid var(--secondary-accent); box-shadow: 0 10px 30px rgba(217,119,87,0.25); margin: 0 auto;">
                    <div style="margin-top: 1rem;">
                        <span class="badge-sticker badge-sales-god" style="font-size: 0.75rem;">FOUNDER & CEO • B.TECH IN AI/ML</span>
                    </div>
                </div>

                <!-- Right: Bio & Tech Credential -->
                <div>
                    <h2 style="font-size: 2rem; font-weight: 800; color: var(--text-color); margin-bottom: 0.2rem;">
                        Ashish Kumar
                    </h2>
                    <div style="font-size: 0.95rem; font-weight: 700; color: var(--primary-accent); margin-bottom: 0.8rem;">
                        B.Tech in Artificial Intelligence & Machine Learning
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.98rem; line-height: 1.65; margin-bottom: 1.4rem;">
                        "At Digitaload, our mission is to eliminate bloated software and deliver sub-second engineered web applications, AI chatbots, and transparent partner opportunities. We build high-converting digital assets that drive real revenue."
                    </p>

                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <a href="<?php echo APP_URL; ?>/about-us.php" class="btn btn-primary btn-sm" style="padding: 0.6rem 1.4rem; font-weight: 700;">
                            Meet Our CEO & Vision ➔
                        </a>
                        <a href="https://wa.me/919695144087?text=Hello%20Ashish" target="_blank" class="btn btn-outline btn-sm" style="color: #27ae60; border-color: #27ae60; padding: 0.6rem 1.4rem; font-weight: 700;">
                            💬 Direct WhatsApp
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- 🗣️ TABBED PROOF & REVIEWS SECTION (Clean Heading Outside Banner) -->
<section style="padding: 5rem 0 3rem 0;">
    <div class="container">
        
        <!-- Heading Section Above Tabs -->
        <div class="section-title reveal-up">
            <h2>What Clients & Partners Say</h2>
            <p>Empowering growth across web development & AI automation</p>
        </div>

        <!-- 2-Tab Switcher UI (2 Column, Compact Mobile) -->
        <div class="tab-switcher-pill-wrapper reveal-up" style="margin-bottom: 2.5rem;">
            <div class="tab-switcher-pill proof-tab-pill">
                <button type="button" class="tab-switcher-btn proof-tab-btn active" onclick="switchProofTab('proof-tab-reviews', this)">💬 Client & Partner Reviews</button>
                <button type="button" class="tab-switcher-btn proof-tab-btn" onclick="switchProofTab('proof-tab-screenshots', this)">📸 Screenshots & Proof Gallery</button>
            </div>
        </div>

        <!-- TAB 1: TEXT REVIEWS SLIDER -->
        <div id="proof-tab-reviews" class="proof-tab-panel active-tab-panel">
            <div style="max-width: 850px; margin: 0 auto; overflow: hidden;" class="reveal-up">
                <div id="testimonialTrack" style="display: flex; transition: transform 0.4s ease-in-out;">
                    
                    <!-- Review 1 -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.5rem;">
                        <div class="glass-card" style="padding: 2.5rem; text-align: center; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 20px;">
                            <div style="font-size: 2rem; color: #f39c12; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                            <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 1.2rem; font-style: italic; color: var(--text-color);">
                                "Digitaload delivered our custom e-commerce store in just 4 days. Page load speeds are sub-second on mobile, and our conversion rate jumped by 35%!"
                            </p>
                            <h4 style="font-weight: 800; color: var(--text-color);">Rajesh Gupta</h4>
                            <span style="font-size: 0.85rem; color: var(--primary-accent); font-weight: 700;">E-Commerce Client (Delhi)</span>
                        </div>
                    </div>

                    <!-- Review 2 -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.5rem;">
                        <div class="glass-card" style="padding: 2.5rem; text-align: center; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 20px;">
                            <div style="font-size: 2rem; color: #f39c12; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                            <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 1.2rem; font-style: italic; color: var(--text-color);">
                                "As a Silver Partner, I earned ₹25,000 profit in my first month simply by referring local businesses. The fixed per-sale model is 100% transparent."
                            </p>
                            <h4 style="font-weight: 800; color: var(--text-color);">Meera Patel</h4>
                            <span style="font-size: 0.85rem; color: var(--secondary-accent); font-weight: 700;">Silver Partner (Mumbai)</span>
                        </div>
                    </div>

                    <!-- Review 3 -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.5rem;">
                        <div class="glass-card" style="padding: 2.5rem; text-align: center; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 20px;">
                            <div style="font-size: 2rem; color: #f39c12; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                            <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 1.2rem; font-style: italic; color: var(--text-color);">
                                "The AI Chatbot automation solved 80% of our customer inquiries automatically. Highly recommend Digitaload for modern tech solutions!"
                            </p>
                            <h4 style="font-weight: 800; color: var(--text-color);">Amit Sharma</h4>
                            <span style="font-size: 0.85rem; color: var(--primary-accent); font-weight: 700;">AI Automation Client (Bengaluru)</span>
                        </div>
                    </div>

                    <!-- Review 4 -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.5rem;">
                        <div class="glass-card" style="padding: 2.5rem; text-align: center; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 20px;">
                            <div style="font-size: 2rem; color: #f39c12; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                            <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 1.2rem; font-style: italic; color: var(--text-color);">
                                "Clean design, zero framework bloat, and excellent Google PageSpeed scores. The team handled everything end-to-end flawlessly."
                            </p>
                            <h4 style="font-weight: 800; color: var(--text-color);">Priya Singh</h4>
                            <span style="font-size: 0.85rem; color: var(--primary-accent); font-weight: 700;">Custom Website Client (Lucknow)</span>
                        </div>
                    </div>

                    <!-- Review 5 -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.5rem;">
                        <div class="glass-card" style="padding: 2.5rem; text-align: center; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 20px;">
                            <div style="font-size: 2rem; color: #f39c12; margin-bottom: 0.5rem;">⭐⭐⭐⭐⭐</div>
                            <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 1.2rem; font-style: italic; color: var(--text-color);">
                                "Upgraded to Gold status in 2 months. Earning 30% instant profit margin on custom corporate software deals is genuinely empowering."
                            </p>
                            <h4 style="font-weight: 800; color: var(--text-color);">Karan Verma</h4>
                            <span style="font-size: 0.85rem; color: #034694; font-weight: 700;">Gold Partner (Chandigarh)</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Slider Dots -->
            <div style="display: flex; justify-content: center; gap: 0.6rem; margin-top: 1.8rem;">
                <span class="testimonial-dot active" onclick="showTestimonial(0)"></span>
                <span class="testimonial-dot" onclick="showTestimonial(1)"></span>
                <span class="testimonial-dot" onclick="showTestimonial(2)"></span>
                <span class="testimonial-dot" onclick="showTestimonial(3)"></span>
                <span class="testimonial-dot" onclick="showTestimonial(4)"></span>
            </div>
        </div>

        <!-- TAB 2: SCREENSHOTS & PROOF GALLERY (5 Ultra-Realistic WhatsApp Chat Slides) -->
        <div id="proof-tab-screenshots" class="proof-tab-panel" style="display: none;">
            <div style="max-width: 480px; margin: 0 auto; overflow: hidden;">
                
                <div id="waChatTrack" style="display: flex; transition: transform 0.4s ease-in-out;">
                    
                    <!-- SLIDE 1: Portfolio Web Project Chat -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.2rem;">
                        <div class="wa-chat-container">
                            <div class="wa-chat-header">
                                <div class="wa-chat-avatar">DL</div>
                                <div class="wa-chat-user-info">
                                    <div class="wa-chat-user-name">Digitaload Client Support</div>
                                    <div class="wa-chat-user-status">online • Verified Business Account</div>
                                </div>
                            </div>
                            <div class="wa-chat-body">
                                <div class="wa-bubble in">I need a portfolio website urgently. Can you deliver in 3 days?<div class="wa-meta">11:30 AM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble out">We usually take 5 days, but for a simple portfolio, we can push it to 3 days if we start today.<div class="wa-meta">11:31 AM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble in">Got the delivery link. It's exactly what I wanted! Paying the rest now 🙌<div class="wa-meta">2:15 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble out">Thank you! Glad you liked it. Welcome to Digitaload 🚀<div class="wa-meta">2:16 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 2: E-Commerce Store Build Chat -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.2rem;">
                        <div class="wa-chat-container">
                            <div class="wa-chat-header">
                                <div class="wa-chat-avatar">DL</div>
                                <div class="wa-chat-user-info">
                                    <div class="wa-chat-user-name">Digitaload Client Support</div>
                                    <div class="wa-chat-user-status">online • Verified Business Account</div>
                                </div>
                            </div>
                            <div class="wa-chat-body">
                                <div class="wa-bubble in">Hey team, we need an e-commerce store with Razorpay UPI gateway for our apparel brand.<div class="wa-meta">10:15 AM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble out">Payment confirmed! Store credentials & admin panel handed over on Day 4.<div class="wa-meta">10:32 AM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble in">Orders are already rolling in! Page load speed is super fast. Thanks Digitaload! 🚀<div class="wa-meta">4:20 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 3: Partner Commission Payout Chat -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.2rem;">
                        <div class="wa-chat-container">
                            <div class="wa-chat-header">
                                <div class="wa-chat-avatar">DL</div>
                                <div class="wa-chat-user-info">
                                    <div class="wa-chat-user-name">Digitaload Client Support</div>
                                    <div class="wa-chat-user-status">online • Verified Business Account</div>
                                </div>
                            </div>
                            <div class="wa-chat-body">
                                <div class="wa-bubble in">Hi! Just closed a ₹25,000 custom web store for my local client.<div class="wa-meta">2:00 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble out">Awesome job! As a Silver Partner, your tier rate is 25% fixed profit (₹6,250).<div class="wa-meta">2:02 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble out">Base payment received! ₹6,250 instant profit is yours to keep. Order is live in dashboard 🚀<div class="wa-meta">2:12 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 4: AI Chatbot Lead Workflow Chat -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.2rem;">
                        <div class="wa-chat-container">
                            <div class="wa-chat-header">
                                <div class="wa-chat-avatar">DL</div>
                                <div class="wa-chat-user-info">
                                    <div class="wa-chat-user-name">Digitaload Client Support</div>
                                    <div class="wa-chat-user-status">online • Verified Business Account</div>
                                </div>
                            </div>
                            <div class="wa-chat-body">
                                <div class="wa-bubble in">Can your AI chatbot capture lead inquiries automatically from WhatsApp & site?<div class="wa-meta">4:10 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble out">Yes! Our AI Bot qualifies property buyers and pushes lead details directly to your email/CRM 24/7.<div class="wa-meta">4:12 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble in">It captured 18 qualified leads on day 1! Best investment for our agency 🔥<div class="wa-meta">6:50 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 5: Brand Setup & Legal Kit Chat -->
                    <div style="min-width: 100%; box-sizing: border-box; padding: 0 0.2rem;">
                        <div class="wa-chat-container">
                            <div class="wa-chat-header">
                                <div class="wa-chat-avatar">DL</div>
                                <div class="wa-chat-user-info">
                                    <div class="wa-chat-user-name">Digitaload Client Support</div>
                                    <div class="wa-chat-user-status">online • Verified Business Account</div>
                                </div>
                            </div>
                            <div class="wa-chat-body">
                                <div class="wa-bubble in">Did our MSME certificate & GMB business listing get verified?<div class="wa-meta">1:30 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble out">Yes! Both MSME certificate PDF & Google Business Profile are 100% verified and active.<div class="wa-meta">1:32 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                                
                                <div class="wa-bubble in">Super professional work! Thanks for complete legal & brand setup 👏<div class="wa-meta">3:15 PM <div class="wa-ticks blue"><svg viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path><path d="M15.071.653a.457.457 0 0 0-.304-.102.493.493 0 0 0-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 0 0-.336-.154.457.457 0 0 0-.336.154.533.533 0 0 0 0 .736l2.356 2.45a.473.473 0 0 0 .353.165c.14 0 .268-.06.36-.165l6.535-8.063a.538.538 0 0 0-.046-.74z"></path></svg></div></div></div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Proof Slider Navigation Controls -->
                <div class="proof-slider-controls">
                    <button type="button" class="proof-nav-btn" onclick="slideWaChat(-1)">❮</button>
                    <div style="display: flex; gap: 0.5rem;">
                        <span class="testimonial-dot wa-dot active" onclick="showWaChatSlide(0)"></span>
                        <span class="testimonial-dot wa-dot" onclick="showWaChatSlide(1)"></span>
                        <span class="testimonial-dot wa-dot" onclick="showWaChatSlide(2)"></span>
                        <span class="testimonial-dot wa-dot" onclick="showWaChatSlide(3)"></span>
                        <span class="testimonial-dot wa-dot" onclick="showWaChatSlide(4)"></span>
                    </div>
                    <button type="button" class="proof-nav-btn" onclick="slideWaChat(1)">❯</button>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- 📩 CONTACT US FORM SECTION (Above Map) -->
<section style="padding: 3rem 0;">
    <div class="container">
        <div class="section-title reveal-up">
            <h2>Get In Touch With Digitaload</h2>
            <p>Have a project in mind or questions about our services & partner program? Drop us a message.</p>
        </div>

        <div style="max-width: 780px; margin: 0 auto;">
            <div class="glass-card reveal-up" style="padding: 2.5rem; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.06);">
                <form action="<?php echo APP_URL; ?>/contact.php" method="POST" class="contact-form-section">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <input type="hidden" name="selected_currency" value="INR">
                    
                    <div class="form-grid-two-col">
                        <div class="floating-group">
                            <input type="text" name="name" id="home_contact_name" class="floating-input" placeholder=" " required>
                            <label for="home_contact_name" class="floating-label">Your Full Name *</label>
                        </div>

                        <div class="floating-group">
                            <input type="email" name="email" id="home_contact_email" class="floating-input" placeholder=" " required>
                            <label for="home_contact_email" class="floating-label">Your Email Address *</label>
                        </div>
                    </div>

                    <div class="form-grid-two-col">
                        <div class="floating-group">
                            <input type="tel" name="phone" id="home_contact_phone" class="floating-input" placeholder=" ">
                            <label for="home_contact_phone" class="floating-label">Phone / WhatsApp Number</label>
                        </div>

                        <div class="floating-group">
                            <select name="subject" id="home_contact_subject" class="floating-input" style="background: transparent; color: #1a1a1a;" required>
                                <option value="" disabled selected></option>
                                <option value="Custom Website Package">Custom Website Package</option>
                                <option value="E-Commerce Web Package">E-Commerce Web Package</option>
                                <option value="AI Chatbot & Voice Agent">AI Chatbot & Voice Agent</option>
                                <option value="Brand Setup Kit">Brand Setup Kit</option>
                                <option value="Partner Program Question">Partner Program Question</option>
                                <option value="General Inquiry">General Inquiry</option>
                            </select>
                            <label for="home_contact_subject" class="floating-label">Service / Subject *</label>
                        </div>
                    </div>

                    <div class="floating-group" style="margin-bottom: 2rem;">
                        <textarea name="message" id="home_contact_message" class="floating-input" rows="4" placeholder=" " required style="resize: vertical;"></textarea>
                        <label for="home_contact_message" class="floating-label">Your Message *</label>
                    </div>

                    <button type="submit" class="sleek-black-btn" style="width: 100%; height: 50px; font-size: 1rem; font-weight: 800; border-radius: 12px; letter-spacing: 0.5px;">
                        Send Message ➔
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- 🗺️ EMBEDDED GOOGLE MAP SECTION (Above Footer) -->
<section style="padding: 0 0 5rem 0;">
    <div class="container">
        <div class="section-title reveal-up" style="margin-bottom: 2rem;">
            <h2>Our Global Headquarters</h2>
            <p>Visiting our engineering office or reaching out directly</p>
        </div>

        <div class="reveal-up" style="border-radius: 24px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 1px solid var(--border-color);">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3559.882194605929!2d80.94248437522197!3d26.843657776688264!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bfd08c8e19e0b%3A0xb35b4369e8b7a66f!2sLucknow%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                width="100%" 
                height="420" 
                style="border:0; display: block;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="Digitaload Location Map">
            </iframe>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
