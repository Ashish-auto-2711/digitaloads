<?php
define('PAGE_TITLE', 'About Us - The Agency Behind Your Digital Growth');
require_once __DIR__ . '/includes/header.php';
?>

<!-- 👤 SECTION 1: FOUNDER & VISION HERO LAYOUT -->
<section style="padding: 4.5rem 0; background: rgba(255,255,255,0.7); border-bottom: 1px solid var(--border-color);" class="about-founder-section">
    <div class="container">
        <div class="grid-container" style="grid-template-columns: 340px 1fr; gap: 3.5rem; align-items: center;">
            
            <!-- Left: Circular Founder Image Frame -->
            <div style="text-align: center;">
                <img src="https://i.ibb.co/4ZXf8HPQ/5.jpg" alt="Ashish Kumar - Founder & CEO" class="founder-image profile-circle-img" style="width: 220px !important; height: 220px !important; border-radius: 50% !important; -webkit-border-radius: 50% !important; object-fit: cover !important; aspect-ratio: 1 / 1 !important; border: 4px solid var(--secondary-accent) !important; box-shadow: 0 10px 30px rgba(217,119,87,0.25) !important; margin: 0 auto !important; display: block !important;">
            </div>

            <!-- Right: Bio & Direct Connect UI -->
            <div>
                <span class="badge-sticker badge-sales-god" style="margin-bottom: 0.8rem;">FOUNDER & CEO • B.TECH IN AI/ML</span>
                <h2 style="font-size: 2.5rem; font-weight: 800; color: #1a1a1a; margin-bottom: 0.3rem;">
                    Ashish Kumar
                </h2>
                <div style="font-size: 0.95rem; font-weight: 700; color: var(--primary-accent); margin-bottom: 1rem;">B.Tech in Artificial Intelligence & Machine Learning</div>
                <p style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.7; margin-bottom: 1.5rem;">
                    With a background in B.Tech AI/ML and a vision to democratize digital growth, Ashish Kumar founded Digitaload to bridge the gap between cutting-edge technology and everyday businesses. By eliminating heavy framework bloatware and pairing high-speed AI engineering with a transparent per-sale partner model, Digitaload delivers high-converting digital assets at unmatched speed.
                </p>

                <!-- Direct Connect UI -->
                <div style="background: #FFF8F0; border-left: 4px solid var(--primary-accent); padding: 1.2rem 1.5rem; border-radius: 10px; display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.95rem;">
                    <div>💬 <strong>Direct WhatsApp:</strong> <a href="https://wa.me/919695144087?text=Hello%20Ashish" target="_blank" style="color: var(--primary-accent); font-weight: 700;">+91 9695144087</a></div>
                    <div>🕒 <strong>Working Hours:</strong> Mon - Sat, 10:00 AM - 7:00 PM (IST)</div>
                    <div>✉️ <strong>Official Email:</strong> <a href="mailto:info@digitaload.in" style="color: var(--text-color); font-weight: 600;">info@digitaload.in</a></div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php
// Fetch approved partners sorted by total sales descending
$approvedPartners = insforge()->select('partners', ['is_approved' => true]);
// Also pull partner user records for names
$partnerUsers = [];
foreach ($approvedPartners as $p) {
    if (!empty($p['user_id'])) {
        $pu = insforge()->select('users', ['id' => $p['user_id']]);
        if (!empty($pu[0])) $partnerUsers[$p['user_id']] = $pu[0];
    }
}
// Sort by total_approved_clients descending
usort($approvedPartners, fn($a,$b) => ($b['total_approved_clients']??0) - ($a['total_approved_clients']??0));

function getBadgeForCount($count) {
    if ($count >= 30) return ['name'=>'Platinum','icon'=>'💎','color'=>'#6f42c1','bg'=>'#ede9fe'];
    if ($count >= 15) return ['name'=>'Gold','icon'=>'🥇','color'=>'#d97706','bg'=>'#fef3c7'];
    if ($count >= 5)  return ['name'=>'Silver','icon'=>'🥈','color'=>'#6b7280','bg'=>'#f3f4f6'];
    return ['name'=>'Bronze','icon'=>'🥉','color'=>'#92400e','bg'=>'#fef3c7'];
}
?>

<!-- ✅ SECTION 2: WHY GET APPROVED AS A PARTNER -->
<section style="padding: 4.5rem 0; background: linear-gradient(180deg, #fff 0%, #F4F3EF 100%);">
    <div class="container">
        <div class="section-title">
            <h2>Why Become a Digitaload Partner?</h2>
            <p>Join India's fastest-growing digital agency partner program — earn 20–35% commission on every verified sale</p>
        </div>

        <!-- Why Partner Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.4rem; margin-bottom: 3.5rem;">
            <div style="background: #fff; border-radius: 18px; border: 1px solid #eee; padding: 1.6rem 1.4rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                <div style="font-size: 2rem; margin-bottom: 0.7rem;">💰</div>
                <h4 style="font-size: 1rem; font-weight: 800; color: #1a1a1a; margin: 0 0 0.4rem 0;">20–35% Commission</h4>
                <p style="font-size: 0.88rem; color: #888; line-height: 1.6; margin: 0;">Earn among the highest agency commissions in India — per verified client sale.</p>
            </div>
            <div style="background: #fff; border-radius: 18px; border: 1px solid #eee; padding: 1.6rem 1.4rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                <div style="font-size: 2rem; margin-bottom: 0.7rem;">📊</div>
                <h4 style="font-size: 1rem; font-weight: 800; color: #1a1a1a; margin: 0 0 0.4rem 0;">Real-Time Dashboard</h4>
                <p style="font-size: 0.88rem; color: #888; line-height: 1.6; margin: 0;">Track all your client leads, orders, and payout status from a dedicated partner portal.</p>
            </div>
            <div style="background: #fff; border-radius: 18px; border: 1px solid #eee; padding: 1.6rem 1.4rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                <div style="font-size: 2rem; margin-bottom: 0.7rem;">🏆</div>
                <h4 style="font-size: 1rem; font-weight: 800; color: #1a1a1a; margin: 0 0 0.4rem 0;">Tier Badge System</h4>
                <p style="font-size: 0.88rem; color: #888; line-height: 1.6; margin: 0;">Progress from Bronze → Silver → Gold → Platinum as you close more deals. Higher tier = higher commission.</p>
            </div>
            <div style="background: #fff; border-radius: 18px; border: 1px solid #eee; padding: 1.6rem 1.4rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                <div style="font-size: 2rem; margin-bottom: 0.7rem;">📚</div>
                <h4 style="font-size: 1rem; font-weight: 800; color: #1a1a1a; margin: 0 0 0.4rem 0;">Free Sales Training</h4>
                <p style="font-size: 0.88rem; color: #888; line-height: 1.6; margin: 0;">Access cold call scripts, objection handling playbooks, and expert sales guides in the Partner Learning Hub.</p>
            </div>
            <div style="background: #fff; border-radius: 18px; border: 1px solid #eee; padding: 1.6rem 1.4rem; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
                <div style="font-size: 2rem; margin-bottom: 0.7rem;">⚡</div>
                <h4 style="font-size: 1rem; font-weight: 800; color: #1a1a1a; margin: 0 0 0.4rem 0;">5-Day Delivery</h4>
                <p style="font-size: 0.88rem; color: #888; line-height: 1.6; margin: 0;">Offer clients industry-leading turnaround. Our zero-framework builds go live in 5 days flat.</p>
            </div>
            <div style="background: linear-gradient(135deg, #1E1E1E 0%, #2c2c2c 100%); border-radius: 18px; padding: 1.6rem 1.4rem; box-shadow: 0 4px 20px rgba(0,0,0,0.15); display: flex; flex-direction: column; justify-content: center;">
                <div style="font-size: 1.8rem; margin-bottom: 0.7rem;">🚀</div>
                <h4 style="font-size: 1rem; font-weight: 800; color: #fff; margin: 0 0 0.6rem 0;">Ready to Partner?</h4>
                <p style="font-size: 0.85rem; color: rgba(255,255,255,0.7); line-height: 1.5; margin: 0 0 1rem 0;">Join 100+ approved partners already earning passive income.</p>
                <a href="<?php echo APP_URL; ?>/partner-application.php" style="display: inline-block; background: var(--secondary-accent); color: #1E1E1E; padding: 0.65rem 1.2rem; border-radius: 10px; font-weight: 800; font-size: 0.85rem; text-decoration: none;">Apply Now →</a>
            </div>
        </div>

        <!-- Approved Partners Showcase (sorted by sales) -->
        <?php if (!empty($approvedPartners)): ?>
        <div>
            <div style="text-align: center; margin-bottom: 2rem;">
                <h3 style="font-size: 1.4rem; font-weight: 900; color: #1a1a1a; margin: 0 0 0.4rem 0;">🏅 Our Top Verified Partners</h3>
                <p style="color: #888; font-size: 0.9rem; margin: 0;">Real partners, real verified sales — sorted by performance</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.2rem;">
                <?php foreach ($approvedPartners as $idx => $p):
                    $pu       = $partnerUsers[$p['user_id'] ?? ''] ?? [];
                    $pName    = htmlspecialchars($p['display_name'] ?? $pu['name'] ?? 'Partner');
                    $pBio     = htmlspecialchars($p['bio'] ?? 'Digitaload Approved Agency Partner earning commissions on client sales.');
                    $pSales   = intval($p['total_approved_clients'] ?? 0);
                    $pComm    = number_format($p['commission_percentage'] ?? 20, 0);
                    $pBadge   = getBadgeForCount($pSales);
                    $avatarUrl = !empty($p['profile_picture']) ? $p['profile_picture'] : (!empty($pu['profile_image_url']) ? $pu['profile_image_url'] : (!empty($p['avatar']) ? $p['avatar'] : (!empty($pu['avatar_url']) ? $pu['avatar_url'] : (!empty($pu['profile_image']) ? $pu['profile_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($pName) . '&background=034694&color=ffffff&bold=true&size=128'))));
                    // Clean hardcoded localhost URLs to production domain
                    $avatarUrl = str_replace(['http://localhost/digitalroad', 'http://localhost:3000'], APP_URL, $avatarUrl);
                ?>
                <div style="background: #fff; border-radius: 18px; border: 1px solid #eee; padding: 1.5rem; box-shadow: 0 3px 16px rgba(0,0,0,0.04); transition: transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 16px rgba(0,0,0,0.04)';">
                    <?php if ($idx === 0): ?>
                    <div style="position: absolute; top: 12px; right: 12px; background: #fef3c7; color: #92400e; font-size: 0.65rem; font-weight: 800; padding: 2px 8px; border-radius: 20px;">#1 TOP PARTNER</div>
                    <?php endif; ?>
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="<?php echo $pName; ?>" class="profile-circle-img" style="width: 54px; height: 54px; border-radius: 50% !important; object-fit: cover !important; border: 2.5px solid <?php echo $pBadge['color']; ?>; flex-shrink: 0; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                        <div>
                            <div style="font-weight: 800; font-size: 1rem; color: #1a1a1a; margin-bottom: 0.2rem;"><?php echo $pName; ?></div>
                            <span style="background: <?php echo $pBadge['bg']; ?>; color: <?php echo $pBadge['color']; ?>; font-size: 0.65rem; font-weight: 800; padding: 2px 8px; border-radius: 20px;">
                                <?php echo $pBadge['icon']; ?> <?php echo $pBadge['name']; ?> PARTNER
                            </span>
                        </div>
                    </div>
                    <p style="font-size: 0.84rem; color: #666; line-height: 1.55; margin: 0 0 1rem 0; min-height: 48px;"><?php echo $pBio; ?></p>
                    <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                        <div style="background: #f0fdf4; border-radius: 8px; padding: 0.4rem 0.8rem; text-align: center; flex: 1;">
                            <div style="font-size: 1.1rem; font-weight: 900; color: #15803d;"><?php echo $pSales; ?></div>
                            <div style="font-size: 0.65rem; color: #888; font-weight: 700;">VERIFIED SALES</div>
                        </div>
                        <div style="background: #fefce8; border-radius: 8px; padding: 0.4rem 0.8rem; text-align: center; flex: 1;">
                            <div style="font-size: 1.1rem; font-weight: 900; color: #d97706;"><?php echo $pComm; ?>%</div>
                            <div style="font-size: 0.65rem; color: #888; font-weight: 700;">COMMISSION</div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="<?php echo APP_URL; ?>/partner-application.php" class="btn btn-primary" style="font-weight: 800; padding: 0.85rem 2rem;">
                    🤝 Apply to Become a Partner →
                </a>
            </div>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 2rem; color: #888;">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🚀</div>
            <p style="font-size: 0.9rem;">Be among the first approved partners!</p>
            <a href="<?php echo APP_URL; ?>/partner-application.php" class="btn btn-primary" style="font-weight: 800;">Apply Now →</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
// (carousel script removed - replaced with partner grid)
</script>


<!-- 💡 SECTION 3: OUR VALUES (BENTO GRID) -->
<section style="padding: 4.5rem 0; background: rgba(255,255,255,0.7); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-title">
            <h2>Our Core Values</h2>
            <p>Non-negotiable standards that drive every line of code we write</p>
        </div>

        <div class="grid-container" style="grid-template-columns: 1fr 1fr; gap: 1.8rem;">
            
            <div class="glass-card" style="background: #FAF9F6; border-left: 4px solid var(--primary-accent);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔍</div>
                <h3 style="color: #1a1a1a; margin-bottom: 0.5rem;">1. Absolute Transparency</h3>
                <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.6;">
                    No hidden retainer fees, zero unexpected invoices. Every pricing tier is listed publicly with complete deliverables.
                </p>
            </div>

            <div class="glass-card" style="background: #FFF8F0; border-left: 4px solid var(--secondary-accent);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">⚡</div>
                <h3 style="color: #1a1a1a; margin-bottom: 0.5rem;">2. 5-Day Speed Guarantee</h3>
                <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.6;">
                    We build without third-party framework bloatware to guarantee sub-second page load speeds and rapid 5-day project delivery.
                </p>
            </div>

            <div class="glass-card" style="background: #FFFFFF; border-left: 4px solid var(--secondary-accent);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">💎</div>
                <h3 style="color: #1a1a1a; margin-bottom: 0.5rem;">3. Premium Code Standards</h3>
                <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.6;">
                    Every asset is engineered using Vanilla CSS and Vanilla JS for 100% Hostinger SSD compatibility and top Google PageSpeed ratings.
                </p>
            </div>

            <div class="glass-card" style="background: #F4F3EF; border-left: 4px solid var(--primary-accent);">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">💬</div>
                <h3 style="color: #1a1a1a; margin-bottom: 0.5rem;">4. 24/7 Dedicated Support</h3>
                <p style="color: var(--text-muted); font-size: 0.92rem; line-height: 1.6;">
                    Direct access to our technical team via WhatsApp for post-delivery maintenance, updates, and assistance.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- 📍 SECTION 4: OFFICE LOCATION -->
<section style="padding: 4.5rem 0;">
    <div class="container">
        <div class="section-title">
            <h2>Our Virtual & Physical Presence</h2>
            <p>Our headquarters and digital operations center</p>
        </div>

        <div class="about-map-section" style="border-radius: 16px; overflow: hidden; box-shadow: var(--card-shadow); border: 1px solid var(--border-color); margin-bottom: 2rem;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3559.877085731766!2d80.946165975437!3d26.843855276688756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bfd0826620583%3A0xb366b5952d79d343!2sHazratganj%2C%20Lucknow%2C%20Uttar%20Pradesh%20226001!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" width="100%" height="380" style="border:0; filter: grayscale(100%) contrast(1.1);" allowfullscreen="" loading="lazy"></iframe>
        </div>

        <div class="glass-card text-center" style="max-width: 600px; margin: 0 auto;">
            <h4 style="font-size: 1.1rem; color: #1a1a1a; margin-bottom: 0.4rem;">Digitaload Headquarters</h4>
            <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;">
                Hazratganj, Lucknow, Uttar Pradesh 226001, India<br>
                <strong>Email:</strong> info@digitaload.in | <strong>Phone:</strong> +91 9695144087
            </p>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
