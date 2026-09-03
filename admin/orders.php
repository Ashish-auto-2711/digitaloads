<?php
define('PAGE_TITLE', 'Orders Management');
require_once __DIR__ . '/header.php';

$activeTab = sanitize($_GET['tab'] ?? 'partners'); // 'all', 'clients', 'partners'

// Fetch data from Supabase DB
$allOrders   = insforge()->select('orders');
$allClients  = insforge()->select('clients');
$allPartners = insforge()->select('partners');
$allUsers    = insforge()->select('users');

// Maps for quick lookup
$clientsMap = [];
foreach ($allClients as $c) $clientsMap[$c['id']] = $c;

$partnersMap = [];
foreach ($allPartners as $p) {
    $partnersMap[$p['id']] = $p;
    if (!empty($p['user_id'])) {
        $partnersMap[$p['user_id']] = $p;
    }
}

$usersMap = [];
foreach ($allUsers as $u) $usersMap[$u['id']] = $u;

/**
 * Helper to resolve Partner User & Partner Record for any order
 */
function resolveOrderPartnerData($o, $clientsMap, $partnersMap, $usersMap) {
    $pUser = null;
    $partnerRec = null;

    // 1. Check partner_id on order
    if (!empty($o['partner_id'])) {
        $pid = $o['partner_id'];
        if (isset($partnersMap[$pid])) {
            $partnerRec = $partnersMap[$pid];
            $pUser = $usersMap[$partnerRec['user_id']] ?? null;
        } elseif (isset($usersMap[$pid])) {
            $pUser = $usersMap[$pid];
            $partnerRec = $partnersMap[$pid] ?? null;
        }
    }

    // 2. Fallback: Check client's referred_by_partner_id
    if (!$pUser && !empty($o['client_id']) && isset($clientsMap[$o['client_id']])) {
        $c = $clientsMap[$o['client_id']];
        if (!empty($c['referred_by_partner_id'])) {
            $refId = $c['referred_by_partner_id'];
            if (isset($usersMap[$refId])) {
                $pUser = $usersMap[$refId];
                $partnerRec = $partnersMap[$refId] ?? null;
            } elseif (isset($partnersMap[$refId])) {
                $partnerRec = $partnersMap[$refId];
                $pUser = $usersMap[$partnerRec['user_id']] ?? null;
            }
        }
    }

    return [$pUser, $partnerRec];
}

/**
 * Helper to render status badge HTML
 */
if (!function_exists('statusBadge')) {
    function statusBadge($status) {
        $status = trim($status ?: 'Pending Verification');
        $bg = '#e2e8f0'; $color = '#475569';
        if ($status === 'Completed') { $bg = '#d1fae5'; $color = '#065f46'; }
        elseif ($status === 'In Progress') { $bg = '#dbeafe'; $color = '#1e40af'; }
        elseif ($status === 'Contacted') { $bg = '#fef3c7'; $color = '#92400e'; }
        elseif ($status === 'Pending Verification' || $status === 'Pending') { $bg = '#ffedd5'; $color = '#9a3412'; }
        elseif ($status === 'Cancelled') { $bg = '#fee2e2'; $color = '#991b1b'; }
        return '<span style="display:inline-block; padding:4px 10px; border-radius:12px; font-size:0.72rem; font-weight:800; background:'.$bg.'; color:'.$color.'; text-transform:uppercase; white-space:nowrap;">' . htmlspecialchars($status) . '</span>';
    }
}

// Sort orders newest first
usort($allOrders, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

// Separate Partner vs Client Orders using helper
$partnerOrders = [];
$clientOrders = [];

foreach ($allOrders as $o) {
    list($pu, $pr) = resolveOrderPartnerData($o, $clientsMap, $partnersMap, $usersMap);
    if ($pu) {
        $partnerOrders[] = $o;
    } else {
        $clientOrders[] = $o;
    }
}

if ($activeTab === 'clients') {
    $filteredOrders = $clientOrders;
} elseif ($activeTab === 'all') {
    $filteredOrders = $allOrders;
} else {
    // Default: 'partners' tab
    $filteredOrders = $partnerOrders;
}

$msg = '';
$msgType = '';

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status'])) {
    $oid = sanitize($_POST['order_id'] ?? '');
    $newStatus = sanitize($_POST['new_status'] ?? '');

    $validStatuses = ['Pending Verification', 'Contacted', 'In Progress', 'Completed', 'Cancelled'];
    if ($oid && in_array($newStatus, $validStatuses)) {
        insforge()->update('orders', $oid, ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);
        $msg = "Order $oid status updated to: $newStatus";
        $msgType = 'success';
    }
    
    // Refresh orders list
    $allOrders = insforge()->select('orders');
    usort($allOrders, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    
    $partnerOrders = [];
    $clientOrders = [];
    foreach ($allOrders as $o) {
        list($pu, $pr) = resolveOrderPartnerData($o, $clientsMap, $partnersMap, $usersMap);
        if ($pu) $partnerOrders[] = $o;
        else $clientOrders[] = $o;
    }

    if ($activeTab === 'clients') $filteredOrders = $clientOrders;
    elseif ($activeTab === 'all') $filteredOrders = $allOrders;
    else $filteredOrders = $partnerOrders;
}

// Handle Order Deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['del'])) {
    $delId = sanitize($_GET['del']);
    insforge()->delete('orders', $delId);
    $msg = "Order $delId deleted successfully.";
    $msgType = 'warning';
    
    $allOrders = insforge()->select('orders');
    usort($allOrders, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    
    $partnerOrders = [];
    $clientOrders = [];
    foreach ($allOrders as $o) {
        list($pu, $pr) = resolveOrderPartnerData($o, $clientsMap, $partnersMap, $usersMap);
        if ($pu) $partnerOrders[] = $o;
        else $clientOrders[] = $o;
    }

    if ($activeTab === 'clients') $filteredOrders = $clientOrders;
    elseif ($activeTab === 'all') $filteredOrders = $allOrders;
    else $filteredOrders = $partnerOrders;
}

// Stats
$totalOrders = count($allOrders);
?>

<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size: 1.8rem; margin: 0; font-weight: 800;">🛒 Orders &amp; Partner Referrals Hub</h1>
        <p style="color: var(--text-muted); margin: 0.3rem 0 0;">Inspect orders, verify partner attributions, payout commissions, and update fulfillment statuses.</p>
    </div>
</div>

<?php if ($msg): ?>
<div style="margin-bottom:1.2rem; padding:0.9rem 1.2rem; border-radius:10px; font-weight:600; font-size:0.9rem;
    background:<?php echo $msgType==='success'?'rgba(39,174,96,0.12)':'rgba(230,126,34,0.12)'; ?>;
    border:1px solid <?php echo $msgType==='success'?'rgba(39,174,96,0.3)':'rgba(230,126,34,0.3)'; ?>;
    color:<?php echo $msgType==='success'?'#1a7a42':'#935116'; ?>;">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- STATS SUMMARY CARDS -->
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.2rem; margin-bottom:1.8rem;">
    <div style="background:#fff; border-radius:16px; border:1px solid var(--border-color); padding:1.2rem; box-shadow:0 4px 16px rgba(0,0,0,0.02);">
        <div style="font-size:0.78rem; font-weight:800; color:var(--text-muted); text-transform:uppercase;">Total Orders</div>
        <div style="font-size:1.8rem; font-weight:900; color:var(--text-color); margin-top:0.3rem;"><?php echo $totalOrders; ?></div>
    </div>

    <div style="background:#fff; border-radius:16px; border:1px solid var(--border-color); padding:1.2rem; box-shadow:0 4px 16px rgba(0,0,0,0.02);">
        <div style="font-size:0.78rem; font-weight:800; color:var(--primary-accent); text-transform:uppercase;">Partner Orders</div>
        <div style="font-size:1.8rem; font-weight:900; color:var(--primary-accent); margin-top:0.3rem;"><?php echo count($partnerOrders); ?></div>
    </div>

    <div style="background:#fff; border-radius:16px; border:1px solid var(--border-color); padding:1.2rem; box-shadow:0 4px 16px rgba(0,0,0,0.02);">
        <div style="font-size:0.78rem; font-weight:800; color:#27ae60; text-transform:uppercase;">Direct Web Orders</div>
        <div style="font-size:1.8rem; font-weight:900; color:#27ae60; margin-top:0.3rem;"><?php echo count($clientOrders); ?></div>
    </div>
</div>

<!-- 3-TAB FILTER SWITCHER -->
<div style="display:flex; gap:0.6rem; margin-bottom:1.5rem; border-bottom:2px solid var(--border-color); padding-bottom:0.8rem; flex-wrap:wrap;">
    <a href="<?php echo APP_URL; ?>/admin/orders.php?tab=partners" 
       class="btn <?php echo ($activeTab === 'partners') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.6rem 1.4rem;">
        🤝 Partner Submitted Orders (<?php echo count($partnerOrders); ?>)
    </a>
    <a href="<?php echo APP_URL; ?>/admin/orders.php?tab=clients" 
       class="btn <?php echo ($activeTab === 'clients') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.6rem 1.4rem;">
        👤 Direct Client Orders (<?php echo count($clientOrders); ?>)
    </a>
    <a href="<?php echo APP_URL; ?>/admin/orders.php?tab=all" 
       class="btn <?php echo ($activeTab === 'all') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.6rem 1.4rem;">
        📋 All Orders Combined (<?php echo $totalOrders; ?>)
    </a>
</div>

<style>
.order-table-container {
    background: #FFFFFF;
    border-radius: 20px;
    border: 1px solid var(--border-color, #e2e8f0);
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}
.order-table-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.order-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 980px;
    font-size: 0.88rem;
    text-align: left;
}
.order-table th {
    background: #f8fafc;
    color: #475569;
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 1.1rem 1.2rem;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}
.order-table td {
    padding: 1.1rem 1.2rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    color: #334155;
    line-height: 1.5;
}
.order-table tr:last-child td {
    border-bottom: none;
}
.order-table tr:hover td {
    background: #fafafa;
}
.order-cell-info {
    max-width: 200px;
    word-break: break-word;
}
</style>

<!-- ORDERS TABLE LIST -->
<?php if (empty($filteredOrders)): ?>
    <div style="text-align:center; padding:3rem; background:#FFFFFF; border-radius:20px; border:1px solid var(--border-color); color:var(--text-muted);">
        <div style="font-size:3rem; margin-bottom:1rem;">📭</div>
        <h3 style="margin:0 0 0.5rem; color:var(--text-color);">No Orders Found</h3>
        <p style="margin:0;">No orders found in the <strong><?php echo htmlspecialchars($activeTab); ?></strong> filter section.</p>
    </div>
<?php else: ?>
    <div class="order-table-container">
        <div class="order-table-scroll">
            <table class="order-table">
                <thead>
                    <tr>
                        <th style="width:110px;">Order ID</th>
                        <th style="min-width:140px;">Service Package</th>
                        <th style="min-width:180px;">Client Details</th>
                        <th style="min-width:190px;">Source / Partner Referral</th>
                        <th style="width:120px;">Total Payable</th>
                        <th style="width:140px;">Status</th>
                        <th style="width:110px;">Date</th>
                        <th style="text-align:right; width:130px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filteredOrders as $o):
                        $client = $clientsMap[$o['client_id']] ?? null;
                        list($pUser, $partner) = resolveOrderPartnerData($o, $clientsMap, $partnersMap, $usersMap);
                    ?>
                    <tr>
                        <td>
                            <code style="font-size:0.82rem; font-weight:800; color:var(--primary-accent); background:#f1f5f9; padding:3px 7px; border-radius:6px;">
                                <?php echo htmlspecialchars($o['id']); ?>
                            </code>
                        </td>
                        <td>
                            <strong style="font-size:0.9rem; color:#1e293b;"><?php echo htmlspecialchars($o['service_name']); ?></strong>
                        </td>
                        <td class="order-cell-info">
                            <strong style="color:#0f172a; font-size:0.88rem;"><?php echo htmlspecialchars($client['name'] ?? 'Direct Client'); ?></strong><br>
                            <span style="color:#64748b; font-size:0.78rem; display:block; margin-top:2px;">📧 <?php echo htmlspecialchars($client['email'] ?? 'N/A'); ?></span>
                            <span style="color:#64748b; font-size:0.78rem; display:block;">📱 <?php echo htmlspecialchars($client['phone'] ?? 'N/A'); ?></span>
                        </td>
                        <td class="order-cell-info">
                            <?php if ($pUser): ?>
                                <span class="badge-sticker badge-sales-god" style="font-size:0.68rem; padding:2px 8px; margin-bottom:4px; display:inline-block; border-radius:10px;">
                                    🤝 PARTNER ORDER
                                </span><br>
                                <strong style="font-size:0.85rem; color:#0f172a;"><?php echo htmlspecialchars($pUser['name']); ?></strong><br>
                                <span style="color:var(--primary-accent); font-weight:700; font-size:0.78rem; display:block; margin-top:2px;">📧 <?php echo htmlspecialchars($pUser['email']); ?></span>
                            <?php else: ?>
                                <span class="badge-sticker badge-bronze" style="font-size:0.68rem; padding:2px 8px; border-radius:10px;">
                                    👤 CLIENT DIRECT
                                </span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight:900; color:#16a34a; font-size:0.95rem; white-space:nowrap;">
                            <?php echo formatINR($o['actual_price'] ?? 0); ?>
                        </td>
                        <td>
                            <?php echo statusBadge($o['status'] ?? 'Pending Verification'); ?>
                        </td>
                        <td style="font-size:0.8rem; color:#64748b; white-space:nowrap;">
                            <?php echo date('d M Y', strtotime($o['created_at'] ?? 'now')); ?>
                        </td>
                        <td style="text-align:right;">
                            <div style="display:flex; justify-content:flex-end; gap:0.4rem; white-space:nowrap;">
                                <button type="button" onclick="openOrderModal('<?php echo $o['id']; ?>')" class="btn btn-primary btn-sm" style="font-size:0.75rem; padding:5px 10px; font-weight:800; border-radius:8px;">
                                    👁️ View
                                </button>
                                <a href="?action=delete&del=<?php echo urlencode($o['id']); ?>&tab=<?php echo urlencode($activeTab); ?>" 
                                   onclick="return confirm('Delete order #<?php echo $o['id']; ?>?')" 
                                   class="btn btn-outline btn-sm" 
                                   style="color:#dc2626; border-color:#fca5a5; font-size:0.75rem; padding:5px 8px; border-radius:8px;">
                                    🗑️
                                </a>
                            </div>

                            <!-- 👁️ FULL DETAILS MODAL POPUP FOR EACH ORDER -->
                            <div id="orderModal_<?php echo $o['id']; ?>" class="order-detail-modal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.75); backdrop-filter:blur(6px); z-index:999999; align-items:center; justify-content:center; padding:1rem; box-sizing:border-box;">
                                <div style="background:#FFFFFF; border-radius:24px; max-width:680px; width:100%; max-height:88vh; overflow-y:auto; padding:2.2rem 2rem; box-shadow:0 24px 60px rgba(0,0,0,0.4); text-align:left; position:relative; box-sizing:border-box; color:var(--text-color);">
                                    <button type="button" onclick="closeOrderModal('<?php echo $o['id']; ?>')" style="position:absolute; top:1.2rem; right:1.4rem; background:none; border:none; font-size:1.4rem; font-weight:800; cursor:pointer; color:var(--text-muted);">✕</button>

                                    <div style="display:flex; align-items:center; gap:0.6rem; margin-bottom:0.5rem;">
                                        <span class="badge-sticker <?php echo $pUser ? 'badge-sales-god' : 'badge-bronze'; ?>" style="font-size:0.75rem;">
                                            <?php echo $pUser ? '🤝 PARTNER SUBMITTED ORDER' : '👤 CLIENT DIRECT ORDER'; ?>
                                        </span>
                                        <?php echo statusBadge($o['status'] ?? 'Pending Verification'); ?>
                                    </div>

                                    <h2 style="font-size:1.5rem; font-weight:900; margin:0 0 0.2rem 0; color:var(--text-color);">
                                        Order #<?php echo htmlspecialchars($o['id']); ?>
                                    </h2>
                                    <p style="color:var(--text-muted); font-size:0.85rem; margin:0 0 1.5rem 0;">
                                        Package: <strong style="color:var(--primary-accent);"><?php echo htmlspecialchars($o['service_name']); ?></strong> &nbsp;|&nbsp; Submitted: <?php echo date('d M Y, h:i A', strtotime($o['created_at']??'now')); ?>
                                    </p>

                                    <!-- SECTION 1: CLIENT DETAILS -->
                                    <div style="background:#FAF9F6; border:1px solid var(--border-color); border-radius:16px; padding:1.2rem; margin-bottom:1.2rem;">
                                        <div style="font-size:0.75rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.6rem;">👤 Client Profile Details</div>
                                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem; font-size:0.88rem;">
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Full Name:</span><br>
                                                <strong><?php echo htmlspecialchars($client['name'] ?? 'N/A'); ?></strong>
                                            </div>
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Email Address:</span><br>
                                                <strong><?php echo htmlspecialchars($client['email'] ?? 'N/A'); ?></strong>
                                            </div>
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Phone / WhatsApp:</span><br>
                                                <strong><?php echo htmlspecialchars($client['phone'] ?? 'N/A'); ?></strong>
                                            </div>
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Company Name:</span><br>
                                                <strong><?php echo htmlspecialchars($client['company_name'] ?? 'Individual'); ?></strong>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SECTION 2: PARTNER DETAILS (IF PARTNER ORDER) -->
                                    <?php if ($pUser): ?>
                                    <div style="background:rgba(217,119,87,0.06); border:1px dashed var(--primary-accent); border-radius:16px; padding:1.2rem; margin-bottom:1.2rem;">
                                        <div style="font-size:0.75rem; font-weight:800; color:var(--primary-accent); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.6rem;">🤝 Referring Partner Info</div>
                                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem; font-size:0.88rem;">
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Partner Name:</span><br>
                                                <strong style="color:var(--text-color); font-size:0.92rem;"><?php echo htmlspecialchars($pUser['name']); ?></strong>
                                            </div>
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Partner Email:</span><br>
                                                <strong style="color:var(--primary-accent);"><?php echo htmlspecialchars($pUser['email']); ?></strong>
                                            </div>
                                            <?php if ($partner): ?>
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Commission Tier:</span><br>
                                                <strong style="color:#27ae60;"><?php echo number_format($partner['commission_percentage']??20,0); ?>% Margin Rate</strong>
                                            </div>
                                            <div>
                                                <span style="color:var(--text-muted); font-size:0.78rem;">Estimated Payout:</span><br>
                                                <strong style="color:#27ae60;"><?php echo formatINR(($o['actual_price'] ?? 0) * (($partner['commission_percentage']??20)/100)); ?></strong>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <!-- SECTION 3: BILLING & FINANCIAL BREAKDOWN -->
                                    <div style="background:#FAF9F6; border:1px solid var(--border-color); border-radius:16px; padding:1.2rem; margin-bottom:1.5rem;">
                                        <div style="font-size:0.75rem; font-weight:800; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.6rem;">💰 Financial &amp; Price Breakdown</div>
                                        <div style="display:flex; justify-content:space-between; padding:0.4rem 0; font-size:0.88rem;">
                                            <span style="color:var(--text-muted);">Package Price (Subtotal):</span>
                                            <strong><?php echo formatINR($o['subtotal'] ?? 0); ?></strong>
                                        </div>
                                        <div style="display:flex; justify-content:space-between; padding:0.4rem 0; font-size:0.88rem;">
                                            <span style="color:var(--text-muted);">GST Tax @ 18%:</span>
                                            <strong>+<?php echo formatINR($o['gst_amount'] ?? 0); ?></strong>
                                        </div>
                                        <div style="display:flex; justify-content:space-between; padding:0.6rem 0 0 0; border-top:2px solid var(--border-color); font-size:1.1rem; font-weight:900; margin-top:0.4rem;">
                                            <span>Grand Total Payable:</span>
                                            <span style="color:#27ae60;"><?php echo formatINR($o['actual_price'] ?? 0); ?></span>
                                        </div>
                                    </div>

                                    <!-- SECTION 4: UPDATE STATUS FORM -->
                                    <form method="POST" action="" style="display:flex; gap:0.8rem; align-items:center; background:#FAF9F6; padding:1rem; border-radius:14px; border:1px solid var(--border-color);">
                                        <input type="hidden" name="update_order_status" value="1">
                                        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($o['id']); ?>">
                                        <label style="font-size:0.82rem; font-weight:800; color:var(--text-color);">Update Status:</label>
                                        <select name="new_status" class="form-control" style="margin-bottom:0; flex:1; padding:0.6rem 0.8rem; font-size:0.88rem; border-radius:8px;">
                                            <?php foreach (['Pending Verification', 'Contacted', 'In Progress', 'Completed', 'Cancelled'] as $s): ?>
                                                <option value="<?php echo $s; ?>" <?php echo (($o['status'] ?? '') === $s) ? 'selected' : ''; ?>><?php echo $s; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm" style="font-weight:800; padding:0.6rem 1.2rem; border-radius:8px;">
                                            Save Status ➔
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<script>
function openOrderModal(id) {
    const m = document.getElementById('orderModal_' + id);
    if (m) m.style.display = 'flex';
}
function closeOrderModal(id) {
    const m = document.getElementById('orderModal_' + id);
    if (m) m.style.display = 'none';
}
window.onclick = function(event) {
    if (event.target.classList.contains('order-detail-modal')) {
        event.target.style.display = 'none';
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
