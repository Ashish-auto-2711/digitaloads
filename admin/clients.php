<?php
define('PAGE_TITLE', 'Unified Clients Directory');
require_once __DIR__ . '/header.php';

// Fetch from Supabase DB
$allClients  = insforge()->select('clients');
$allOrders   = insforge()->select('orders');
$allPartners = insforge()->select('partners');
$allUsers    = insforge()->select('users');

$usersMap = [];
foreach ($allUsers as $u) {
    $usersMap[$u['id']] = $u;
}

$partnerUserMap = [];
foreach ($allPartners as $p) {
    $partnerUserMap[$p['user_id']] = $usersMap[$p['user_id']]['name'] ?? ('Partner ' . $p['id']);
}

$commissions = insforge()->select('partner_commissions');
$commMap = [];
foreach ($commissions as $c) {
    $commMap[$c['order_id']] = $c;
}

$msg = '';

// Handle Delete Lead
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['delete_id'])) {
    $delId = sanitize($_GET['delete_id']);
    insforge()->delete('clients', $delId);
    $msg = "Client record deleted successfully!";
    $allClients = insforge()->select('clients');
}

// Partner Filter Logic
$selectedPartnerFilter = $_GET['partner_filter'] ?? 'all';

$filteredClients = array_filter($allClients, function ($c) use ($selectedPartnerFilter) {
    if ($selectedPartnerFilter === 'all') return true;
    if ($selectedPartnerFilter === 'direct') return empty($c['referred_by_partner_id']);
    return (($c['referred_by_partner_id'] ?? '') === $selectedPartnerFilter);
});
?>

<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size: 1.8rem; margin: 0; font-weight: 800;">👤 Separate Clients Directory</h1>
        <p style="color: var(--text-muted); margin: 0.3rem 0 0;">Search client leads, inspect order details, and filter records by partner source.</p>
    </div>
</div>

<?php if ($msg): ?>
<div style="margin-bottom:1.2rem; padding:0.9rem 1.2rem; border-radius:10px; font-weight:600; font-size:0.9rem; background:rgba(39,174,96,0.12); border:1px solid rgba(39,174,96,0.3); color:#1a7a42;">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- Partner Filter & Search Bar -->
<div style="background:#fff; border-radius:16px; border:1px solid var(--border-color); padding:1.2rem; margin-bottom:1.4rem; box-shadow:0 4px 16px rgba(0,0,0,0.02); display:flex; flex-direction:column; gap:1rem;">
    
    <!-- REAL-TIME CLIENT SEARCH BOX -->
    <div style="background:#FAF9F6; padding:0.7rem 1rem; border-radius:12px; border:1px solid var(--border-color); display:flex; align-items:center; gap:0.8rem;">
        <span style="font-size:1.2rem;">🔍</span>
        <input type="text" id="clientSearchInput" onkeyup="filterClientTable()" placeholder="Type to instant search clients by name, email, phone, package..." style="border:none; padding:0; outline:none; background:transparent; font-size:0.9rem; font-weight:600; width:100%;">
    </div>

    <form method="GET" action="" style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <label style="font-weight: 800; font-size:0.88rem; margin: 0;">Filter by Partner Source:</label>
        <select name="partner_filter" class="form-control" style="max-width: 320px; margin-bottom: 0; padding:0.5rem 0.9rem; font-size:0.85rem; border-radius:10px;" onchange="this.form.submit()">
            <option value="all" <?php echo ($selectedPartnerFilter === 'all') ? 'selected' : ''; ?>>All Clients (Direct + Partner Referred)</option>
            <option value="direct" <?php echo ($selectedPartnerFilter === 'direct') ? 'selected' : ''; ?>>Direct Clients (No Partner)</option>
            <?php foreach ($allPartners as $p): ?>
                <?php $pName = $partnerUserMap[$p['user_id']] ?? 'Partner'; ?>
                <option value="<?php echo $p['user_id']; ?>" <?php echo ($selectedPartnerFilter === $p['user_id']) ? 'selected' : ''; ?>>
                    Partner: <?php echo htmlspecialchars($pName); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <a href="<?php echo APP_URL; ?>/admin/clients.php" class="btn btn-outline btn-sm" style="font-weight:700;">Reset Filter</a>
    </form>
</div>

<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden;">
    <div style="overflow-x:auto;">
        <table id="clientsTable" style="width:100%; border-collapse:collapse; font-size:0.88rem;">
            <thead>
                <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Client Name</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Gmail &amp; Contact</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Service Package</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Partner Source</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Price</th>
                    <th style="padding:0.8rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Order Status</th>
                    <th style="padding:0.8rem 1rem; text-align:right; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($filteredClients)): ?>
                    <tr><td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">No client records found for selected filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($filteredClients as $c): ?>
                        <?php
                            $refPartnerUser = null;
                            if (!empty($c['referred_by_partner_id'])) {
                                $refPartnerUser = $usersMap[$c['referred_by_partner_id']] ?? null;
                            }

                            // Match order
                            $matchedOrders = array_filter($allOrders, function ($o) use ($c) {
                                return $o['client_id'] === $c['id'];
                            });
                            $ord = reset($matchedOrders) ?: ['id' => 'n/a', 'service_name' => $c['service_type'] ?? 'General Inquiry', 'actual_price' => 15000, 'status' => 'Pending Verification'];
                        ?>
                        <tr style="border-bottom:1px solid #f5f2ec;">
                            <td style="padding:0.85rem 1rem;">
                                <strong style="font-size:0.92rem; color:var(--text-color);"><?php echo htmlspecialchars($c['name']); ?></strong>
                            </td>
                            <td style="padding:0.85rem 1rem;">
                                <a href="mailto:<?php echo htmlspecialchars($c['email']); ?>" style="color:var(--primary-accent); font-weight:700; text-decoration:none;">📧 <?php echo htmlspecialchars($c['email']); ?></a><br>
                                <small style="color:var(--text-muted);">📱 <?php echo htmlspecialchars($c['phone'] ?? 'N/A'); ?></small>
                            </td>
                            <td style="padding:0.85rem 1rem; font-weight:600;">
                                <?php echo htmlspecialchars($ord['service_name']); ?>
                            </td>
                            <td style="padding:0.85rem 1rem;">
                                <?php if ($refPartnerUser): ?>
                                    <span class="badge-sticker badge-sales-god" style="font-size:0.7rem; padding:2px 8px; margin-bottom:4px; display:inline-block;">🤝 REFERRED BY PARTNER</span><br>
                                    <strong style="font-size:0.85rem; color:var(--text-color);"><?php echo htmlspecialchars($refPartnerUser['name']); ?></strong><br>
                                    <small style="color:var(--primary-accent); font-weight:700;">📧 <?php echo htmlspecialchars($refPartnerUser['email']); ?></small>
                                <?php else: ?>
                                    <span class="badge-sticker badge-bronze" style="font-size:0.7rem; padding:2px 8px;">👤 Direct Client</span>
                                <?php endif; ?>
                            </td>

                            <td style="padding:0.85rem 1rem; font-weight:900; color:#27ae60;">
                                <?php echo formatINR($ord['actual_price']); ?>
                            </td>
                            <td style="padding:0.85rem 1rem;">
                                <span style="padding: 3px 8px; border-radius: 12px; font-size: 0.78rem; font-weight: bold; background: #FAF9F6; border: 1px solid var(--border-color);">
                                    <?php echo htmlspecialchars($ord['status']); ?>
                                </span>
                            </td>
                            <td style="padding:0.85rem 1rem; text-align:right;">
                                <a href="?action=delete&delete_id=<?php echo $c['id']; ?>" onclick="return confirm('Delete this client record?')" class="btn btn-outline btn-sm" style="color: #c0392b; border-color: #c0392b; font-size: 0.72rem; padding: 2px 6px;">
                                    🗑️ Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterClientTable() {
    const input = document.getElementById('clientSearchInput');
    const filter = input.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#clientsTable tbody tr');
    rows.forEach(tr => {
        const text = tr.innerText.toLowerCase();
        if (text.indexOf(filter) > -1) {
            tr.style.display = '';
        } else {
            tr.style.display = 'none';
        }
    });
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
