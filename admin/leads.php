<?php
define('PAGE_TITLE', 'Shared Leads Pool');
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../includes/leads_helper.php';

$msg = '';
$msgType = 'success';

// ─── 1. HANDLE CSV IMPORT BY ADMIN ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import_csv') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = 'Security token expired. Please refresh and try again.';
        $msgType = 'error';
    } elseif (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['csv_file']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['csv_file']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'csv') {
            $msg = 'Please upload a valid .csv file.';
            $msgType = 'error';
        } else {
            $impRes = importLeadsFromCsv($tmpName, $currentUser['name'] . ' (Admin)');
            $msg = $impRes['message'];
            $msgType = $impRes['success'] ? 'success' : 'error';
        }
    } else {
        $msg = 'Please select a CSV file to upload.';
        $msgType = 'error';
    }
}

// ─── 2. HANDLE STATUS UPDATE BY ADMIN ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_lead_status') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = 'Security token expired. Please try again.';
        $msgType = 'error';
    } else {
        $leadId    = sanitize($_POST['lead_id'] ?? '');
        $newStatus = sanitize($_POST['status'] ?? 'pending');
        $notes     = sanitize($_POST['notes'] ?? '');

        $validStatuses = ['pending', 'contacted', 'in_progress', 'converted', 'failed', 'no_pickup'];
        if ($leadId && in_array($newStatus, $validStatuses)) {
            $updateData = [
                'status' => $newStatus,
                'notes'  => !empty($notes) ? $notes : 'Updated by Admin'
            ];
            insforge()->update('shared_leads', $leadId, $updateData);
            $msg = "Lead status updated to '" . str_replace('_', ' ', strtoupper($newStatus)) . "'!";
        }
    }
}

// ─── 3. HANDLE DELETE LEAD BY ADMIN ───────────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['lead_id'])) {
    $delId = sanitize($_GET['lead_id']);
    insforge()->delete('shared_leads', $delId);
    $msg = "Lead record deleted from shared pool.";
    $msgType = 'warning';
}

// ─── 4. FETCH ALL LEADS FROM INSFORGE ──────────────────────────────────────────
$allLeads = insforge()->select('shared_leads');
if (!is_array($allLeads)) {
    $allLeads = [];
}

// Sort by created_at DESC
usort($allLeads, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

// Filter tab logic
$activeTab = sanitize($_GET['tab'] ?? 'all');
if ($activeTab !== 'all') {
    $filteredLeads = array_values(array_filter($allLeads, function($l) use ($activeTab) {
        return ($l['status'] ?? 'pending') === $activeTab;
    }));
} else {
    $filteredLeads = $allLeads;
}

$pendingCount    = count(array_filter($allLeads, fn($l) => ($l['status']??'pending') === 'pending'));
$inProgressCount = count(array_filter($allLeads, fn($l) => ($l['status']??'') === 'in_progress'));
$contactedCount  = count(array_filter($allLeads, fn($l) => ($l['status']??'') === 'contacted'));
$noPickupCount   = count(array_filter($allLeads, fn($l) => ($l['status']??'') === 'no_pickup'));
$convertedCount  = count(array_filter($allLeads, fn($l) => ($l['status']??'') === 'converted'));
$failedCount     = count(array_filter($allLeads, fn($l) => ($l['status']??'') === 'failed'));
?>

<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:1.8rem; margin:0; font-weight:800; color:var(--text-color);">
            📋 Shared Leads Pool Management
        </h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0; font-size:0.92rem;">
            Import lead databases via CSV, assign partners, monitor status, and manage the master pool.
        </p>
    </div>
    
    <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
        <button type="button" onclick="openAdminLeadCsvModal()" class="btn btn-primary btn-sm" style="font-weight:700; font-size:0.85rem; padding:0.6rem 1.2rem;">
            📥 Import CSV Leads
        </button>
    </div>
</div>

<?php if ($msg): ?>
<div style="margin-bottom:1.2rem; padding:0.9rem 1.2rem; border-radius:12px; font-weight:600; font-size:0.9rem;
    background:<?php echo $msgType==='success'?'rgba(39,174,96,0.12)':($msgType==='warning'?'rgba(243,156,18,0.12)':'rgba(231,76,60,0.12)'); ?>;
    border:1px solid <?php echo $msgType==='success'?'rgba(39,174,96,0.3)':($msgType==='warning'?'rgba(243,156,18,0.3)':'rgba(231,76,60,0.3)'); ?>;
    color:<?php echo $msgType==='success'?'#1a7a42':($msgType==='warning'?'#b7950b':'#c0392b'); ?>;">
    <?php echo htmlspecialchars($msg); ?>
</div>
<?php endif; ?>

<!-- 📥 INLINE QUICK CSV UPLOAD BOX -->
<div style="margin-bottom:1.5rem; background:#FFFFFF; padding:1.2rem; border-radius:16px; border:1px solid var(--border-color); box-shadow:0 4px 16px rgba(0,0,0,0.02);">
    <details>
        <summary style="font-weight:800; font-size:0.95rem; cursor:pointer; color:var(--text-color); outline:none;">
            📥 Quick CSV Upload (Click to Expand / Upload Master Lead Databases)
        </summary>
        <form action="" method="POST" enctype="multipart/form-data" style="margin-top:1rem;">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <input type="hidden" name="action" value="import_csv">
            <div style="display:flex; gap:0.8rem; align-items:center; flex-wrap:wrap;">
                <input type="file" name="csv_file" accept=".csv" required style="padding:0.5rem; border:1px solid var(--border-color); border-radius:10px; font-size:0.85rem; flex:1; min-width:240px;">
                <button type="submit" class="btn btn-primary btn-sm" style="font-weight:800; padding:0.6rem 1.4rem;">Upload &amp; Import Leads 🚀</button>
            </div>
            <small style="color:var(--text-muted); display:block; margin-top:0.5rem;">Expected columns: <code>Name, Email, Phone, Location, Niche</code></small>
        </form>
    </details>
</div>

<!-- 🔍 SEARCH BAR & FILTER TABS -->
<div style="margin-bottom:1.2rem; background:#fff; padding:0.75rem 1rem; border-radius:14px; border:1px solid var(--border-color); display:flex; align-items:center; gap:0.8rem; box-shadow:0 4px 16px rgba(0,0,0,0.02);">
    <span style="font-size:1.2rem;">🔍</span>
    <input type="text" id="adminLeadSearchInput" onkeyup="filterAdminLeadTable()" placeholder="Search leads by name, email, phone, location, niche, assigned partner, status..." style="border:none; padding:0; outline:none; background:transparent; font-size:0.9rem; font-weight:600; width:100%;">
</div>

<!-- Filter Tabs -->
<div style="display:flex; gap:0.4rem; margin-bottom:1.5rem; flex-wrap:wrap;">
    <a href="?tab=all" style="padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700; text-decoration:none; border:1.5px solid var(--border-color); color:<?php echo $activeTab==='all'?'#fff':'var(--text-muted)'; ?>; background:<?php echo $activeTab==='all'?'var(--text-color)':'#fff'; ?>;">
        All Pool Leads (<?php echo count($allLeads); ?>)
    </a>
    <a href="?tab=pending" style="padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700; text-decoration:none; border:1.5px solid var(--border-color); color:<?php echo $activeTab==='pending'?'#fff':'#856404'; ?>; background:<?php echo $activeTab==='pending'?'#f39c12':'#fff'; ?>;">
        ⏳ Pending (<?php echo $pendingCount; ?>)
    </a>
    <a href="?tab=in_progress" style="padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700; text-decoration:none; border:1.5px solid var(--border-color); color:<?php echo $activeTab==='in_progress'?'#fff':'#6d28d9'; ?>; background:<?php echo $activeTab==='in_progress'?'#8b5cf6':'#fff'; ?>;">
        ⚡ In Progress (<?php echo $inProgressCount; ?>)
    </a>
    <a href="?tab=contacted" style="padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700; text-decoration:none; border:1.5px solid var(--border-color); color:<?php echo $activeTab==='contacted'?'#fff':'#1d4ed8'; ?>; background:<?php echo $activeTab==='contacted'?'#3b82f6':'#fff'; ?>;">
        📞 Contacted (<?php echo $contactedCount; ?>)
    </a>
    <a href="?tab=no_pickup" style="padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700; text-decoration:none; border:1.5px solid var(--border-color); color:<?php echo $activeTab==='no_pickup'?'#fff':'#c2410c'; ?>; background:<?php echo $activeTab==='no_pickup'?'#f97316':'#fff'; ?>;">
        📵 No Pickup/Reply (<?php echo $noPickupCount; ?>)
    </a>
    <a href="?tab=converted" style="padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700; text-decoration:none; border:1.5px solid var(--border-color); color:<?php echo $activeTab==='converted'?'#fff':'#0f5132'; ?>; background:<?php echo $activeTab==='converted'?'#27ae60':'#fff'; ?>;">
        🎉 Converted (<?php echo $convertedCount; ?>)
    </a>
    <a href="?tab=failed" style="padding:0.5rem 1rem; border-radius:10px; font-size:0.85rem; font-weight:700; text-decoration:none; border:1.5px solid var(--border-color); color:<?php echo $activeTab==='failed'?'#fff':'#721c24'; ?>; background:<?php echo $activeTab==='failed'?'#e74c3c':'#fff'; ?>;">
        ❌ Failed (<?php echo $failedCount; ?>)
    </a>
</div>

<!-- LEADS TABLE -->
<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden; box-shadow:0 6px 24px rgba(0,0,0,0.03);">
    <?php if (empty($filteredLeads)): ?>
        <div style="text-align:center; padding:3.5rem 1rem; color:var(--text-muted);">
            <div style="font-size:3rem; margin-bottom:1rem;">📭</div>
            <h3 style="margin:0 0 0.5rem 0; color:var(--text-color);">No Leads Found</h3>
            <p style="font-size:0.9rem; margin:0;">Import a CSV file to add leads into the pool.</p>
        </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
        <table id="adminLeadSearchTable" style="width:100%; border-collapse:collapse; font-size:0.88rem;">
            <thead>
                <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                    <th style="padding:0.9rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Lead Candidate</th>
                    <th style="padding:0.9rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Contact Details</th>
                    <th style="padding:0.9rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Location &amp; Niche</th>
                    <th style="padding:0.9rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Current Status</th>
                    <th style="padding:0.9rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Assigned Partner</th>
                    <th style="padding:0.9rem 1rem; text-align:left; font-size:0.75rem; text-transform:uppercase; color:var(--text-muted);">Admin Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($filteredLeads as $lead): ?>
                <tr style="border-bottom:1px solid #f5f2ec;">
                    <td style="padding:0.9rem 1rem;">
                        <strong style="color:var(--text-color); font-size:0.95rem; display:block;">
                            <?php echo htmlspecialchars($lead['name'] ?? '—'); ?>
                        </strong>
                        <small style="color:var(--text-muted);">Imported by: <?php echo htmlspecialchars($lead['imported_by_name'] ?? 'Admin'); ?></small>
                    </td>
                    <td style="padding:0.9rem 1rem;">
                        <?php if (!empty($lead['email'])): ?>
                            <div>📧 <a href="mailto:<?php echo htmlspecialchars($lead['email']); ?>" style="color:var(--primary-accent);"><?php echo htmlspecialchars($lead['email']); ?></a></div>
                        <?php endif; ?>
                        <?php if (!empty($lead['phone'])): ?>
                            <div style="margin-top:2px;">📞 <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $lead['phone']); ?>" target="_blank" style="color:#27ae60; font-weight:700;"><?php echo htmlspecialchars($lead['phone']); ?></a></div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:0.9rem 1rem;">
                        <span style="font-weight:600; display:block;">📍 <?php echo htmlspecialchars($lead['location'] ?? '—'); ?></span>
                        <span style="font-size:0.8rem; color:var(--text-muted);">🎯 <?php echo htmlspecialchars($lead['niche'] ?? '—'); ?></span>
                    </td>
                    <td style="padding:0.9rem 1rem;">
                        <?php echo renderLeadStatusBadge($lead['status'] ?? 'pending'); ?>
                    </td>
                    <td style="padding:0.9rem 1rem;">
                        <?php if (!empty($lead['assigned_partner_name'])): ?>
                            <span style="font-weight:700; color:var(--text-color);">👤 <?php echo htmlspecialchars($lead['assigned_partner_name']); ?></span>
                            <?php if (!empty($lead['notes'])): ?>
                                <br><small style="color:var(--text-muted); font-style:italic;">"<?php echo htmlspecialchars($lead['notes']); ?>"</small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color:var(--text-muted); font-size:0.82rem;">Unassigned</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:0.9rem 1rem;">
                        <div style="display:flex; gap:0.4rem; align-items:center; flex-wrap:wrap;">
                            <form action="" method="POST" style="display:inline-block;">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="action" value="update_lead_status">
                                <input type="hidden" name="lead_id" value="<?php echo htmlspecialchars($lead['id']); ?>">
                                <select name="status" onchange="this.form.submit()" style="padding:0.4rem 0.6rem; border-radius:8px; border:1px solid var(--border-color); font-size:0.8rem; font-weight:700; cursor:pointer;">
                                    <option value="pending"     <?php echo ($lead['status']??'')==='pending'?'selected':''; ?>>⏳ Pending</option>
                                    <option value="in_progress" <?php echo ($lead['status']??'')==='in_progress'?'selected':''; ?>>⚡ Under Progress</option>
                                    <option value="contacted"   <?php echo ($lead['status']??'')==='contacted'?'selected':''; ?>>📞 Contacted</option>
                                    <option value="no_pickup"   <?php echo ($lead['status']??'')==='no_pickup'?'selected':''; ?>>📵 No Pickup / Reply</option>
                                    <option value="converted"   <?php echo ($lead['status']??'')==='converted'?'selected':''; ?>>🎉 Converted</option>
                                    <option value="failed"      <?php echo ($lead['status']??'')==='failed'?'selected':''; ?>>❌ Failed</option>
                                </select>
                            </form>
                            <a href="?tab=<?php echo urlencode($activeTab); ?>&action=delete&lead_id=<?php echo urlencode($lead['id']); ?>" onclick="return confirm('Delete this lead from the shared pool?')" style="color:#e74c3c; font-size:1.1rem; text-decoration:none; padding:2px 6px;" title="Delete Lead">🗑️</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- 📥 IMPORT CSV MODAL -->
<div id="importCsvModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.6); backdrop-filter:blur(6px); z-index:999999 !important; justify-content:center; align-items:center; padding:1rem; box-sizing:border-box;">
    <div style="background:#fff; border-radius:20px; padding:2rem; width:100%; max-width:520px; box-shadow:0 20px 50px rgba(0,0,0,0.3); border:1px solid var(--border-color); position:relative; box-sizing:border-box;">
        <button type="button" onclick="closeAdminLeadCsvModal()" style="position:absolute; top:1rem; right:1rem; background:transparent; border:none; font-size:1.4rem; cursor:pointer;">✕</button>
        
        <h2 style="font-size:1.5rem; font-weight:800; margin:0 0 0.4rem 0;">📥 Admin CSV Lead Importer</h2>
        <p style="color:var(--text-muted); font-size:0.88rem; margin-bottom:1.5rem;">
            Upload a CSV file containing columns for <strong>Name, Email, Phone, Location, Niche</strong> to bulk insert into the master pool.
        </p>

        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <input type="hidden" name="action" value="import_csv">

            <div style="margin-bottom:1.2rem;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:0.4rem; text-transform:uppercase;">Select CSV File (.csv) *</label>
                <input type="file" name="csv_file" accept=".csv" required style="width:100%; padding:0.6rem; border:1px solid var(--border-color); border-radius:10px; box-sizing:border-box;">
            </div>

            <div style="background:#FAF9F6; padding:1rem; border-radius:12px; border:1px solid var(--border-color); font-size:0.8rem; color:var(--text-muted); margin-bottom:1.5rem;">
                <strong>Supported CSV Format:</strong><br>
                <code>Name, Email, Phone, Location, Niche</code><br>
                <em>Example row: Amit Verma, amit@gmail.com, 9876543210, Mumbai, AI Automation</em>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:0.6rem;">
                <button type="button" onclick="closeAdminLeadCsvModal()" class="btn btn-outline btn-sm">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" style="font-weight:800;">Upload &amp; Import Leads 🚀</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAdminLeadCsvModal() {
    const modal = document.getElementById('importCsvModal');
    if (modal) modal.style.display = 'flex';
}
function closeAdminLeadCsvModal() {
    const modal = document.getElementById('importCsvModal');
    if (modal) modal.style.display = 'none';
}
function filterAdminLeadTable() {
    const input = document.getElementById('adminLeadSearchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('adminLeadSearchTable');
    if (!table) return;
    const tr = table.getElementsByTagName('tr');

    for (let i = 1; i < tr.length; i++) {
        let textContent = tr[i].textContent || tr[i].innerText;
        if (textContent.toLowerCase().indexOf(filter) > -1) {
            tr[i].style.display = "";
        } else {
            tr[i].style.display = "none";
        }
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
