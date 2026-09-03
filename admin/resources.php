<?php
define('PAGE_TITLE', 'Learning Hub Manager');
require_once __DIR__ . '/header.php';

$msg = '';
$err = '';

// ──────────────────────────────────────────────────
// HANDLE ACTIONS
// ──────────────────────────────────────────────────

// Delete custom resource
if (isset($_GET['delete_id'])) {
    insforge()->delete('resources', $_GET['delete_id']);
    $msg = "Resource deleted.";
}

// Reset guide override to default
if (isset($_GET['reset_guide'])) {
    $configPath = __DIR__ . '/../config/learning_hub_overrides.json';
    if (file_exists($configPath)) {
        $overrides = json_decode(file_get_contents($configPath), true) ?? [];
        unset($overrides[sanitize($_GET['reset_guide'])]);
        file_put_contents($configPath, json_encode($overrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    $msg = "✅ Guide reset to default content.";
}

// Add New Custom Resource
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_resource') {
    $title       = sanitize($_POST['title'] ?? '');
    $type        = $_POST['content_type'] ?? 'text';
    $desc        = sanitize($_POST['description'] ?? '');
    $contentText = $_POST['content_text'] ?? '';
    $category    = sanitize($_POST['category'] ?? 'General');
    $fileUrl     = '';

    if ($type === 'pdf' || $type === 'doc') {
        if (isset($_FILES['resource_file']) && $_FILES['resource_file']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['resource_file']['tmp_name'];
            $name    = basename($_FILES['resource_file']['name']);
            $ext     = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, ['pdf', 'doc', 'docx'])) {
                $err = "Invalid file type. Only PDF, DOC, DOCX allowed.";
            } else {
                $newName  = 'resource_' . time() . '_' . $name;
                $destPath = UPLOAD_DIR . $newName;
                if (move_uploaded_file($tmpName, $destPath)) {
                    $fileUrl = UPLOAD_URL . $newName;
                } else {
                    $err = "File upload failed.";
                }
            }
        } else {
            $err = "Please select a valid PDF or DOC file.";
        }
    }

    if (empty($err)) {
        insforge()->insert('resources', [
            'id'           => 'res-' . uniqid(),
            'title'        => $title,
            'description'  => $desc,
            'category'     => $category,
            'content_type' => $type,
            'content_text' => $contentText,
            'file_url'     => $fileUrl,
            'created_at'   => date('Y-m-d H:i:s')
        ]);
        $msg = "✅ Resource published to Partner Learning Hub!";
    }
}

// Save/Edit a Learning Hub guide
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_guide') {
    $guideId      = sanitize($_POST['guide_id'] ?? '');
    $guideTitle   = sanitize($_POST['guide_title'] ?? '');
    $guideContent = $_POST['guide_content'] ?? '';
    $guideVisible = !empty($_POST['guide_visible']) ? 1 : 0;

    // Store in a flat JSON config file (no extra DB table needed)
    $configPath = __DIR__ . '/../config/learning_hub_overrides.json';
    $overrides  = file_exists($configPath) ? json_decode(file_get_contents($configPath), true) : [];
    $overrides[$guideId] = [
        'title'   => $guideTitle,
        'content' => $guideContent,
        'visible' => $guideVisible,
    ];
    file_put_contents($configPath, json_encode($overrides, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $msg = "✅ Guide '{$guideTitle}' updated successfully!";
}

$resources = insforge()->select('resources');

// Load guide overrides
$configPath     = __DIR__ . '/../config/learning_hub_overrides.json';
$guideOverrides = file_exists($configPath) ? json_decode(file_get_contents($configPath), true) : [];

// ── GUIDE DEFINITIONS (matches learning-hub.php) ──
$learningGuides = [
    'g1'  => [
        'title'       => '🔥 Cold Call Hook Masterclass', 
        'category'    => 'Sales Scripts', 
        'description' => 'High-conversion cold call openers for website, AI & digital services. Full hook library with psychology notes.',
        'default_content' => "<h3>🧠 Psychological Cold Calling Rules</h3>\n<p>1. <strong>Pattern Interrupt:</strong> Never sound like a telemarketer. Say 'This is a cold call' to reset their brain.</p>\n<p>2. <strong>Radical Honesty:</strong> Be 100% upfront that you are pitching. Disarms defenses instantly.</p>\n<p>3. <strong>Illusion of Control:</strong> Give them the option to hang up: 'You can hang up now or give me 30 seconds.'</p>\n<p>4. <strong>Never Say Sir/Ma'am:</strong> Always use their first name to maintain a Peer-to-Peer Consultant frame.</p>"
    ],
    'g2'  => [
        'title'       => '⚡ 30-Second Pitch Templates', 
        'category'    => 'Sales Scripts', 
        'description' => 'Punchy 30-second pitches for LinkedIn, WhatsApp, walk-ins, in-person & email cold outreach.',
        'default_content' => "<h3>⚡ 30-Second Pitch Framework</h3>\n<p><strong>Step 1: Validate</strong> — Compliment their existing business setup.</p>\n<p><strong>Step 2: Isolate the Gap</strong> — Highlight missing digital footprint or slow website speed.</p>\n<p><strong>Step 3: Low-Friction Ask</strong> — 'Can I send a 2-minute video audit on WhatsApp?'</p>\n<div class=\"hook-box\">'Hi [Name], we build high-converting 5-day websites for local businesses. Are you currently expanding online or happy with your current offline setup?'</div>"
    ],
    'g3'  => [
        'title'       => '🛡️ Objection Handling Playbook', 
        'category'    => 'Objection Handling', 
        'description' => 'Word-for-word scripts for 10+ real objections: price, timing, existing vendor, need to think, etc.',
        'default_content' => "<h3>🛡️ Top Objection Reversals</h3>\n<p><strong>'Send me details on email'</strong> ➔ 'I can email you, but without 2 minutes of context it will look like spam. Quick call tomorrow at 3 PM?'</p>\n<p><strong>'We already have a website'</strong> ➔ 'Awesome! Is it generating 15+ verified leads every month, or is it mostly just a digital business card?'</p>\n<p><strong>'It is too expensive'</strong> ➔ 'Compared to losing 5 clients every month to competitors, a one-time setup pays for itself in 14 days.'</p>"
    ],
    'g4'  => [
        'title'       => '📞 15-Minute Exploration Call Framework', 
        'category'    => 'Sales Calls', 
        'description' => 'Full call framework: opener → discovery → presentation → close. With exact script blocks.',
        'default_content' => "<h3>📞 15-Min Exploration Call Flow</h3>\n<ol>\n<li><strong>Opener (2 min):</strong> Set agenda and permission to ask questions.</li>\n<li><strong>Discovery (5 min):</strong> Find current revenue, bottleneck, and target goal.</li>\n<li><strong>Prescription (5 min):</strong> Show Digitaload solution matching their exact gap.</li>\n<li><strong>Closing (3 min):</strong> Lock order or payment link. 'Shall we start the build today?'</li>\n</ol>"
    ],
    'g5'  => [
        'title'       => '👻 Anti-Ghosting Follow-Up System', 
        'category'    => 'Follow-Up', 
        'description' => '5-step multi-channel follow-up sequence using WhatsApp, email & social for dead leads.',
        'default_content' => "<h3>👻 Anti-Ghosting Sequence</h3>\n<p><strong>Day 1:</strong> WhatsApp audio note (30s friendly recap).</p>\n<p><strong>Day 3:</strong> Value drop (Case study / ROI calculator link).</p>\n<p><strong>Day 7 (Breakup):</strong> 'Hey [Name], assuming this is no longer a priority. Closing your file for now. Wish you the best!'"
    ],
    'g6'  => [
        'title'       => '🧠 Emotional Intelligence & Call Psychology', 
        'category'    => 'EQ & Mindset', 
        'description' => 'How to read emotions, handle pressure, build rapport, and close with empathy instead of force.',
        'default_content' => "<h3>🧠 Emotional Intelligence & Tone</h3>\n<p><strong>Tonality:</strong> Speak in a relaxed, downward-inflection tone (late-night DJ voice). Zero desperation.</p>\n<p><strong>Active Listening:</strong> Repeat their last 3 words as a question ('...losing clients?'). They will elaborate freely.</p>"
    ],
    'g7'  => [
        'title'       => '🎯 Lead Qualification Framework', 
        'category'    => 'Lead Management', 
        'description' => 'BANT-based qualification, scoring sheets, and who NOT to waste time on.',
        'default_content' => "<h3>🎯 Qualification Checklist</h3>\n<p>✔ <strong>Need:</strong> Active business with missing or outdated website/funnel.</p>\n<p>✔ <strong>Budget:</strong> Can afford ₹14,999 – ₹44,999 one-time build fee.</p>\n<p>✔ <strong>Decision Maker:</strong> Speaking directly with Founder / Owner.</p>"
    ],
    'g8'  => [
        'title'       => '💰 Commission & Pricing Explainer', 
        'category'    => 'Partner Training', 
        'description' => 'How to explain Digitaload pricing, compare to competitors, and defend value.',
        'default_content' => "<h3>💰 Digitaload Pricing Defense</h3>\n<p><strong>Standard Package:</strong> ₹14,999 (20% commission = ₹3,000 payout)</p>\n<p><strong>E-Commerce Pro:</strong> ₹44,999 (25% commission = ₹11,250 payout)</p>\n<p><strong>Why Digitaload?</strong> Zero monthly retainers, 5-day delivery, 100% Hostinger SSD speed optimization.</p>"
    ],
    'g9'  => [
        'title'       => '🤝 Partnership Benefits & Tier Guide', 
        'category'    => 'Partner Training', 
        'description' => 'Bronze → Platinum tier breakdown, commission rates, payout timelines and escalation process.',
        'default_content' => "<h3>🏆 Partner Tier Roadmap</h3>\n<p>🥉 <strong>Bronze:</strong> 0-4 Sales (20% Comm)</p>\n<p>🥈 <strong>Silver:</strong> 5-14 Sales (25% Comm)</p>\n<p>🥇 <strong>Gold:</strong> 15-29 Sales (30% Comm)</p>\n<p>💎 <strong>Platinum:</strong> 30+ Sales (35% Comm + Dedicated Account Manager)</p>"
    ],
    'g10' => [
        'title'       => '📱 WhatsApp & Social Media Scripts', 
        'category'    => 'Digital Outreach', 
        'description' => 'Complete WhatsApp opener library, status ideas, LinkedIn DM templates and cold DM sequences.',
        'default_content' => "<h3>📱 WhatsApp Cold Outreach</h3>\n<div class=\"hook-box\">'Hey [Name], noticed your business on Instagram. Quick question — do you accept online client bookings directly through a website right now or via WhatsApp DMs?'</div>"
    ],
];
?>

<style>
.rm-tabs { display: flex; gap: 0; border-bottom: 2px solid #eee; margin-bottom: 2rem; }
.rm-tab {
    padding: 0.75rem 1.5rem; font-size: 0.88rem; font-weight: 700; cursor: pointer;
    border: none; background: none; color: #888; border-bottom: 2px solid transparent;
    margin-bottom: -2px; transition: all 0.2s;
}
.rm-tab.active { color: var(--primary-accent); border-bottom-color: var(--primary-accent); }
.rm-tab-content { display: none; }
.rm-tab-content.active { display: block; }

.guide-card {
    background: #fff; border: 1px solid #eee; border-radius: 16px;
    margin-bottom: 1rem; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.03);
}
.guide-card-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: 1rem 1.4rem; cursor: pointer;
    transition: background 0.2s;
}
.guide-card-header:hover { background: #fafafa; }
.guide-card-body { display: none; padding: 1.4rem; border-top: 1px solid #f0f0f0; background: #fafafa; }
.guide-card-body.open { display: block; }
.guide-content-preview {
    background: #1E1E1E; color: #a9dc76; font-family: monospace;
    font-size: 0.78rem; border-radius: 10px; padding: 1rem; margin: 0.8rem 0;
    max-height: 120px; overflow-y: auto; white-space: pre-wrap; word-break: break-word;
}
.guide-edit-form textarea {
    width: 100%; min-height: 200px; font-size: 0.85rem; border: 1px solid #e0e0e0;
    border-radius: 8px; padding: 0.8rem; font-family: monospace; resize: vertical;
    box-sizing: border-box;
}
.cat-badge {
    font-size: 0.68rem; font-weight: 800; padding: 2px 9px; border-radius: 20px;
    background: #ede9fe; color: #5b21b6; white-space: nowrap;
}
.cat-badge.sales-scripts { background: #dbeafe; color: #1e3a8a; }
.cat-badge.objection { background: #fef3c7; color: #92400e; }
.cat-badge.calls { background: #d1fae5; color: #065f46; }
.cat-badge.eq { background: #fce7f3; color: #9d174d; }
</style>

<!-- Page Header -->
<div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:2rem;">
    <div>
        <h1 style="font-size:1.6rem; margin:0; font-weight:900; color:var(--text-color);">📚 Learning Hub Manager</h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0; font-size:0.88rem;">Edit & publish all Learning Hub guides for your partner network</p>
    </div>
    <a href="<?php echo APP_URL; ?>/partner/learning-hub.php" target="_blank" class="btn btn-outline btn-sm" style="font-weight:700;">🔗 Preview Learning Hub ↗</a>
</div>

<?php if (!empty($msg)): ?>
    <div style="background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; padding:0.9rem 1.2rem; border-radius:12px; margin-bottom:1.5rem; font-weight:700;"><?php echo $msg; ?></div>
<?php endif; ?>
<?php if (!empty($err)): ?>
    <div style="background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; padding:0.9rem 1.2rem; border-radius:12px; margin-bottom:1.5rem; font-weight:700;"><?php echo $err; ?></div>
<?php endif; ?>

<!-- TABS -->
<div class="rm-tabs">
    <button type="button" class="rm-tab active" onclick="switchRmTab('guides')">📚 Learning Hub Guides (<?php echo count($learningGuides); ?>)</button>
    <button type="button" class="rm-tab" onclick="switchRmTab('resources')">📁 Custom Resources (<?php echo count($resources); ?>)</button>
    <button type="button" class="rm-tab" onclick="switchRmTab('add')">➕ Add New Resource</button>
</div>

<!-- TAB 1: LEARNING HUB GUIDES -->
<div id="tab-guides" class="rm-tab-content active">
    <div style="background:#fffbeb; border:1px solid #fcd34d; border-radius:12px; padding:1rem 1.4rem; margin-bottom:1.5rem; font-size:0.88rem; color:#92400e;">
        <strong>ℹ️ How it works:</strong> Click any guide to expand it. Edit the title, toggle visibility, or add a custom note. Content changes save to <code>config/learning_hub_overrides.json</code> and appear live in the partner portal.
    </div>

    <?php foreach ($learningGuides as $gId => $guide):
        $override = $guideOverrides[$gId] ?? [];
        $title    = $override['title']   ?? $guide['title'];
        $visible  = $override['visible'] ?? 1;
        $hasOverride = !empty($override);
    ?>
    <div class="guide-card" id="gc-<?php echo $gId; ?>">
        <div class="guide-card-header" onclick="toggleGuideCard('<?php echo $gId; ?>')">
            <div style="display:flex; align-items:center; gap:0.9rem; flex-wrap:wrap;">
                <div>
                    <div style="font-weight:800; font-size:0.95rem; color:#1a1a1a;"><?php echo htmlspecialchars($title); ?></div>
                    <div style="font-size:0.78rem; color:#888; margin-top:0.15rem;"><?php echo htmlspecialchars($guide['description']); ?></div>
                </div>
                <span class="cat-badge"><?php echo htmlspecialchars($guide['category']); ?></span>
                <?php if ($hasOverride): ?>
                <span style="font-size:0.65rem; background:#d1fae5; color:#065f46; padding:2px 7px; border-radius:10px; font-weight:800;">EDITED</span>
                <?php endif; ?>
            </div>
            <div style="display:flex; align-items:center; gap:0.7rem; flex-shrink:0; margin-left:0.5rem;">
                <?php if (!$visible): ?>
                <span style="font-size:0.7rem; background:#fee2e2; color:#991b1b; padding:2px 8px; border-radius:10px; font-weight:800;">HIDDEN</span>
                <?php else: ?>
                <span style="font-size:0.7rem; background:#d1fae5; color:#065f46; padding:2px 8px; border-radius:10px; font-weight:800;">VISIBLE</span>
                <?php endif; ?>
                <span style="font-size:1.1rem; color:#aaa;">▾</span>
            </div>
        </div>
        <div class="guide-card-body" id="gb-<?php echo $gId; ?>">
            <form method="POST" action="">
                <input type="hidden" name="action" value="save_guide">
                <input type="hidden" name="guide_id" value="<?php echo $gId; ?>">

                <div style="display:grid; grid-template-columns:1fr auto; gap:1rem; align-items:end; margin-bottom:1rem; flex-wrap:wrap;">
                    <div>
                        <label style="font-size:0.78rem; font-weight:700; color:#555; display:block; margin-bottom:0.4rem;">Guide Title</label>
                        <input type="text" name="guide_title" value="<?php echo htmlspecialchars($title); ?>"
                               class="form-control" style="font-weight:700; font-size:0.9rem;">
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem; white-space:nowrap;">
                        <label style="font-size:0.82rem; font-weight:700; color:#555; cursor:pointer; display:flex; align-items:center; gap:0.4rem;">
                            <input type="checkbox" name="guide_visible" value="1" <?php echo $visible ? 'checked' : ''; ?>>
                            Show to Partners
                        </label>
                    </div>
                </div>

                <div style="margin-bottom:0.8rem;">
                    <label style="font-size:0.78rem; font-weight:700; color:#555; display:block; margin-bottom:0.4rem;">
                        Admin Notes / Override Content <small style="font-weight:400; color:#aaa;">(Optional — leave blank to use default guide content from learning-hub.php)</small>
                    </label>
                    <div class="guide-edit-form">
                        <?php 
                        $displayContent = isset($override['content']) && $override['content'] !== '' ? $override['content'] : ($guide['default_content'] ?? '');
                        ?>
                        <textarea name="guide_content" placeholder="Edit guide content here..."><?php echo htmlspecialchars($displayContent); ?></textarea>
                    </div>
                </div>

                <div style="display:flex; gap:0.7rem; flex-wrap:wrap; align-items:center;">
                    <button type="submit" class="btn btn-primary btn-sm" style="font-weight:800;">💾 Save Changes</button>
                    <?php if ($hasOverride): ?>
                    <a href="?reset_guide=<?php echo $gId; ?>" onclick="return confirm('Reset this guide to default?')" class="btn btn-outline btn-sm" style="color:#e74c3c; border-color:#e74c3c;">↺ Reset to Default</a>
                    <?php endif; ?>
                    <span style="font-size:0.78rem; color:#aaa;">Guide ID: <code><?php echo $gId; ?></code></span>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- TAB 2: CUSTOM RESOURCES -->
<div id="tab-resources" class="rm-tab-content">
    <?php if (empty($resources)): ?>
        <div style="text-align:center; padding:3rem; color:#aaa;">
            <div style="font-size:2.5rem; margin-bottom:0.5rem;">📁</div>
            <p>No custom resources uploaded yet. Use the "Add New Resource" tab to add one.</p>
        </div>
    <?php else: ?>
    <div style="display:grid; gap:0.8rem;">
        <?php foreach ($resources as $res): ?>
        <div style="background:#fff; border:1px solid #eee; border-radius:14px; padding:1.2rem 1.4rem; display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
            <div style="flex:1; min-width:200px;">
                <div style="font-weight:800; color:#1a1a1a; font-size:0.95rem;"><?php echo htmlspecialchars($res['title']); ?></div>
                <?php if (!empty($res['description'])): ?>
                <div style="font-size:0.82rem; color:#888; margin-top:0.2rem;"><?php echo htmlspecialchars($res['description']); ?></div>
                <?php endif; ?>
                <div style="margin-top:0.5rem; display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
                    <span style="font-size:0.7rem; background:#f3f4f6; color:#555; padding:2px 8px; border-radius:10px; font-weight:700; text-transform:uppercase;"><?php echo htmlspecialchars($res['content_type']); ?></span>
                    <?php if (!empty($res['category'])): ?>
                    <span style="font-size:0.7rem; background:#ede9fe; color:#5b21b6; padding:2px 8px; border-radius:10px; font-weight:700;"><?php echo htmlspecialchars($res['category']); ?></span>
                    <?php endif; ?>
                    <span style="font-size:0.7rem; color:#aaa;"><?php echo date('M d, Y', strtotime($res['created_at'] ?? 'now')); ?></span>
                </div>
            </div>
            <div style="display:flex; gap:0.5rem; align-items:center;">
                <?php if (!empty($res['file_url'])): ?>
                <a href="<?php echo htmlspecialchars($res['file_url']); ?>" target="_blank" class="btn btn-outline btn-sm" style="font-weight:700;">View ↗</a>
                <?php endif; ?>
                <a href="?delete_id=<?php echo urlencode($res['id']); ?>" onclick="return confirm('Delete this resource?')" class="btn btn-sm" style="background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; font-weight:700; border-radius:8px; padding:0.4rem 0.8rem;">🗑 Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- TAB 3: ADD NEW RESOURCE -->
<div id="tab-add" class="rm-tab-content">
    <div style="max-width:680px;">
        <div style="background:#fff; border:1px solid #eee; border-radius:18px; padding:2rem; box-shadow:0 2px 12px rgba(0,0,0,0.04);">
            <h3 style="margin:0 0 1.5rem 0; font-size:1.1rem; font-weight:800;">Publish New Custom Resource</h3>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_resource">
                <div class="form-group">
                    <label>Resource Title *</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. How to Close Your First Client">
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label>Resource Type *</label>
                        <select name="content_type" class="form-control" id="resourceTypeSelect" required onchange="toggleResourceInputFields()">
                            <option value="text">Formatted Text / Guide</option>
                            <option value="pdf">PDF Document</option>
                            <option value="doc">Word Document (.doc/.docx)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option>Sales Scripts</option>
                            <option>Objection Handling</option>
                            <option>Sales Calls</option>
                            <option>Follow-Up</option>
                            <option>EQ & Mindset</option>
                            <option>Lead Management</option>
                            <option>Partner Training</option>
                            <option>Digital Outreach</option>
                            <option>General</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Short Summary / Description</label>
                    <input type="text" name="description" class="form-control" placeholder="Brief outline of contents for card view">
                </div>
                <div class="form-group" id="textInputGroup">
                    <label>Guide Content (HTML Allowed)</label>
                    <textarea name="content_text" rows="8" class="form-control" placeholder="<h3>Pitching Strategy</h3><p>Enter formatted content here...</p>"></textarea>
                </div>
                <div class="form-group" id="fileInputGroup" style="display: none;">
                    <label>Select PDF/DOC File *</label>
                    <input type="file" name="resource_file" class="form-control" accept=".pdf,.doc,.docx">
                    <small style="color: var(--text-muted);">Max size 15MB. Saves to <code>uploads/</code> directory.</small>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; font-weight:800; padding:0.85rem;">✅ Publish Resource to Partner Hub</button>
            </form>
        </div>
    </div>
</div>

<script>
function switchRmTab(tab) {
    document.querySelectorAll('.rm-tab').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.rm-tab-content').forEach(c => c.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    event.target.classList.add('active');
}

function toggleGuideCard(id) {
    const body = document.getElementById('gb-' + id);
    body.classList.toggle('open');
}

function toggleResourceInputFields() {
    const type   = document.getElementById('resourceTypeSelect').value;
    const textGrp = document.getElementById('textInputGroup');
    const fileGrp = document.getElementById('fileInputGroup');
    if (type === 'text') {
        textGrp.style.display = 'block';
        fileGrp.style.display = 'none';
    } else {
        textGrp.style.display = 'none';
        fileGrp.style.display = 'block';
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
