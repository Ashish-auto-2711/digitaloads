<?php
define('PAGE_TITLE', 'Our Team & Certified Partners');
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/config.php';

// Fetch approved partners from database if db connection exists
$partners = [];
try {
    if (isset($pdo) && $pdo) {
        $stmt = $pdo->prepare("SELECT p.*, u.name, u.profile_image_url FROM partners p LEFT JOIN users u ON p.user_id = u.id WHERE p.is_approved = 1 ORDER BY p.total_sales DESC");
        $stmt->execute();
        $partners = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    // Fallback gracefully
}

// Fallback showcase partners if database query returns empty or not set
if (empty($partners)) {
    $partners = [
        [
            'name' => 'Vikram Malhotra',
            'city' => 'Delhi',
            'state' => 'DL',
            'badge_tier' => 'sales_god',
            'agency_name' => 'Apex Digital Solutions',
            'profile_image_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80'
        ],
        [
            'name' => 'Sneha Kapoor',
            'city' => 'Mumbai',
            'state' => 'MH',
            'badge_tier' => 'diamond',
            'agency_name' => 'Vibe Growth Lab',
            'profile_image_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80'
        ],
        [
            'name' => 'Rohan Varma',
            'city' => 'Bengaluru',
            'state' => 'KA',
            'badge_tier' => 'diamond',
            'agency_name' => 'Nexus Scale Inc.',
            'profile_image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80'
        ],
        [
            'name' => 'Ananya Roy',
            'city' => 'Kolkata',
            'state' => 'WB',
            'badge_tier' => 'premium',
            'agency_name' => 'Zenith Tech',
            'profile_image_url' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=300&q=80'
        ],
        [
            'name' => 'Karan Singhania',
            'city' => 'Pune',
            'state' => 'MH',
            'badge_tier' => 'premium',
            'agency_name' => 'Singhania Media',
            'profile_image_url' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=300&q=80'
        ],
        [
            'name' => 'Priya Nair',
            'city' => 'Kochi',
            'state' => 'KL',
            'badge_tier' => 'bronze',
            'agency_name' => 'Coastal Creatives',
            'profile_image_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80'
        ]
    ];
}
?>

<!-- 🌟 HERO HEADER -->
<section style="padding: 4rem 0 2rem 0; text-align: center;">
    <div class="container">
        <span class="badge-sticker badge-premium" style="margin-bottom: 1rem;">ELITE NETWORK</span>
        <h1 style="font-size: 2.8rem; font-weight: 800; color: #1a1a1a; margin-bottom: 0.8rem; line-height: 1.25;">
            Our Leadership & Partner Gallery
        </h1>
        <p style="color: var(--text-muted); max-width: 650px; margin: 0 auto; font-size: 1.05rem;">
            Meet the visionaries, engineers, and certified growth partners expanding the Digitaload ecosystem across India.
        </p>
    </div>
</section>

<!-- 👑 1. FOUNDER SECTION (Top, Centered, Isolated) -->
<section style="padding: 2.5rem 0 3rem 0;">
    <div class="container" style="text-align: center;">
        <div style="max-width: 650px; margin: 0 auto; background: #FFFFFF; border-radius: 24px; padding: 2.5rem 2rem; border: 1px solid var(--border-color); box-shadow: 0 12px 40px rgba(0,0,0,0.06);">
            <img src="https://i.ibb.co/4ZXf8HPQ/5.jpg" alt="Ashish Kumar - Founder & CEO" style="width: 220px; height: 220px; border-radius: 50%; object-fit: cover; border: 4px solid var(--secondary-accent); box-shadow: 0 10px 30px rgba(217,119,87,0.25); margin: 0 auto 1.2rem auto; display: block;">
            
            <span class="badge-sticker badge-sales-god" style="font-size: 0.75rem; margin-bottom: 0.8rem;">FOUNDER & CEO • B.TECH IN AI/ML</span>
            
            <h2 style="font-size: 2.2rem; font-weight: 800; color: #1a1a1a; margin-bottom: 0.2rem;">Ashish Kumar</h2>
            <div style="color: var(--primary-accent); font-weight: 700; margin-bottom: 1rem; font-size: 0.95rem;">B.Tech in Artificial Intelligence & Machine Learning</div>
            <p style="color: var(--text-muted); line-height: 1.65; font-size: 0.98rem; margin: 0 0 1.5rem 0;">
                Visionary AI & engineering leader driving high-speed web architecture, AI chatbot automation, and a transparent per-sale partner ecosystem.
            </p>

            <a href="https://wa.me/919695144087?text=Hello%20Ashish" target="_blank" class="btn btn-primary btn-sm" style="background: #27ae60; border-color: #27ae60; padding: 0.6rem 1.6rem; font-weight: 700;">
                💬 Direct WhatsApp with CEO
            </a>
        </div>
    </div>
</section>

<!-- 🤝 2. PARTNER & TEAM GRID (Below Founder) -->
<section style="padding: 2rem 0 5rem 0; background: rgba(255,255,255,0.6); border-top: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-title">
            <h2>Certified Digitaload Partners</h2>
            <p>High-performing agency partners earning up to 35% fixed profit per sale</p>
        </div>

        <div class="partner-grid">
            <?php foreach ($partners as $p): ?>
                <?php
                $tier = strtolower($p['badge_tier'] ?? 'bronze');
                $frameClass = 'frame-' . $tier;
                $tierClass = 'tier-' . $tier;
                $tierName = str_replace('_', ' ', strtoupper($tier));
                if ($tier === 'sales_god') $tierName = '👑 SALES GOD';
                $imgUrl = !empty($p['profile_image_url']) ? $p['profile_image_url'] : 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=300&q=80';
                $location = (!empty($p['city']) ? $p['city'] : 'India');
                $agency = (!empty($p['agency_name']) ? $p['agency_name'] : 'Digital Partner');
                ?>
                <div class="partner-card">
                    <div class="profile-frame <?php echo $frameClass; ?>">
                        <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                    </div>
                    <h3 class="partner-name"><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p class="partner-bio"><?php echo htmlspecialchars($location); ?> • <?php echo htmlspecialchars($agency); ?></p>
                    <span class="tier-badge <?php echo $tierClass; ?>"><?php echo $tierName; ?></span>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
