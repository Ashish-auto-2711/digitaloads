<?php
define('PAGE_TITLE', 'Partner Management');
require_once __DIR__ . '/header.php';

$activeTab = sanitize($_GET['tab'] ?? 'applications');
$msg = '';
$msgType = 'success';

// ─── Load all data ────────────────────────────────────────────────────────────
$allPartners  = insforge()->select('partners');
$allUsers     = insforge()->select('users');
$allOrders    = insforge()->select('orders');
$allClients   = insforge()->select('clients');
$resources    = insforge()->select('resources');
$commissions  = insforge()->select('partner_commissions');

$usersMap = [];
foreach ($allUsers as $u) $usersMap[$u['id']] = $u;

$clientsMap = [];
foreach ($allClients as $c) $clientsMap[$c['id']] = $c;

usort($allPartners, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));

// ─── ACTIONS ──────────────────────────────────────────────────────────────────

// Approve / Reject partner
if (isset($_GET['action']) && isset($_GET['partner_id'])) {
    $pId = sanitize($_GET['partner_id']);
    $act = sanitize($_GET['action']);
    if ($act === 'approve') {
        insforge()->update('partners', $pId, ['is_approved' => true, 'status' => 'approved']);
        $pRecs = insforge()->select('partners', ['id' => $pId]);
        if (!empty($pRecs)) {
            $uId    = $pRecs[0]['user_id'] ?? '';
            $pEmail = $pRecs[0]['email'] ?? '';
            if (!empty($uId)) {
                insforge()->update('users', $uId, ['role' => 'partner']);
                $_SESSION['partner_first_welcome_' . $uId] = true;
            }
            if (!empty($pEmail)) {
                $uMatch = insforge()->select('users', ['email' => $pEmail]);
                if (!empty($uMatch)) {
                    insforge()->update('users', $uMatch[0]['id'], ['role' => 'partner']);
                    $_SESSION['partner_first_welcome_' . $uMatch[0]['id']] = true;
                }
            }
        }
        $msg = "Partner approved successfully! User upgraded to Partner Role.";
    } elseif ($act === 'reject') {
        insforge()->update('partners', $pId, ['is_approved' => false, 'status' => 'rejected']);
        $pRecs = insforge()->select('partners', ['id' => $pId]);
        if (!empty($pRecs)) {
            $uId = $pRecs[0]['user_id'];
            insforge()->update('users', $uId, ['role' => 'client']);
        }
        $msg = "Partner application rejected.";
        $msgType = 'warning';
    }
    $allPartners = insforge()->select('partners');
    usort($allPartners, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));

}

// Update badge / commission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_partner_badge'])) {
    $pId      = sanitize($_POST['partner_id']);
    $badge    = sanitize($_POST['badge_tier']);
    $commPct  = floatval($_POST['commission_percentage'] ?? 20);
    insforge()->update('partners', $pId, [
        'badge_tier'            => $badge,
        'commission_percentage' => $commPct,
    ]);
    $msg = "Badge & commission updated.";
    $allPartners = insforge()->select('partners');
    usort($allPartners, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));
}

// Resources: add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_resource'])) {
    $title = sanitize($_POST['title'] ?? '');
    $type  = $_POST['content_type'] ?? 'text';
    $desc  = sanitize($_POST['description'] ?? '');
    $text  = $_POST['content_text'] ?? '';
    $fileUrl = '';

    if (in_array($type, ['pdf','doc'])) {
        if (isset($_FILES['resource_file']) && $_FILES['resource_file']['error'] === UPLOAD_ERR_OK) {
            $name = basename($_FILES['resource_file']['name']);
            $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, ['pdf','doc','docx'])) {
                $newName  = 'resource_' . time() . '_' . $name;
                $destPath = UPLOAD_DIR . $newName;
                if (move_uploaded_file($_FILES['resource_file']['tmp_name'], $destPath)) {
                    $fileUrl = UPLOAD_URL . $newName;
                }
            }
        }
    }
    insforge()->insert('resources', [
        'id'           => 'res-' . uniqid(),
        'title'        => $title,
        'description'  => $desc,
        'content_type' => $type,
        'content_text' => $text,
        'file_url'     => $fileUrl,
        'created_at'   => date('Y-m-d H:i:s')
    ]);
    $msg = "Resource published to Partner Hub!";
    $resources = insforge()->select('resources');
}

// Resources: delete
if (isset($_GET['del_res'])) {
    insforge()->delete('resources', sanitize($_GET['del_res']));
    $msg = "Resource deleted.";
    $msgType = 'warning';
    $resources = insforge()->select('resources');
}

// Stats
$pendingCount  = count(array_filter($allPartners, fn($p) => empty($p['is_approved']) && ($p['status']??'') !== 'approved'));
$approvedCount = count(array_filter($allPartners, fn($p) => !empty($p['is_approved']) || ($p['status']??'') === 'approved'));

// Partner orders (orders that have a partner_id)
$partnerOrders = array_filter($allOrders, fn($o) => !empty($o['partner_id']));
usort($partnerOrders, fn($a,$b) => strcmp($b['created_at']??'', $a['created_at']??''));

function badgePill($tier) {
    $m = ['bronze'=>['#cd7f32','Bronze 🥉'], 'silver'=>['#aaa','Silver 🥈'], 'gold'=>['#f1c40f','Gold 🥇'], 'platinum'=>['#3498db','Platinum 💎']];
    $c = $m[strtolower($tier)] ?? ['#ccc','—'];
    return "<span style='padding:2px 10px;border-radius:20px;font-size:0.78rem;font-weight:700;background:{$c[0]};color:#fff;'>{$c[1]}</span>";
}
?>

<style>
.pm-subtab-bar { display:flex; gap:0.4rem; margin-bottom:1.8rem; flex-wrap:wrap; }
.pm-subtab-bar a { padding:0.55rem 1.2rem; border-radius:10px; font-size:0.88rem; font-weight:700; text-decoration:none; border:2px solid var(--border-color); color:var(--text-muted); background:#fff; transition:all 0.2s; }
.pm-subtab-bar a.active { background:var(--text-color); color:#fff; border-color:var(--text-color); }
.pm-subtab-bar a:hover:not(.active) { border-color:var(--primary-accent); color:var(--primary-accent); }
</style>

<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:1.8rem; margin:0; font-weight:800;">🤝 Partner Management</h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0;">Manage applications, orders, badges, commissions, and resources.</p>
    </div>
    <div style="display:flex; gap:0.6rem;">
        <span style="background:#fff3cd; color:#856404; border:1px solid #ffc107; padding:0.4rem 0.9rem; border-radius:8px; font-size:0.82rem; font-weight:700;"><?php echo $pendingCount; ?> pending</span>
        <span style="background:#d1e7dd; color:#0f5132; border:1px solid #27ae60; padding:0.4rem 0.9rem; border-radius:8px; font-size:0.82rem; font-weight:700;"><?php echo $approvedCount; ?> approved</span>
    </div>
</div>

<?php if ($msg): ?>
<div style="margin-bottom:1.2rem; padding:0.9rem 1.2rem; border-radius:10px; font-weight:600; font-size:0.9rem;
    background:<?php echo $msgType==='success'?'rgba(39,174,96,0.12)':'rgba(230,126,34,0.12)'; ?>;
    border:1px solid <?php echo $msgType==='success'?'rgba(39,174,96,0.3)':'rgba(230,126,34,0.3)'; ?>;
    color:<?php echo $msgType==='success'?'#1a7a42':'#935116'; ?>;"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<!-- REAL-TIME PARTNER SEARCH BAR -->
<div style="margin-bottom:1.2rem; background:#fff; padding:0.75rem 1rem; border-radius:14px; border:1px solid var(--border-color); display:flex; align-items:center; gap:0.8rem; box-shadow:0 4px 16px rgba(0,0,0,0.02);">
    <span style="font-size:1.2rem;">🔍</span>
    <input type="text" id="partnerSearchInput" onkeyup="filterPartnerTable()" placeholder="Type to instant search partners by name, email, phone, city, tier, status..." style="border:none; padding:0; outline:none; background:transparent; font-size:0.9rem; font-weight:600; width:100%;">
</div>

<!-- Subtab Bar -->
<div class="pm-subtab-bar">
    <a href="?tab=applications" class="<?php echo $activeTab==='applications'?'active':''; ?>">📋 Applications</a>
    <a href="?tab=orders"       class="<?php echo $activeTab==='orders'?'active':''; ?>">🛒 Partner Orders</a>
    <a href="?tab=badges"       class="<?php echo $activeTab==='badges'?'active':''; ?>">🏆 Badges &amp; Commission</a>
    <a href="?tab=resources"    class="<?php echo $activeTab==='resources'?'active':''; ?>">📁 Resources</a>
</div>

<?php /* ═══════════════════ TAB A: APPLICATIONS ═══════════════════ */ ?>
<?php if ($activeTab === 'applications'): ?>

<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden;">
    <?php if (empty($allPartners)): ?>
        <div style="text-align:center; padding:3rem; color:var(--text-muted);">
            <div style="font-size:3rem; margin-bottom:1rem;">📭</div>
            <h3>No partner applications yet</h3>
        </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
    <table class="partner-searchable-table" style="width:100%; border-collapse:collapse; font-size:0.88rem;">

        <thead>
            <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Applicant</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Contact</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">City / Source</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Applied</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Status</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($allPartners as $p):
            $pu = $usersMap[$p['user_id']] ?? null;
            $isApproved = !empty($p['is_approved']) || ($p['status']??'') === 'approved';
            $isRejected = ($p['status']??'') === 'rejected';
        ?>
        <tr style="border-bottom:1px solid #f5f2ec;">
            <td style="padding:0.9rem 1rem;">
                <strong><?php echo htmlspecialchars($pu['name'] ?? '—'); ?></strong><br>
                <small style="color:var(--text-muted);"><?php echo htmlspecialchars($pu['email'] ?? ''); ?></small>
            </td>
            <td style="padding:0.9rem 1rem;">
                <span style="font-size:0.85rem;"><?php echo htmlspecialchars($p['whatsapp_number'] ?? $pu['phone'] ?? '—'); ?></span><br>
                <?php if (!empty($p['pan_number'])): ?>
                <small style="color:var(--text-muted);">PAN: <?php echo htmlspecialchars($p['pan_number']); ?></small>
                <?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem;">
                <span style="font-size:0.85rem;"><?php echo htmlspecialchars($p['city'] ?? '—'); ?></span><br>
                <small style="color:var(--text-muted);"><?php echo htmlspecialchars($p['sales_channel'] ?? $p['lead_source'] ?? '—'); ?></small>
            </td>
            <td style="padding:0.9rem 1rem; font-size:0.82rem; color:var(--text-muted);">
                <?php echo date('d M Y', strtotime($p['created_at'] ?? 'now')); ?>
            </td>
            <td style="padding:0.9rem 1rem;">
                <?php if ($isApproved): ?>
                    <span style="background:#d1e7dd; color:#0f5132; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">✅ Approved</span>
                <?php elseif ($isRejected): ?>
                    <span style="background:#f8d7da; color:#721c24; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">❌ Rejected</span>
                <?php else: ?>
                    <span style="background:#fff3cd; color:#856404; padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:700;">⏳ Pending</span>
                <?php endif; ?>
            </td>
            <td style="padding:0.9rem 1rem;">
                <div style="display:flex; gap:0.4rem; flex-wrap:wrap; align-items:center;">
                    <?php
                        $decPan  = !empty($p['pan_number']) ? decryptData($p['pan_number']) : '';
                        $decBank = !empty($p['bank_account_number']) ? decryptData($p['bank_account_number']) : (!empty($p['bank_acc_number']) ? decryptData($p['bank_acc_number']) : '');
                        $pJson = json_encode([
                            'id' => $p['id'],
                            'name' => $pu['name'] ?? '—',
                            'email' => $pu['email'] ?? '—',
                            'phone' => $p['whatsapp_number'] ?? $pu['phone'] ?? '—',
                            'city' => $p['city'] ?? '—',
                            'state' => $p['state'] ?? '—',
                            'linkedin_url' => $p['linkedin_url'] ?? '',
                            'sales_channel' => $p['sales_channel'] ?? $p['lead_source'] ?? '—',
                            'owns_business' => $p['owns_business'] ?? 'No',
                            'business_niche' => $p['business_niche'] ?? '—',
                            'monthly_reach' => $p['monthly_reach'] ?? '0-5',
                            'bio' => $p['bio'] ?? '—',
                            'pan_number' => $decPan,
                            'bank_acc_number' => $decBank,
                            'bank_ifsc' => $p['bank_ifsc'] ?? '',
                            'account_holder_name' => $p['bank_account_name'] ?? $p['account_holder_name'] ?? '',
                            'created_at' => date('d M Y, h:i A', strtotime($p['created_at'] ?? 'now')),
                            'status' => $isApproved ? 'Approved' : ($isRejected ? 'Rejected' : 'Pending'),
                            'is_approved' => $isApproved,
                            'is_rejected' => $isRejected
                        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    ?>

                    <button type="button" class="btn btn-outline btn-sm" onclick='openPartnerDetailModal(<?php echo $pJson; ?>)' style="font-size:0.78rem; padding:4px 10px; border-color:var(--primary-accent); color:var(--primary-accent); font-weight:700;">
                        👁️ View Form Details
                    </button>

                    <?php if (!$isApproved): ?>
                    <a href="?tab=applications&action=approve&partner_id=<?php echo urlencode($p['id']); ?>"
                       onclick="return confirm('Approve this partner?')"
                       class="btn btn-primary btn-sm" style="font-size:0.78rem; padding:4px 10px; background:#27ae60; border-color:#27ae60; font-weight:700;">✔ Approve</a>
                    <?php endif; ?>
                    <?php if (!$isRejected): ?>
                    <a href="?tab=applications&action=reject&partner_id=<?php echo urlencode($p['id']); ?>"
                       onclick="return confirm('Reject this partner?')"
                       class="btn btn-outline btn-sm" style="font-size:0.78rem; padding:4px 10px; color:#c0392b; border-color:#c0392b; font-weight:700;">✕ Reject</a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<!-- 📋 MODAL POPUP FOR FULL PARTNER APPLICATION DETAILS -->
<div id="partnerDetailsModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.6); backdrop-filter:blur(4px); z-index:999999; align-items:center; justify-content:center; padding:1rem; box-sizing:border-box;">
    <div style="background:#FFFFFF; border-radius:24px; max-width:680px; width:100%; max-height:90vh; overflow-y:auto; padding:2rem; box-shadow:0 24px 60px rgba(0,0,0,0.25); position:relative; box-sizing:border-box;">
        <button type="button" onclick="closePartnerDetailModal()" style="position:absolute; top:1.2rem; right:1.4rem; background:none; border:none; font-size:1.4rem; font-weight:800; cursor:pointer; color:var(--text-muted);">✕</button>

        <div style="display:flex; align-items:center; gap:0.8rem; margin-bottom:1.4rem;">
            <span style="font-size:1.8rem;">📋</span>
            <div>
                <h2 style="font-size:1.4rem; font-weight:800; color:var(--text-color); margin:0;" id="modalPartnerName">Applicant Name</h2>
                <span id="modalPartnerStatusBadge" class="badge-sticker badge-bronze" style="font-size:0.75rem; margin-top:2px;">Pending</span>
            </div>
        </div>

        <!-- Details Grid -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.2rem; background:#FAF9F6; padding:1.2rem; border-radius:16px; border:1px solid var(--border-color); margin-bottom:1.4rem; font-size:0.88rem;">
            <div>
                <small style="color:var(--text-muted); display:block; font-weight:700;">Email Address:</small>
                <strong id="modalPartnerEmail" style="color:var(--text-color);">—</strong>
            </div>
            <div>
                <small style="color:var(--text-muted); display:block; font-weight:700;">Phone / WhatsApp:</small>
                <strong id="modalPartnerPhone" style="color:var(--text-color);">—</strong>
            </div>
            <div>
                <small style="color:var(--text-muted); display:block; font-weight:700;">Location:</small>
                <span id="modalPartnerLocation" style="color:var(--text-color); font-weight:700;">—</span>
            </div>
            <div>
                <small style="color:var(--text-muted); display:block; font-weight:700;">Application Date:</small>
                <span id="modalPartnerDate" style="color:var(--text-color); font-weight:600;">—</span>
            </div>
            <div>
                <small style="color:var(--text-muted); display:block; font-weight:700;">Primary Sales Channel:</small>
                <span id="modalPartnerChannel" style="color:var(--text-color); font-weight:600;">—</span>
            </div>
            <div>
                <small style="color:var(--text-muted); display:block; font-weight:700;">Business Ownership &amp; Reach:</small>
                <span id="modalPartnerReach" style="color:var(--text-color); font-weight:600;">—</span>
            </div>
        </div>

        <div style="margin-bottom:1.4rem; background:#FAF9F6; padding:1.2rem; border-radius:16px; border:1px solid var(--border-color); font-size:0.88rem;">
            <small style="color:var(--text-muted); display:block; font-weight:700; margin-bottom:0.4rem;">Motivation / Application Bio:</small>
            <p id="modalPartnerBio" style="margin:0; color:var(--text-color); line-height:1.5;">—</p>
        </div>

        <!-- Payout Details Box -->
        <div style="background:rgba(39,174,96,0.06); border:1px dashed #27ae60; padding:1.2rem; border-radius:16px; margin-bottom:1.8rem; font-size:0.88rem;">
            <h4 style="font-size:0.95rem; font-weight:800; color:#27ae60; margin:0 0 0.8rem 0;">🏦 Submitted Payout &amp; Banking Details</h4>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem;">
                <div>
                    <small style="color:var(--text-muted); display:block; font-weight:700;">PAN Number:</small>
                    <strong id="modalPartnerPan" style="color:var(--text-color);">—</strong>
                </div>
                <div>
                    <small style="color:var(--text-muted); display:block; font-weight:700;">Account Holder Name:</small>
                    <strong id="modalPartnerHolder" style="color:var(--text-color);">—</strong>
                </div>
                <div>
                    <small style="color:var(--text-muted); display:block; font-weight:700;">Bank Account Number:</small>
                    <strong id="modalPartnerBank" style="color:var(--text-color);">—</strong>
                </div>
                <div>
                    <small style="color:var(--text-muted); display:block; font-weight:700;">Bank IFSC Code:</small>
                    <strong id="modalPartnerIfsc" style="color:var(--text-color);">—</strong>
                </div>
            </div>
        </div>

        <!-- Modal Action Footer -->
        <div style="display:flex; justify-content:flex-end; gap:0.8rem; align-items:center;">
            <button type="button" class="btn btn-outline" onclick="closePartnerDetailModal()">Close</button>
            <a id="modalApproveBtn" href="#" onclick="return confirm('Approve this partner?')" class="btn btn-primary" style="background:#27ae60; border-color:#27ae60; font-weight:800;">
                ✔ Approve Partner ➔
            </a>
            <a id="modalRejectBtn" href="#" onclick="return confirm('Reject this application?')" class="btn btn-outline" style="color:#c0392b; border-color:#c0392b; font-weight:800;">
                ✕ Reject Application
            </a>
        </div>
    </div>
</div>

<script>
function openPartnerDetailModal(p) {
    document.getElementById('modalPartnerName').innerText = p.name;
    document.getElementById('modalPartnerEmail').innerText = p.email;
    document.getElementById('modalPartnerPhone').innerText = p.phone;
    document.getElementById('modalPartnerLocation').innerText = p.city + ', ' + p.state;
    document.getElementById('modalPartnerDate').innerText = p.created_at;
    document.getElementById('modalPartnerChannel').innerText = p.sales_channel;
    document.getElementById('modalPartnerReach').innerText = 'Owns Business: ' + p.owns_business + ' | Reach: ' + p.monthly_reach;
    document.getElementById('modalPartnerBio').innerText = p.bio || 'No additional bio provided.';
    
    document.getElementById('modalPartnerPan').innerText = p.pan_number || 'Not Provided';
    document.getElementById('modalPartnerHolder').innerText = p.account_holder_name || 'Not Provided';
    document.getElementById('modalPartnerBank').innerText = p.bank_acc_number || 'Not Provided';
    document.getElementById('modalPartnerIfsc').innerText = p.bank_ifsc || 'Not Provided';

    const statusBadge = document.getElementById('modalPartnerStatusBadge');
    statusBadge.innerText = p.status;
    if (p.is_approved) {
        statusBadge.className = 'badge-sticker badge-sales-god';
    } else if (p.is_rejected) {
        statusBadge.className = 'badge-sticker badge-bronze';
    } else {
        statusBadge.className = 'badge-sticker badge-premium';
    }

    const approveBtn = document.getElementById('modalApproveBtn');
    const rejectBtn = document.getElementById('modalRejectBtn');
    approveBtn.href = '?tab=applications&action=approve&partner_id=' + encodeURIComponent(p.id);
    rejectBtn.href = '?tab=applications&action=reject&partner_id=' + encodeURIComponent(p.id);

    approveBtn.style.display = p.is_approved ? 'none' : 'inline-flex';
    rejectBtn.style.display = p.is_rejected ? 'none' : 'inline-flex';

    document.getElementById('partnerDetailsModal').style.display = 'flex';
}

function closePartnerDetailModal() {
    document.getElementById('partnerDetailsModal').style.display = 'none';
}
</script>


<?php /* ═══════════════════ TAB B: PARTNER ORDERS ═══════════════════ */ ?>
<?php elseif ($activeTab === 'orders'): ?>

<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden;">
    <?php if (empty($partnerOrders)): ?>
        <div style="text-align:center; padding:3rem; color:var(--text-muted);">
            <div style="font-size:3rem;">📭</div>
            <h3>No partner orders yet</h3>
            <p style="font-size:0.9rem;">Orders submitted by partners from their dashboard will appear here.</p>
        </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; font-size:0.88rem;">
        <thead>
            <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Order ID</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Partner</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Client</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Service</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Value</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Status</th>
                <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Date</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($partnerOrders as $o):
            $partnerUser = $usersMap[$o['partner_id']] ?? null;
            $client = $clientsMap[$o['client_id']] ?? null;
        ?>
        <tr style="border-bottom:1px solid #f5f2ec;">
            <td style="padding:0.85rem 1rem;">
                <code style="font-size:0.8rem; font-weight:700; color:var(--primary-accent);"><?php echo htmlspecialchars($o['id']); ?></code>
            </td>
            <td style="padding:0.85rem 1rem;">
                <strong><?php echo htmlspecialchars($partnerUser['name'] ?? '—'); ?></strong><br>
                <small style="color:var(--text-muted);"><?php echo htmlspecialchars($partnerUser['email'] ?? ''); ?></small>
            </td>
            <td style="padding:0.85rem 1rem;">
                <strong><?php echo htmlspecialchars($client['name'] ?? '—'); ?></strong><br>
                <small style="color:var(--text-muted);"><?php echo htmlspecialchars($client['phone'] ?? ''); ?></small>
            </td>
            <td style="padding:0.85rem 1rem;"><?php echo htmlspecialchars($o['service_name']); ?></td>
            <td style="padding:0.85rem 1rem; font-weight:800; color:#27ae60;">₹<?php echo number_format($o['actual_price']??0,0,'.',','); ?></td>
            <td style="padding:0.85rem 1rem;">
                <span style="padding:2px 8px; border-radius:20px; font-size:0.75rem; font-weight:700; background:#FAF9F6; border:1px solid var(--border-color);"><?php echo htmlspecialchars($o['status']??'Enquiry'); ?></span>
            </td>
            <td style="padding:0.85rem 1rem; font-size:0.8rem; color:var(--text-muted);"><?php echo date('d M Y', strtotime($o['created_at']??'now')); ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>

<?php /* ═══════════════════ TAB C: BADGES & COMMISSION ═══════════════════ */ ?>
<?php elseif ($activeTab === 'badges'): ?>

<div style="display:flex; flex-direction:column; gap:1rem;">
<?php if (empty($allPartners)): ?>
    <div style="text-align:center; padding:3rem; background:#fff; border-radius:18px; border:1px solid var(--border-color); color:var(--text-muted);">No partners registered yet.</div>
<?php else: ?>
<?php foreach ($allPartners as $p):
    $pu = $usersMap[$p['user_id']] ?? null;
    $isApproved = !empty($p['is_approved']) || ($p['status']??'') === 'approved';
    $myOrders = array_filter($allOrders, fn($o) => ($o['partner_id']??'') === $p['user_id']);
    $myComm = array_filter($commissions, fn($c) => ($c['partner_id']??'') === $p['user_id']);
    $totalEarned = array_sum(array_column(array_filter($myComm, fn($c)=>!empty($c['is_admin_approved'])), 'commission_amount'));
?>
<div style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.3rem; display:grid; grid-template-columns:1fr auto; gap:1.5rem; align-items:start;">
    <div>
        <div style="display:flex; align-items:center; gap:0.8rem; margin-bottom:0.8rem; flex-wrap:wrap;">
            <strong style="font-size:1rem;"><?php echo htmlspecialchars($pu['name'] ?? '—'); ?></strong>
            <?php echo badgePill($p['badge_tier'] ?? 'bronze'); ?>
            <?php if ($isApproved): ?>
                <span style="background:#d1e7dd; color:#0f5132; padding:2px 8px; border-radius:12px; font-size:0.72rem; font-weight:700;">✅ Active</span>
            <?php else: ?>
                <span style="background:#fff3cd; color:#856404; padding:2px 8px; border-radius:12px; font-size:0.72rem; font-weight:700;">⏳ Pending</span>
            <?php endif; ?>
        </div>
        <div style="font-size:0.82rem; color:var(--text-muted); display:flex; gap:1.5rem; flex-wrap:wrap;">
            <span>📧 <?php echo htmlspecialchars($pu['email'] ?? '—'); ?></span>
            <span>📦 <?php echo count($myOrders); ?> orders</span>
            <span>💰 ₹<?php echo number_format($totalEarned, 0, '.', ','); ?> earned</span>
            <span>📊 <?php echo number_format($p['commission_percentage']??20, 0); ?>% commission</span>
            <span>👥 <?php echo $p['total_approved_clients']??0; ?> approved clients</span>
        </div>
    </div>
    <div>
        <form method="POST" style="display:flex; flex-direction:column; gap:0.5rem; min-width:220px;">
            <input type="hidden" name="update_partner_badge" value="1">
            <input type="hidden" name="partner_id" value="<?php echo htmlspecialchars($p['id']); ?>">
            <div style="display:flex; gap:0.5rem; align-items:center;">
                <label style="font-size:0.78rem; font-weight:700; white-space:nowrap;">Badge:</label>
                <select name="badge_tier" style="font-size:0.82rem; padding:4px 6px; border:1px solid var(--border-color); border-radius:6px; flex:1;">
                    <?php foreach (['bronze','silver','gold','platinum'] as $bt): ?>
                        <option value="<?php echo $bt; ?>" <?php echo (($p['badge_tier']??'bronze') === $bt)?'selected':''; ?>><?php echo ucfirst($bt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex; gap:0.5rem; align-items:center;">
                <label style="font-size:0.78rem; font-weight:700; white-space:nowrap;">Comm %:</label>
                <input type="number" name="commission_percentage" value="<?php echo $p['commission_percentage']??20; ?>" min="5" max="50" step="0.5" style="font-size:0.82rem; padding:4px 6px; border:1px solid var(--border-color); border-radius:6px; width:70px;">
            </div>
            <button type="submit" class="btn btn-primary btn-sm" style="font-size:0.8rem; padding:5px 12px; font-weight:700;">✔ Update</button>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>

<?php /* ═══════════════════ TAB D: RESOURCES ═══════════════════ */ ?>
<?php elseif ($activeTab === 'resources'): ?>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

    <!-- Upload Form -->
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:16px; padding:1.5rem;">
        <h3 style="margin:0 0 1.2rem; font-size:1rem; font-weight:700;">📤 Publish New Resource</h3>
        <form method="POST" action="?tab=resources" enctype="multipart/form-data">
            <input type="hidden" name="add_resource" value="1">
            <div class="form-group" style="margin-bottom:1rem;">
                <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.4rem;">Title *</label>
                <input type="text" name="title" class="form-control" required placeholder="e.g. How to Close Your First Client">
            </div>
            <div class="form-group" style="margin-bottom:1rem;">
                <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.4rem;">Type *</label>
                <select name="content_type" class="form-control" id="resType" onchange="toggleResType()">
                    <option value="text">📝 Text / Guide</option>
                    <option value="pdf">📄 PDF Document</option>
                    <option value="link">🔗 External Link</option>
                    <option value="doc">📃 Word Document</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:1rem;">
                <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.4rem;">Short Description</label>
                <input type="text" name="description" class="form-control" placeholder="Brief summary for partners">
            </div>
            <div id="textArea" style="margin-bottom:1rem;">
                <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.4rem;">Content (HTML allowed)</label>
                <textarea name="content_text" rows="5" class="form-control" placeholder="<h3>Topic</h3><p>Your guide content...</p>"></textarea>
            </div>
            <div id="fileArea" style="display:none; margin-bottom:1rem;">
                <label style="font-size:0.82rem; font-weight:700; display:block; margin-bottom:0.4rem;">Upload File</label>
                <input type="file" name="resource_file" class="form-control" accept=".pdf,.doc,.docx">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; font-weight:700;">Publish Resource</button>
        </form>
    </div>

    <!-- Published Resources -->
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:16px; padding:1.5rem; overflow-y:auto; max-height:600px;">
        <h3 style="margin:0 0 1.2rem; font-size:1rem; font-weight:700;">📚 Published Resources (<?php echo count($resources); ?>)</h3>
        <?php if (empty($resources)): ?>
            <div style="text-align:center; padding:2rem; color:var(--text-muted); font-size:0.9rem;">No resources published yet.</div>
        <?php else: ?>
        <?php foreach ($resources as $r): ?>
        <div style="padding:0.9rem; border:1px solid var(--border-color); border-radius:10px; margin-bottom:0.8rem;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                <div>
                    <div style="font-weight:700; font-size:0.9rem; margin-bottom:0.2rem;"><?php echo htmlspecialchars($r['title']); ?></div>
                    <?php if (!empty($r['description'])): ?>
                    <div style="font-size:0.8rem; color:var(--text-muted); margin-bottom:0.3rem;"><?php echo htmlspecialchars($r['description']); ?></div>
                    <?php endif; ?>
                    <span style="padding:2px 8px; border-radius:10px; font-size:0.72rem; text-transform:uppercase; background:#FAF9F6; border:1px solid var(--border-color); font-weight:700;"><?php echo htmlspecialchars($r['content_type']); ?></span>
                </div>
                <a href="?tab=resources&del_res=<?php echo urlencode($r['id']); ?>" onclick="return confirm('Delete this resource?')" style="color:#c0392b; font-size:0.8rem; font-weight:700; text-decoration:none; white-space:nowrap;">🗑 Delete</a>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php endif; ?>

<script>
function filterPartnerTable() {
    const input = document.getElementById('partnerSearchInput');
    if (!input) return;
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('table tbody tr');
    rows.forEach(tr => {
        const text = tr.innerText.toLowerCase();
        if (text.indexOf(filter) > -1) {
            tr.style.display = '';
        } else {
            tr.style.display = 'none';
        }
    });
}
function toggleResType() {
    const t = document.getElementById('resType').value;
    const tf = document.getElementById('resTextField');
    const ff = document.getElementById('resFileField');
    if (t === 'text') {
        if (tf) tf.style.display = 'block';
        if (ff) ff.style.display = 'none';
    } else {
        if (tf) tf.style.display = 'none';
        if (ff) ff.style.display = 'block';
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
