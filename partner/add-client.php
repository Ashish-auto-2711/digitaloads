<?php
define('PAGE_TITLE', 'Orders & Leads');
require_once __DIR__ . '/header.php';

$msg = '';
$msgType = 'success';
$showForm = isset($_GET['new']) || $_SERVER['REQUEST_METHOD'] === 'POST';

// ─── Handle form submission ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_lead'])) {
    $cName        = sanitize($_POST['client_name'] ?? '');
    $cEmail       = sanitize($_POST['client_email'] ?? '');
    $cPhone       = sanitize($_POST['client_phone'] ?? '');
    $cCity        = sanitize($_POST['client_city'] ?? '');
    $cBusiness    = sanitize($_POST['client_business'] ?? '');
    $serviceType  = sanitize($_POST['service_type'] ?? '');
    $customPrice  = floatval($_POST['custom_price'] ?? 0);
    $requirements = sanitize($_POST['requirements'] ?? '');
    $notes        = sanitize($_POST['internal_notes'] ?? '');
    $planBase     = floatval($_POST['plan_base_price'] ?? 0);

    $actualPrice = $customPrice > 0 ? $customPrice : $planBase;

    $commPct    = $partner['commission_percentage'] ?? 20;
    $commAmount = round($actualPrice * ($commPct / 100), 2);

    $clientId = 'c-' . uniqid();
    insforge()->insert('clients', [
        'id'                    => $clientId,
        'name'                  => $cName,
        'email'                 => $cEmail,
        'phone'                 => $cPhone,
        'city'                  => $cCity,
        'company_name'          => $cBusiness,
        'service_type'          => $serviceType,
        'budget_range'          => '₹' . number_format($actualPrice, 0, '.', ','),
        'requirements'          => $requirements,
        'referred_by_partner_id'=> $user['id'],
        'status'                => 'new_lead',
        'created_at'            => date('Y-m-d H:i:s')
    ]);

    $orderId = 'P-ORD-' . strtoupper(substr(uniqid(), -6));
    insforge()->insert('orders', [
        'id'           => $orderId,
        'client_id'    => $clientId,
        'partner_id'   => $user['id'],
        'service_name' => $serviceType,
        'subtotal'     => $actualPrice,
        'gst_amount'   => 0,
        'actual_price' => $actualPrice,
        'payment_method' => 'Partner Lead',
        'status'       => 'Pending Verification',
        'partner_notes'=> $notes,
        'created_at'   => date('Y-m-d H:i:s'),
        'updated_at'   => date('Y-m-d H:i:s')
    ]);

    $msg = "✅ Lead for <strong>$cName</strong> submitted successfully! Order ID: <strong>$orderId</strong>. Digitaload team will review and contact you.";
    $showForm = false;
}

// ─── Load my orders ───────────────────────────────────────────────────────────
$myOrders  = insforge()->select('orders', ['partner_id' => $user['id']]);
$myClients = insforge()->select('clients', ['referred_by_partner_id' => $user['id']]);
usort($myOrders, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));

$clientsMap = [];
foreach ($myClients as $c) $clientsMap[$c['id']] = $c;

// Plans list
$plans = [
    ['Website Starter',        16999,  'Static business website, 5 pages, mobile responsive'],
    ['Website Pro',            29999,  'Dynamic website, blog, SEO, contact forms'],
    ['Website Enterprise',     59999,  'Full custom web app, CMS, advanced features'],
    ['E-commerce Basic',       24999,  'Online store up to 50 products, payment gateway'],
    ['E-commerce Pro',         44999,  'Full e-commerce, admin panel, inventory, analytics'],
    ['Brand Setup Basic',      9999,   'Logo, brand colors, social media kit'],
    ['Brand Setup Pro',        19999,  'Full brand identity, marketing materials, guidelines'],
    ['AI Automation',          39999,  'Custom AI chatbot, automation workflows, integrations'],
    ['Custom / Other',         0,      'Custom project — enter price manually below'],
];

function orderStatusBadge($s) {
    $m = [
        'Pending Verification' => ['#fff3cd','#856404','⏳'],
        'Contacted'            => ['#cce5ff','#004085','📞'],
        'In Progress'          => ['#d4edda','#155724','🔨'],
        'Completed'            => ['#d1e7dd','#0f5132','✅'],
        'Cancelled'            => ['#f8d7da','#721c24','❌'],
    ];
    $c = $m[$s] ?? ['#f0f0f0','#555','•'];
    return "<span style='padding:2px 8px;border-radius:20px;font-size:0.75rem;font-weight:700;background:{$c[0]};color:{$c[1]};'>{$c[2]} {$s}</span>";
}
?>

<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:1.8rem; margin:0; font-weight:800;">📦 Orders &amp; Leads</h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0;">Submit new client leads and track all your orders.</p>
    </div>
    <?php if (!$showForm): ?>
    <a href="?new=1" class="btn btn-primary" style="font-weight:700; font-size:0.95rem;">
        ➕ Add New Client Lead
    </a>
    <?php endif; ?>
</div>

<?php if ($msg): ?>
<div style="margin-bottom:1.5rem; padding:1rem 1.3rem; border-radius:12px; font-weight:600; font-size:0.9rem;
    background:rgba(39,174,96,0.1); border:1px solid rgba(39,174,96,0.3); color:#1a7a42;">
    <?php echo $msg; ?>
</div>
<?php endif; ?>

<?php if ($showForm): ?>
<!-- ─── NEW LEAD FORM ──────────────────────────────────────────────────────── -->
<div style="background:#fff; border:1px solid var(--border-color); border-radius:18px; padding:2rem; margin-bottom:2rem;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; flex-wrap:wrap; gap:0.5rem;">
        <h2 style="margin:0; font-size:1.2rem; font-weight:800;">🆕 New Client Lead / Order</h2>
        <a href="add-client.php" style="font-size:0.85rem; color:var(--text-muted); text-decoration:none;">✕ Cancel</a>
    </div>

    <form method="POST" action="">
        <input type="hidden" name="submit_lead" value="1">

        <!-- Section: Client Info -->
        <div style="margin-bottom:1.5rem;">
            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:1px; font-weight:700; color:var(--text-muted); margin-bottom:0.8rem; padding-bottom:0.4rem; border-bottom:1px solid var(--border-color);">
                👤 Client Information
            </div>
            <div class="dashboard-grid-2col">
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Full Name *</label>
                    <input type="text" name="client_name" required class="form-control" placeholder="e.g. Rahul Sharma">
                </div>
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Phone / WhatsApp *</label>
                    <input type="tel" name="client_phone" required class="form-control" placeholder="+91 9811122233">
                </div>
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Email</label>
                    <input type="email" name="client_email" class="form-control" placeholder="rahul@example.com">
                </div>
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">City</label>
                    <input type="text" name="client_city" class="form-control" placeholder="e.g. Lucknow">
                </div>
                <div style="grid-column:1/-1;">
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Business / Company Name</label>
                    <input type="text" name="client_business" class="form-control" placeholder="e.g. Sharma Traders">
                </div>
            </div>
        </div>

        <!-- Section: Plan & Pricing -->
        <div style="margin-bottom:1.5rem;">
            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:1px; font-weight:700; color:var(--text-muted); margin-bottom:0.8rem; padding-bottom:0.4rem; border-bottom:1px solid var(--border-color);">
                💰 Plan &amp; Pricing
            </div>
            <div class="dashboard-grid-2col">
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Select Plan *</label>
                    <select name="service_type" class="form-control" id="planSelect" onchange="updatePlanPrice()" required>
                        <option value="">-- Choose a plan --</option>
                        <?php foreach ($plans as [$pname, $pprice, $pdesc]): ?>
                        <option value="<?php echo $pname; ?>" data-price="<?php echo $pprice; ?>" data-desc="<?php echo htmlspecialchars($pdesc); ?>">
                            <?php echo $pname; ?><?php echo $pprice > 0 ? ' (₹'.number_format($pprice,0,'.',',').')' : ''; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="planDesc" style="font-size:0.78rem; color:var(--text-muted); margin-top:0.4rem;"></div>
                </div>
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Plan Base Price (₹)</label>
                    <input type="number" name="plan_base_price" id="planBasePrice" class="form-control" readonly placeholder="Auto-filled from plan" style="background:#FAF9F6;">
                </div>
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Custom / Negotiated Price (₹)</label>
                    <input type="number" name="custom_price" id="customPrice" class="form-control" placeholder="Enter if different from plan price" min="0">
                    <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.3rem;">Leave blank to use plan price above</div>
                </div>
                <div id="commPreview" style="background:rgba(39,174,96,0.08); border:1px solid rgba(39,174,96,0.2); border-radius:10px; padding:0.9rem; display:flex; flex-direction:column; justify-content:center;">
                    <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; margin-bottom:0.3rem;">Your Est. Commission (<?php echo number_format($partner['commission_percentage']??20,0); ?>%)</div>
                    <div id="commAmount" style="font-size:1.5rem; font-weight:900; color:#27ae60;">₹0</div>
                </div>
            </div>
        </div>

        <!-- Section: Requirements -->
        <div style="margin-bottom:1.5rem;">
            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:1px; font-weight:700; color:var(--text-muted); margin-bottom:0.8rem; padding-bottom:0.4rem; border-bottom:1px solid var(--border-color);">
                📋 Requirements &amp; Notes
            </div>
            <div class="dashboard-grid-2col">
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Client Requirements / Project Scope *</label>
                    <textarea name="requirements" required rows="4" class="form-control" placeholder="Describe what the client needs: pages, features, design preferences, deadline, etc."></textarea>
                </div>
                <div>
                    <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.3rem;">Internal Notes for Digitaload Team</label>
                    <textarea name="internal_notes" rows="4" class="form-control" placeholder="Any special notes about the client — how you met them, urgency, budget flexibility, etc."></textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="sleek-black-btn" style="width:100%; padding:1rem; font-size:1rem; font-weight:800;">
            📤 Submit Lead to Digitaload Admin ➔
        </button>
    </form>
</div>

<script>
const commPct = <?php echo floatval($partner['commission_percentage'] ?? 20); ?>;

function updatePlanPrice() {
    const sel  = document.getElementById('planSelect');
    const opt  = sel.options[sel.selectedIndex];
    const base = parseInt(opt.dataset.price || 0);
    const desc = opt.dataset.desc || '';
    document.getElementById('planBasePrice').value = base || '';
    document.getElementById('planDesc').textContent = desc;
    recalcComm();
}

function recalcComm() {
    const base   = parseFloat(document.getElementById('planBasePrice').value || 0);
    const custom = parseFloat(document.getElementById('customPrice').value || 0);
    const price  = custom > 0 ? custom : base;
    const comm   = Math.round(price * commPct / 100);
    document.getElementById('commAmount').textContent = comm > 0 ? '₹' + comm.toLocaleString('en-IN') : '₹0';
}

document.getElementById('customPrice').addEventListener('input', recalcComm);
</script>

<?php else: ?>

<!-- ─── MY ORDERS TABLE ────────────────────────────────────────────────────── -->
<?php if (empty($myOrders)): ?>
<div style="text-align:center; padding:4rem 2rem; background:#fff; border-radius:18px; border:1px solid var(--border-color);">
    <div style="font-size:3rem; margin-bottom:1rem;">📭</div>
    <h3 style="margin:0 0 0.5rem;">No orders yet</h3>
    <p style="color:var(--text-muted); margin:0 0 1.5rem;">Click "Add New Client Lead" to submit your first lead.</p>
    <a href="?new=1" class="btn btn-primary" style="font-weight:700;">➕ Add First Lead</a>
</div>
<?php else: ?>
<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden;">
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:0.88rem;">
            <thead>
                <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Order ID</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Client</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Service / Plan</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Value</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Est. Commission</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Status</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Date</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($myOrders as $o):
                $cl = $clientsMap[$o['client_id']] ?? null;
                $commEst = round(($o['actual_price'] ?? 0) * (($partner['commission_percentage']??20) / 100));
            ?>
            <tr style="border-bottom:1px solid #f5f2ec;">
                <td style="padding:0.85rem 1rem;">
                    <code style="font-size:0.8rem; font-weight:700; color:var(--primary-accent);"><?php echo htmlspecialchars($o['id']); ?></code>
                </td>
                <td style="padding:0.85rem 1rem;">
                    <strong><?php echo htmlspecialchars($cl['name'] ?? '—'); ?></strong><br>
                    <small style="color:var(--text-muted);"><?php echo htmlspecialchars($cl['phone'] ?? ''); ?></small>
                </td>
                <td style="padding:0.85rem 1rem; max-width:160px;">
                    <span style="font-size:0.85rem;"><?php echo htmlspecialchars($o['service_name']); ?></span>
                </td>
                <td style="padding:0.85rem 1rem; font-weight:800; color:#333;">₹<?php echo number_format($o['actual_price']??0,0,'.',','); ?></td>
                <td style="padding:0.85rem 1rem; font-weight:700; color:#27ae60;">~₹<?php echo number_format($commEst,0,'.',','); ?></td>
                <td style="padding:0.85rem 1rem;"><?php echo orderStatusBadge($o['status']??'Pending Verification'); ?></td>
                <td style="padding:0.85rem 1rem; font-size:0.8rem; color:var(--text-muted);"><?php echo date('d M Y', strtotime($o['created_at']??'now')); ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
