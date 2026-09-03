<?php
define('PAGE_TITLE', 'Partner Program | Earn Fixed 20-35% Per Sale');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/insforge.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/notification.php';
require_once __DIR__ . '/includes/sheet_logger.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? 'Partner@123';
    $phone = sanitize($_POST['phone'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $linkedin_url = sanitize($_POST['linkedin_url'] ?? '');
    $sales_channel = sanitize($_POST['sales_channel'] ?? '');

    $owns_business = sanitize($_POST['owns_business'] ?? 'No');
    $business_niche = sanitize($_POST['business_niche'] ?? '');
    $monthly_reach = sanitize($_POST['monthly_reach'] ?? '0-5');
    $reason_to_join = sanitize($_POST['reason_to_join'] ?? '');

    $pan_number = sanitize($_POST['pan_number'] ?? '');
    $bank_acc_number = sanitize($_POST['bank_acc_number'] ?? '');
    $bank_ifsc = sanitize($_POST['bank_ifsc'] ?? '');
    $account_holder_name = sanitize($_POST['account_holder_name'] ?? '');

    // Check existing email
    $existingUsers = insforge()->select('users', ['email' => $email]);
    if (!empty($existingUsers)) {
        $message = "An account with email '$email' already exists. Please login instead.";
    } else {
        $userId = generateUuidV4();
        $userRecord = [
            'id' => $userId,
            'insforge_auth_id' => 'auth-' . generateUuidV4(),
            'role' => 'partner',
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'phone' => $phone,
            'profile_image_url' => '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        insforge()->insert('users', [$userRecord]);
        logToSheet('Users', [date('Y-m-d H:i:s'), $userId, $name, $email, 'partner', 'email', 'Y', date('Y-m-d H:i:s')]);

        // Encrypt sensitive payout data securely
        $partnerRecord = [
            'id'                  => generateUuidV4(),
            'user_id'             => $userId,
            'city'                => $city,
            'state'               => $state,
            'pan_number'          => encryptData($pan_number),
            'bank_account_number' => encryptData($bank_acc_number),
            'bank_ifsc'           => strtoupper($bank_ifsc),
            'bank_account_name'   => $account_holder_name,
            'badge_tier'          => 'bronze',
            'is_approved'         => false,
            'bio'                 => "Business: $owns_business | Niche: $business_niche | Reach: $monthly_reach | Channel: $sales_channel | LinkedIn: $linkedin_url | Reason: " . substr($reason_to_join, 0, 150),
            'created_at'          => date('Y-m-d H:i:s')
        ];
        insforge()->insert('partners', [$partnerRecord]);
        logToSheet('Partner_Applications', [date('Y-m-d H:i:s'), $name, $email, $phone, $city, $business_niche, $reason_to_join, 'pending']);

        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => 'partner',
            'status' => 'pending'
        ];

        $success = true;
        NotificationSystem::sendAdminAlert("New Fixed Per-Sale Partner Application: $name ($email)");
    }
}
?>

<!-- 🚀 2. HERO SECTION (Above the Fold) -->
<section style="padding: 4.5rem 0 3rem 0; text-align: center;">
    <div class="container">
        <span class="badge-sticker badge-sales-god" style="margin-bottom: 1.2rem;">FIXED PER-SALE COMMISSION MODEL</span>
        <h1 style="font-size: 2.8rem; font-weight: 800; color: var(--text-color); margin-bottom: 1rem; line-height: 1.25;">
            Become a Digitaload Partner.<br>Earn Fixed, High-Ticket Commissions.
        </h1>
        <p style="color: var(--text-muted); max-width: 780px; margin: 0 auto 1.5rem auto; font-size: 1.15rem; line-height: 1.6;">
            No recurring targets. No monthly chasing. Bring a client, close the deal, and keep up to 35% of the profit instantly per project.
        </p>
    </div>
</section>

<!-- ⚙️ 3. "HOW IT WORKS" SECTION (3-Step Horizontal Timeline) -->
<section style="padding: 4rem 0; background: rgba(255,255,255,0.7); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-title">
            <h2>How The Fixed Per-Sale Model Works</h2>
            <p>Simple 3-step transparent system with instant profit retention</p>
        </div>

        <div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            
            <!-- Step 1 -->
            <div class="glass-card" style="text-align: left;">
                <div style="font-size: 2rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.5rem;">01</div>
                <h3 style="margin-bottom: 0.8rem; color: var(--text-color);">Apply & Get Approved</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">
                    Fill out our detailed application below. Once verified by our team, you get instant access to your personalized Partner Dashboard and discounted service rates.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="glass-card" style="text-align: left; border: 2px solid var(--secondary-accent);">
                <div style="font-size: 2rem; font-weight: 800; color: var(--secondary-accent); margin-bottom: 0.5rem;">02</div>
                <h3 style="margin-bottom: 0.8rem; color: var(--text-color);">Pitch & Close The Client</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">
                    You find businesses that need websites, AI, or brand setup. Pitch our premium services at standard public prices. You handle the direct sale.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="glass-card" style="text-align: left; border: 2px solid var(--primary-accent);">
                <div style="font-size: 2rem; font-weight: 800; color: #27ae60; margin-bottom: 0.5rem;">03</div>
                <h3 style="margin-bottom: 0.8rem; color: var(--text-color);">Earn Your Fixed Profit</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">
                    The client pays you directly (outside the website). You pay Digitaload the discounted partner price. The difference is your fixed, instant profit. No waiting for monthly payouts.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- 🤝 4. WHAT WE DO vs. WHAT YOU DO (Clear Division of Labor) -->
<section style="padding: 4.5rem 0;">
    <div class="container">
        <div class="section-title">
            <h2>Clear Division of Labor</h2>
            <p>We handle the complex technical execution so you can focus 100% on closing clients</p>
        </div>

        <div class="grid-container" style="grid-template-columns: 1fr 1fr; gap: 2.5rem;">
            
            <!-- Left Column: What Digitaload Handles -->
            <div class="glass-card" style="background: #FAF9F6; border-left: 4px solid var(--primary-accent);">
                <span class="badge-sticker badge-premium" style="margin-bottom: 1rem;">DIGITALOAD HANDLES (TECHNICAL)</span>
                <h3 style="margin-bottom: 1.2rem; color: var(--text-color);">We Build & Deliver The Solution</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.8rem; color: var(--text-color); font-size: 0.95rem;">
                    <li>✔️ <strong>All Technical Development:</strong> Websites, E-Commerce, and AI Chatbots</li>
                    <li>✔️ <strong>Cloud Infrastructure:</strong> High-speed Hostinger Hosting, SSL & Domain Mapping</li>
                    <li>✔️ <strong>Quality Assurance:</strong> Rigorous testing & sub-second speed optimization</li>
                    <li>✔️ <strong>Client Delivery:</strong> Complete project deployment & handover</li>
                    <li>✔️ <strong>Ongoing Technical Support:</strong> Direct client assistance post-delivery</li>
                </ul>
            </div>

            <!-- Right Column: What You Handle -->
            <div class="glass-card" style="background: #FFFFFF; border-left: 4px solid var(--secondary-accent);">
                <span class="badge-sticker badge-sales-god" style="margin-bottom: 1rem;">YOU HANDLE (BUSINESS & SALES)</span>
                <h3 style="margin-bottom: 1.2rem; color: var(--text-color);">You Connect & Collect Profits</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.8rem; color: var(--text-color); font-size: 0.95rem;">
                    <li>✔️ <strong>Lead Generation & Marketing:</strong> Find business owners needing digital growth</li>
                    <li>✔️ <strong>Client Meetings:</strong> Pitch services & gather project requirements</li>
                    <li>✔️ <strong>Direct Payment Collection:</strong> Collect full payment directly from the client</li>
                    <li>✔️ <strong>Order Registration:</strong> Submit the order details to your dashboard</li>
                    <li>✔️ <strong>Instant Margin Retention:</strong> Keep your fixed 20-35% profit immediately</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- 💰 5. THE EARNING STRUCTURE (Fixed Commission Tiers) -->
<section style="padding: 4.5rem 0; background: rgba(255,255,255,0.7); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-title">
            <h2>The Earning Structure (Fixed Tiers)</h2>
            <p>Your fixed margin percentage increases permanently as your lifetime total closed sales count grows</p>
        </div>

        <div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            
            <div class="glass-card text-center">
                <div style="font-size: 2.2rem; margin-bottom: 0.4rem;">🥉</div>
                <span class="badge-sticker badge-bronze" style="margin-bottom: 0.6rem;">BRONZE PARTNER</span>
                <div style="font-size: 2rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.4rem;">20%</div>
                <p style="font-size: 0.88rem; color: var(--text-muted);">0 to 5 Lifetime Sales<br>e.g. Sell a ₹15k site, keep ₹3,000 profit</p>
            </div>

            <div class="glass-card text-center" style="border: 2px solid var(--secondary-accent);">
                <div style="font-size: 2.2rem; margin-bottom: 0.4rem;">🥈</div>
                <span class="badge-sticker badge-premium" style="margin-bottom: 0.6rem;">SILVER PARTNER</span>
                <div style="font-size: 2rem; font-weight: 800; color: var(--secondary-accent); margin-bottom: 0.4rem;">25%</div>
                <p style="font-size: 0.88rem; color: var(--text-muted);">6 to 15 Lifetime Sales<br>e.g. Sell a ₹15k site, keep ₹3,750 profit</p>
            </div>

            <div class="glass-card text-center">
                <div style="font-size: 2.2rem; margin-bottom: 0.4rem;">💎</div>
                <span class="badge-sticker badge-diamond" style="margin-bottom: 0.6rem;">GOLD PARTNER</span>
                <div style="font-size: 2rem; font-weight: 800; color: #034694; margin-bottom: 0.4rem;">30%</div>
                <p style="font-size: 0.88rem; color: var(--text-muted);">16 to 30 Lifetime Sales<br>e.g. Sell a ₹15k site, keep ₹4,500 profit</p>
            </div>

            <div class="glass-card text-center" style="border: 2px solid var(--primary-accent);">
                <div style="font-size: 2.2rem; margin-bottom: 0.4rem;">👑</div>
                <span class="badge-sticker badge-sales-god" style="margin-bottom: 0.6rem;">SALES GOD</span>
                <div style="font-size: 2rem; font-weight: 800; color: var(--primary-accent); margin-bottom: 0.4rem;">35%</div>
                <p style="font-size: 0.88rem; color: var(--text-muted);">31+ Lifetime Sales<br>e.g. Sell a ₹15k site, keep ₹5,250 profit</p>
            </div>

        </div>

        <div style="text-align: center; background: #FFF8F0; border-left: 4px solid #E8B94A; padding: 1.2rem 1.8rem; border-radius: 8px; max-width: 800px; margin: 0 auto;">
            <strong style="color: var(--primary-accent); font-size: 0.95rem;">📌 Important Note:</strong>
            <span style="color: var(--text-color); font-size: 0.9rem;">
                Remember: This is a fixed margin per sale. If you stop selling, you owe nothing. If you sell, you profit instantly.
            </span>
        </div>
    </div>
</section>

<!-- 🧮 6. INTERACTIVE PARTNER EARNINGS & PROFIT CALCULATOR -->
<section style="padding: 4.5rem 0; background: linear-gradient(135deg, #111111 0%, #1a1a1a 100%); color: #ffffff; position: relative; overflow: hidden;">
    <!-- Background Glow -->
    <div style="position: absolute; top: -50px; right: -50px; width: 300px; height: 300px; background: rgba(217, 119, 87, 0.2); filter: blur(90px); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -50px; left: -50px; width: 300px; height: 300px; background: rgba(39, 174, 96, 0.15); filter: blur(90px); border-radius: 50%;"></div>

    <div class="container" style="position: relative; z-index: 2;">
        <div class="section-title text-center" style="margin-bottom: 3rem;">
            <span class="badge-sticker badge-sales-god" style="background: rgba(217,119,87,0.2); color: #FF8C68; border: 1px solid rgba(217,119,87,0.4); margin-bottom: 1rem;">EARNINGS SIMULATOR</span>
            <h2 style="color: #ffffff; font-size: 2.2rem; font-weight: 800;">Calculate Your Potential Monthly Earnings</h2>
            <p style="color: #a0a0a0; max-width: 650px; margin: 0.5rem auto 0 auto;">Select package type and monthly deal volume to calculate your instant profit payout</p>
        </div>

        <div class="grid-container" style="grid-template-columns: 1fr 1fr; gap: 2.5rem; max-width: 980px; margin: 0 auto; align-items: center;">
            
            <!-- Controls Card -->
            <div style="background: rgba(255,255,255,0.05); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); border-radius: 24px; padding: 2.2rem;">
                
                <!-- Package Select -->
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-size: 0.85rem; font-weight: 700; color: #dddddd; margin-bottom: 0.6rem; text-transform: uppercase; letter-spacing: 0.5px;">1. Select Average Package Sold</label>
                    <select id="calcPackage" onchange="calculateEarnings()" style="width: 100%; padding: 0.85rem 1rem; background: #222222; color: #ffffff; border: 1px solid rgba(255,255,255,0.2); border-radius: 12px; font-size: 1rem; cursor: pointer; outline: none;">
                        <option value="15000">Starter Web App — ₹15,000 / $180</option>
                        <option value="25000" selected>Business Suite — ₹25,000 / $300</option>
                        <option value="50000">Enterprise AI & Web App — ₹50,000 / $600</option>
                        <option value="100000">Custom Corporate Software — ₹1,00,000 / $1,200</option>
                    </select>
                </div>

                <!-- Deal Volume Range Slider -->
                <div style="margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #dddddd; text-transform: uppercase; letter-spacing: 0.5px;">2. Deals Closed Per Month</label>
                        <span id="calcDealsValue" style="font-size: 1.2rem; font-weight: 800; color: var(--primary-accent); background: rgba(217, 119, 87, 0.2); padding: 0.2rem 0.8rem; border-radius: 20px;">4 Deals</span>
                    </div>
                    <input type="range" id="calcDeals" min="1" max="25" value="4" oninput="calculateEarnings()" style="width: 100%; accent-color: var(--primary-accent); cursor: pointer; height: 8px; border-radius: 5px;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.75rem; color: #777777; margin-top: 0.5rem;">
                        <span>1 Deal</span>
                        <span>10 Deals</span>
                        <span>25+ Deals</span>
                    </div>
                </div>

                <!-- Current Tier Badge Info -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: 1rem; margin-top: 1.8rem; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <div style="font-size: 0.75rem; color: #888888; text-transform: uppercase;">Applicable Tier</div>
                        <div id="calcTierName" style="font-size: 1.05rem; font-weight: 800; color: #ffffff;">Silver Partner (25%)</div>
                    </div>
                    <div id="calcTierIcon" style="font-size: 2rem;">🥈</div>
                </div>

            </div>

            <!-- Output Earnings Card -->
            <div style="background: linear-gradient(135deg, rgba(217, 119, 87, 0.15) 0%, rgba(39, 174, 96, 0.15) 100%); border: 1.5px solid rgba(217, 119, 87, 0.4); border-radius: 24px; padding: 2.5rem; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
                
                <div style="font-size: 0.85rem; color: #cccccc; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; font-weight: 700;">YOUR ESTIMATED MONTHLY PROFIT</div>
                
                <div id="calcMonthlyINR" style="font-size: 2.8rem; font-weight: 900; color: #27ae60; margin-bottom: 0.2rem; text-shadow: 0 0 20px rgba(39,174,96,0.4); font-family: monospace;">
                    ₹25,000
                </div>
                <div id="calcMonthlyUSD" style="font-size: 1.1rem; color: #aaaaaa; margin-bottom: 1.8rem; font-weight: 600;">
                    (~ $300 USD / Month)
                </div>

                <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; margin-bottom: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <div style="font-size: 0.75rem; color: #aaaaaa; text-transform: uppercase;">Annual Earnings</div>
                        <div id="calcAnnualINR" style="font-size: 1.25rem; font-weight: 800; color: #ffffff;">₹3,00,000</div>
                    </div>
                    <div>
                        <div style="font-size: 0.75rem; color: #aaaaaa; text-transform: uppercase;">Per Deal Profit</div>
                        <div id="calcPerDealINR" style="font-size: 1.25rem; font-weight: 800; color: #FF8C68;">₹6,250</div>
                    </div>
                </div>

                <a href="<?php echo APP_URL; ?>/partner-application.php" class="btn btn-primary" style="width: 100%; padding: 0.95rem; font-size: 1.05rem; box-shadow: 0 10px 30px rgba(217, 119, 87, 0.4);">
                    Claim This Profit — Apply Now 🚀
                </a>

            </div>

        </div>
    </div>
</section>

<!-- 🚀 7. CALL TO ACTION BANNER (Redirects to Partner Application) -->
<section style="padding: 4.5rem 0; text-align: center;">
    <div class="container">
        <div class="glass-card" style="max-width: 850px; margin: 0 auto; padding: 3.5rem 2.5rem; border-radius: 28px; background: linear-gradient(135deg, #ffffff 0%, #FAF9F6 100%); border: 2px solid var(--primary-accent); box-shadow: 0 20px 50px rgba(217,119,87,0.12);">
            <span class="badge-sticker badge-sales-god" style="margin-bottom: 1.2rem;">JOIN 150+ ACTIVE PARTNERS</span>
            <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--text-color); margin-bottom: 1rem;">
                Ready to Become a Digitaload Partner?
            </h2>
            <p style="color: var(--text-muted); max-width: 620px; margin: 0 auto 2.2rem auto; font-size: 1.05rem; line-height: 1.6;">
                Complete the 3-step application form to claim your partner discount rates and start earning direct profit on every project you bring.
            </p>
            <a href="<?php echo APP_URL; ?>/partner-application.php" class="btn btn-primary" style="padding: 1rem 2.8rem; font-size: 1.1rem; box-shadow: 0 10px 30px rgba(217, 119, 87, 0.35);">
                Complete Partner Application ➔
            </a>
        </div>
    </div>
</section>

<!-- ❓ 7. EXTENSIVE FAQ SECTION (Wrapped in FAQPage Schema) -->
<section style="padding: 4.5rem 0; background: rgba(255,255,255,0.7); border-top: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-title">
            <h2>Partner Program FAQs</h2>
            <p>Everything you need to know about our fixed per-sale profit model</p>
        </div>

        <div class="accordion" style="max-width: 850px; margin: 0 auto;">
            
            <div class="accordion-item open">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    1. Is this a recurring commission model? Will I get paid every month?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    <strong>No. This is a fixed, per-sale profit model.</strong> Just like a car dealer or real estate agent, you earn a fixed percentage of profit on every single deal you close. You bring a project, you take your margin immediately. There are no monthly recurring targets.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    2. Do I need to know coding or web development?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    <strong>Absolutely not.</strong> Digitaload handles 100% of the technical work (design, coding, hosting, SSL, and server deployment). Your only job is to talk to clients, understand their requirements, and close the sale.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    3. How do I get paid? Do you deduct TDS?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    The client pays you directly via UPI, Bank Transfer, or Cash. You then pay Digitaload the discounted partner price. Since you keep the difference upfront, there is no "payout" from our side to wait for. (Note: For tax purposes, your invoice will be raised at the discounted price).
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    4. What if the client asks for a refund?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    If a project is refunded as per our official terms of service, the partner is liable to return their earned commission for that specific project.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    5. Can I list the services at a higher price than the website?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    <strong>Yes.</strong> The prices on the website are MRP (Maximum Retail Price). As a partner, you have full freedom to sell at MRP or negotiate a custom higher price for complex client requirements. Your fixed percentage will be calculated based on the final closed price.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    6. Is there a target I have to meet every month?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    <strong>No. There are zero targets.</strong> You can sell 1 project a year or 10 projects a month. However, your commission percentage increases permanently as your lifetime total sales cross the Bronze, Silver, Gold, and Sales God thresholds.
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion(this)">
                    7. Who handles client support after delivery?
                    <span class="accordion-icon">▼</span>
                </div>
                <div class="accordion-body">
                    Digitaload provides technical support directly to the client. You do not need to handle technical queries, freeing up your time to find new clients and close more deals.
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 📱 STICKY MOBILE APPLY NOW BUTTON -->
<div id="stickyMobileApply" style="display: none; position: fixed; bottom: 80px; left: 1.5rem; right: 1.5rem; z-index: 9990;">
    <a href="<?php echo APP_URL; ?>/partner-application.php" class="btn btn-primary" style="width: 100%; padding: 0.85rem; box-shadow: 0 8px 25px rgba(217, 119, 87, 0.4); text-transform: uppercase; font-weight: 800;">Apply Now - Start Earning 🚀</a>
</div>

<!-- 🎨 1. SCHEMA MARKUP (FAQPage JSON-LD for Google SEO) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Is this a recurring commission model? Will I get paid every month?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. This is a fixed, per-sale profit model. You earn a fixed percentage of profit on every single deal you close. You bring a project, you take your margin immediately."
      }
    },
    {
      "@type": "Question",
      "name": "Do I need to know coding or web development?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Absolutely not. Digitaload handles 100% of technical work (design, coding, hosting, SSL). Your job is to talk to clients and close the sale."
      }
    },
    {
      "@type": "Question",
      "name": "How do I get paid? Do you deduct TDS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "The client pays you directly via UPI, Bank Transfer, or Cash. You then pay Digitaload the discounted partner price, keeping the difference upfront."
      }
    },
    {
      "@type": "Question",
      "name": "What if the client asks for a refund?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "If a project is refunded as per terms, the partner is liable to return their earned commission for that specific project."
      }
    },
    {
      "@type": "Question",
      "name": "Can I list the services at a higher price than the website?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Prices on the website are MRP. You have the freedom to sell at MRP or negotiate a custom higher price for complex requirements."
      }
    },
    {
      "@type": "Question",
      "name": "Is there a target I have to meet every month?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. There are zero targets. Your commission percentage increases permanently as your lifetime total sales cross tier thresholds."
      }
    },
    {
      "@type": "Question",
      "name": "Who handles client support after delivery?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Digitaload provides technical support directly to the client after delivery."
      }
    }
  ]
}
</script>

<script>
function calculateEarnings() {
    const pkgSelect = document.getElementById('calcPackage');
    const dealsInput = document.getElementById('calcDeals');
    if (!pkgSelect || !dealsInput) return;

    const pkgPrice = parseFloat(pkgSelect.value);
    const deals = parseInt(dealsInput.value);
    
    document.getElementById('calcDealsValue').innerText = deals + (deals === 1 ? ' Deal' : ' Deals');
    
    // Tier calculation based on monthly deals
    let rate = 0.20;
    let tierName = 'Bronze Partner (20%)';
    let tierIcon = '🥉';
    
    if (deals >= 16) {
        rate = 0.35;
        tierName = 'Sales God (35%)';
        tierIcon = '👑';
    } else if (deals >= 8) {
        rate = 0.30;
        tierName = 'Gold Partner (30%)';
        tierIcon = '💎';
    } else if (deals >= 4) {
        rate = 0.25;
        tierName = 'Silver Partner (25%)';
        tierIcon = '🥈';
    }
    
    document.getElementById('calcTierName').innerText = tierName;
    document.getElementById('calcTierIcon').innerText = tierIcon;
    
    const perDealProfit = pkgPrice * rate;
    const monthlyProfitINR = perDealProfit * deals;
    const monthlyProfitUSD = Math.round(monthlyProfitINR / 83);
    const annualProfitINR = monthlyProfitINR * 12;
    
    document.getElementById('calcMonthlyINR').innerText = '₹' + monthlyProfitINR.toLocaleString('en-IN');
    document.getElementById('calcMonthlyUSD').innerText = '(~ $' + monthlyProfitUSD.toLocaleString('en-US') + ' USD / Month)';
    document.getElementById('calcPerDealINR').innerText = '₹' + Math.round(perDealProfit).toLocaleString('en-IN');
    document.getElementById('calcAnnualINR').innerText = '₹' + annualProfitINR.toLocaleString('en-IN');
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('calcPackage')) {
        calculateEarnings();
    }
});

// Sticky Mobile Apply Button scroll logic
window.addEventListener('scroll', function() {
    if (window.innerWidth <= 768) {
        const stickyBtn = document.getElementById('stickyMobileApply');
        const heroHeight = 400;
        if (stickyBtn) {
            if (window.scrollY > heroHeight) {
                stickyBtn.style.display = 'block';
            } else {
                stickyBtn.style.display = 'none';
            }
        }
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
