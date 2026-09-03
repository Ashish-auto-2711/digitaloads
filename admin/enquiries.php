<?php
define('PAGE_TITLE', 'Contact Inquiries & Registered Users');
require_once __DIR__ . '/header.php';

$activeTab = $_GET['tab'] ?? 'enquiries'; // 'enquiries' or 'users'
$msg = '';

// ─── 1. HANDLE USER MANAGEMENT ACTIONS (Role Change & User Delete) ─────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_role') {
    $uId     = sanitize($_POST['user_id']);
    $newRole = sanitize($_POST['role']);
    if (in_array($newRole, ['admin', 'partner', 'client'])) {
        insforge()->update('users', $uId, ['role' => $newRole]);
        $msg = "User role updated to '$newRole' successfully!";
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'delete_user' && !empty($_GET['user_id'])) {
    $uId = sanitize($_GET['user_id']);
    insforge()->delete('users', $uId);
    $msg = "User account deleted from database!";
}

// ─── 2. HANDLE LEAD ENQUIRIES ACTIONS ─────────────────────────────────────
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['delete_id'])) {
    $delId = sanitize($_GET['delete_id']);
    insforge()->delete('clients', $delId);
    $msg = "Lead inquiry record deleted successfully!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['client_id']) && isset($_POST['lead_status'])) {
    $cId = sanitize($_POST['client_id']);
    $newStatus = sanitize($_POST['lead_status']);
    insforge()->update('clients', $cId, ['status' => $newStatus]);
    $msg = "Lead status updated to '$newStatus'!";
}

$allClientsData = insforge()->select('clients');
if (!is_array($allClientsData)) $allClientsData = [];

$allMessagesData = insforge()->select('messages');
if (is_array($allMessagesData)) {
    foreach ($allMessagesData as $m) {
        if (!empty($m['sender_id']) || !empty($m['receiver_id'])) {
            continue;
        }
        $allClientsData[] = [
            'id'           => $m['id'],
            'name'         => $m['name'] ?? 'Contact Lead',
            'email'        => $m['email'] ?? '',
            'phone'        => $m['phone'] ?? '',
            'service_type' => $m['service'] ?? ($m['subject'] ?? 'General Inquiry'),
            'budget_range' => 'Standard Quote',
            'requirements' => $m['message'] ?? ($m['message_body'] ?? ''),
            'created_at'   => $m['created_at'] ?? date('Y-m-d H:i:s')
        ];
    }
}

// STRICT FILTER: Display ONLY Home Page & Contact Us Form Inquiries (No Partner Clients, No Partner Leads)
$allClients = array_values(array_filter($allClientsData, function($c) {
    // Exclude partner-referred clients
    if (!empty($c['referred_by_partner_id'])) {
        return false;
    }
    // Exclude checkout order payloads
    $req = strtolower($c['requirements'] ?? $c['details'] ?? '');
    if (strpos($req, 'order checkout:') !== false || strpos($req, 'subtotal:') !== false) {
        return false;
    }
    return true;
}));

usort($allClients, fn($a, $b) => strtotime($b['created_at'] ?? 'now') - strtotime($a['created_at'] ?? 'now'));

$allUsers = insforge()->select('users');
usort($allUsers, fn($a, $b) => strtotime($b['created_at'] ?? 'now') - strtotime($a['created_at'] ?? 'now'));


$totalInquiries = count($allClients);
$webInquiries = 0;
$ecomInquiries = 0;
$aiInquiries = 0;

foreach ($allClients as $c) {
    $st = strtolower($c['service_type'] ?? '');
    if (strpos($st, 'web') !== false) $webInquiries++;
    elseif (strpos($st, 'e-commerce') !== false || strpos($st, 'ecommerce') !== false) $ecomInquiries++;
    elseif (strpos($st, 'ai') !== false || strpos($st, 'bot') !== false) $aiInquiries++;
}

function getClientMessageText($client) {
    foreach (['requirements', 'message', 'details', 'notes', 'description', 'requirement'] as $f) {
        if (!empty($client[$f]) && trim($client[$f]) !== '') {
            return trim($client[$f]);
        }
    }
    $s = $client['service_type'] ?? 'General Inquiry';
    $b = $client['budget_range'] ?? 'Standard Budget';
    return "Inquiry for $s (Selected Budget: $b). Client requested callback / project quote.";
}

function renderStructuredRequirementBox($msgText) {
    if (strpos($msgText, 'Order Checkout:') !== false || strpos($msgText, 'Subtotal:') !== false) {
        preg_match('/Order Checkout:\s*([^(]+)/i', $msgText, $planMatch);
        preg_match('/Subtotal:\s*₹?([0-9,]+)/i', $msgText, $subtotalMatch);
        preg_match('/GST 18%:\s*₹?([0-9,]+)/i', $msgText, $gstMatch);
        preg_match('/Total:\s*₹?([0-9,]+)/i', $msgText, $totalMatch);

        $planName = !empty($planMatch[1]) ? trim($planMatch[1]) : 'Custom Digital Package';
        $subtotal = !empty($subtotalMatch[1]) ? trim($subtotalMatch[1]) : null;
        $gst      = !empty($gstMatch[1]) ? trim($gstMatch[1]) : null;
        $total    = !empty($totalMatch[1]) ? trim($totalMatch[1]) : null;

        ob_start();
        ?>
        <div style="background: #FFF8F0; border: 1px solid rgba(230, 126, 34, 0.3); border-left: 4px solid var(--primary-accent); padding: 1.2rem; border-radius: 14px; margin-top: 0.8rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 0.8rem; border-bottom: 1px solid rgba(230, 126, 34, 0.15); padding-bottom: 0.5rem; flex-wrap:wrap; gap:0.4rem;">
                <strong style="color: var(--primary-accent); font-size: 0.95rem;">🧾 Plan &amp; Pricing Breakdown</strong>
                <span class="badge-sticker badge-sales-god" style="font-size: 0.72rem;">DIRECT WEBSITE ORDER</span>
            </div>
            <div style="display:flex; flex-direction:column; gap:0.55rem; font-size:0.9rem;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="color:var(--text-muted);">Package / Plan:</span>
                    <strong style="color:var(--text-color); font-size:0.95rem;"><?php echo htmlspecialchars($planName); ?></strong>
                </div>
                <?php if ($subtotal): ?>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="color:var(--text-muted);">Base Subtotal:</span>
                    <span style="font-weight:600;">₹<?php echo htmlspecialchars($subtotal); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($gst): ?>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="color:var(--text-muted);">GST (18%):</span>
                    <span style="font-weight:600; color:#e67e22;">+₹<?php echo htmlspecialchars($gst); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($total): ?>
                <div style="display:flex; justify-content:space-between; align-items:center; border-top: 2px dashed rgba(0,0,0,0.1); padding-top: 0.6rem; margin-top: 0.2rem;">
                    <span style="font-weight:800; color:var(--text-color);">Grand Total Amount:</span>
                    <span style="font-size:1.2rem; font-weight:900; color:#27ae60;">₹<?php echo htmlspecialchars($total); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    } else {
        ob_start();
        ?>
        <div style="background: #FFF8F0; border-left: 4px solid var(--primary-accent); padding: 1.2rem; border-radius: 12px; margin-top: 0.8rem;">
            <strong style="color: var(--primary-accent); font-size: 0.95rem;">💬 Submitted Requirements &amp; Client Message:</strong>
            <p style="margin-top: 0.6rem; margin-bottom: 0; line-height: 1.6; color: var(--text-color); font-size: 0.95rem; white-space: pre-wrap; word-break: break-word;">
                <?php echo htmlspecialchars($msgText); ?>
            </p>
        </div>
        <?php
        return ob_get_clean();
    }
}
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 1.8rem; margin-bottom: 0.3rem;">📩 Enquiries &amp; Registered User Directory</h1>
        <p style="color: var(--text-muted); margin: 0;">Manage checkout enquiries, lead requests, and registered user account logins.</p>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div style="background: rgba(39, 174, 96, 0.15); color: #27ae60; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; font-weight: 600;">
        ✔️ <?php echo $msg; ?>
    </div>
<?php endif; ?>

<!-- 2 SUB-TABS SWITCHER -->
<div style="display:flex; gap:0.6rem; margin-bottom:1.5rem; border-bottom:2px solid var(--border-color); padding-bottom:0.8rem;">
    <a href="<?php echo APP_URL; ?>/admin/enquiries.php?tab=enquiries" 
       class="btn <?php echo ($activeTab === 'enquiries') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.6rem 1.4rem;">
        📩 Checkout &amp; Form Enquiries (<?php echo count($allClients); ?>)
    </a>
    <a href="<?php echo APP_URL; ?>/admin/enquiries.php?tab=users" 
       class="btn <?php echo ($activeTab === 'users') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.6rem 1.4rem;">
        👥 Registered Users &amp; Logins (<?php echo count($allUsers); ?>)
    </a>
</div>

<?php if ($activeTab === 'users'): ?>

<!-- ─── TAB 2: REGISTERED USERS DIRECTORY ──────────────────────────────────────── -->

<div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 1.5rem;">
    <div class="card">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Total Users</div>
        <div style="font-size:1.8rem; font-weight:900; color:var(--text-color); margin-top:0.3rem;"><?php echo count($allUsers); ?></div>
    </div>
    <div class="card">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Clients</div>
        <div style="font-size:1.8rem; font-weight:900; color:var(--primary-accent); margin-top:0.3rem;"><?php echo count(array_filter($allUsers, fn($u)=>($u['role']??'client')==='client')); ?></div>
    </div>
    <div class="card">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Partners</div>
        <div style="font-size:1.8rem; font-weight:900; color:var(--secondary-accent); margin-top:0.3rem;"><?php echo count(array_filter($allUsers, fn($u)=>($u['role']??'')==='partner')); ?></div>
    </div>
    <div class="card">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Admins</div>
        <div style="font-size:1.8rem; font-weight:900; color:#27ae60; margin-top:0.3rem;"><?php echo count(array_filter($allUsers, fn($u)=>($u['role']??'')==='admin')); ?></div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.5rem; padding: 1rem;">
    <div style="display: flex; gap: 1rem; align-items: center;">
        <span style="font-weight: 700; color: var(--text-muted);">🔎 Search User Logins:</span>
        <input type="text" id="userSearchInput" onkeyup="filterUsers()" placeholder="Search by name, email, phone, or role..." class="form-control" style="max-width: 450px; margin: 0;">
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table" id="usersTable">
            <thead>
                <tr>
                    <th>User ID &amp; Date</th>
                    <th>User Name</th>
                    <th>Email &amp; Auth</th>
                    <th>Phone / WhatsApp</th>
                    <th>Current Role</th>
                    <th>Actions &amp; Elevation</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allUsers as $u): ?>
                    <?php 
                        $cleanPhone = preg_replace('/[^0-9]/', '', $u['phone'] ?? '');
                        if (strlen($cleanPhone) === 10) $cleanPhone = '91' . $cleanPhone;
                        $waMessage = urlencode("Hello " . $u['name'] . ", welcoming you from Digitaload Platform!");
                        $waUrl = "https://wa.me/" . $cleanPhone . "?text=" . $waMessage;
                    ?>
                    <tr>
                        <td style="font-size:0.85rem;">
                            <div style="font-weight:700;"><?php echo !empty($u['created_at']) ? date('d M Y', strtotime($u['created_at'])) : '—'; ?></div>
                            <code style="font-size:0.75rem; color:var(--text-muted);"><?php echo htmlspecialchars($u['id']); ?></code>
                        </td>
                        <td>
                            <strong style="font-size:0.95rem; color:var(--text-color);"><?php echo htmlspecialchars($u['name']); ?></strong>
                        </td>
                        <td style="font-size:0.85rem;">
                            <div>✉️ <?php echo htmlspecialchars($u['email']); ?></div>
                            <div style="margin-top:2px;">
                                <?php if (($u['auth_provider'] ?? '') === 'google'): ?>
                                    <span style="background:#e8f0fe; color:#1a73e8; padding:2px 8px; border-radius:10px; font-size:0.7rem; font-weight:700;">Google SSO</span>
                                <?php else: ?>
                                    <span style="background:#f1f3f4; color:#5f6368; padding:2px 8px; border-radius:10px; font-size:0.7rem; font-weight:700;">Email &amp; Password</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="font-size:0.85rem;">
                            <?php echo !empty($u['phone']) ? htmlspecialchars($u['phone']) : '<span style="color:var(--text-muted);">Not Provided</span>'; ?>
                        </td>
                        <td>
                            <?php 
                                $r = $u['role'] ?? 'client';
                                if ($r === 'admin') echo '<span class="badge-sticker badge-sales-god" style="font-size:0.75rem;">🛡️ ADMIN</span>';
                                elseif ($r === 'partner') echo '<span class="badge-sticker badge-gold" style="font-size:0.75rem;">🤝 PARTNER</span>';
                                else echo '<span class="badge-sticker badge-premium" style="font-size:0.75rem;">👤 CLIENT</span>';
                            ?>
                        </td>
                        <td>
                            <div style="display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
                                <form method="POST" action="" style="display:inline-flex; gap:0.3rem; margin:0;">
                                    <input type="hidden" name="action" value="update_role">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <select name="role" class="form-control" style="font-size:0.75rem; padding:3px 6px; margin:0; width:auto;" onchange="this.form.submit()">
                                        <option value="client" <?php echo ($r === 'client') ? 'selected' : ''; ?>>Set Client</option>
                                        <option value="partner" <?php echo ($r === 'partner') ? 'selected' : ''; ?>>Set Partner</option>
                                        <option value="admin" <?php echo ($r === 'admin') ? 'selected' : ''; ?>>Set Admin</option>
                                    </select>
                                </form>
                                <?php if (!empty($cleanPhone)): ?>
                                    <a href="<?php echo $waUrl; ?>" target="_blank" class="btn btn-primary btn-sm" style="background:#27ae60; border-color:#27ae60; padding:4px 8px; font-size:0.75rem;">💬 WhatsApp</a>
                                <?php endif; ?>
                                <a href="?tab=users&action=delete_user&user_id=<?php echo $u['id']; ?>" onclick="return confirm('Delete this user account permanently?')" class="btn btn-outline btn-sm" style="color:#c0392b; border-color:#c0392b; padding:4px 8px; font-size:0.75rem;">🗑️ Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterUsers() {
    const input = document.getElementById('userSearchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('usersTable');
    const trs = table.getElementsByTagName('tr');
    for (let i = 1; i < trs.length; i++) {
        const tr = trs[i];
        const text = tr.innerText.toLowerCase();
        tr.style.display = (text.indexOf(filter) > -1) ? '' : 'none';
    }
}
</script>

<?php else: ?>

<!-- ─── TAB 1: FORM & CHECKOUT ENQUIRIES ───────────────────────────────────── -->

<div class="grid-container" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 2rem;">
    <div class="card">
        <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Total Inquiries</div>
        <div style="font-size: 2rem; font-weight: 800; color: var(--text-color); margin-top: 0.3rem;"><?php echo $totalInquiries; ?></div>
    </div>
    <div class="card">
        <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Web Development</div>
        <div style="font-size: 2rem; font-weight: 800; color: var(--primary-accent); margin-top: 0.3rem;"><?php echo $webInquiries; ?></div>
    </div>
    <div class="card">
        <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">E-Commerce</div>
        <div style="font-size: 2rem; font-weight: 800; color: var(--secondary-accent); margin-top: 0.3rem;"><?php echo $ecomInquiries; ?></div>
    </div>
    <div class="card">
        <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">AI &amp; Automation</div>
        <div style="font-size: 2rem; font-weight: 800; color: #27ae60; margin-top: 0.3rem;"><?php echo $aiInquiries; ?></div>
    </div>
</div>

<div class="card" style="margin-bottom: 1.5rem; padding: 1rem;">
    <div style="display: flex; gap: 1rem; align-items: center;">
        <span style="font-weight: 700; color: var(--text-muted);">🔎 Search Messages:</span>
        <input type="text" id="inquirySearchInput" onkeyup="filterInquiries()" placeholder="Search by name, email, phone, service, or message text..." class="form-control" style="max-width: 450px; margin: 0;">
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table" id="inquiriesTable">
            <thead>
                <tr>
                    <th>Date &amp; ID</th>
                    <th>Lead Name</th>
                    <th>Contact Info</th>
                    <th>Service Requested</th>
                    <th>Budget Range</th>
                    <th>Client Message Preview</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allClients)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">
                            No client messages or inquiries submitted yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($allClients as $c): ?>
                        <?php 
                            $cleanPhone = preg_replace('/[^0-9]/', '', $c['phone'] ?? '');
                            if (strlen($cleanPhone) === 10) $cleanPhone = '91' . $cleanPhone;
                            $waMessage = urlencode("Hello " . ($c['name'] ?? 'Client') . ", thank you for contacting Digitaload regarding " . ($c['service_type'] ?? 'your project inquiry') . ". How can we assist you today?");
                            $waUrl = "https://wa.me/" . $cleanPhone . "?text=" . $waMessage;
                            
                            $msgText = getClientMessageText($c);
                            $modalId = 'inquiry-modal-' . preg_replace('/[^a-zA-Z0-9]/', '', $c['id']);
                        ?>
                        <tr style="cursor: pointer;" onclick="if(event.target.tagName !== 'A' && event.target.tagName !== 'BUTTON') openInquiryModal('<?php echo $modalId; ?>')">
                            <td style="font-size: 0.85rem;">
                                <div style="font-weight: 700; color: var(--text-color);">
                                    <?php echo !empty($c['created_at']) ? date('d M Y, h:i A', strtotime($c['created_at'])) : 'Recent'; ?>
                                </div>
                                <code style="font-size: 0.75rem; opacity: 0.7;"><?php echo htmlspecialchars($c['id']); ?></code>
                            </td>
                            <td>
                                <strong style="font-size: 0.95rem; color: var(--text-color);"><?php echo htmlspecialchars($c['name'] ?? 'Anonymous'); ?></strong>
                            </td>
                            <td style="font-size: 0.85rem;">
                                <div>✉️ <a href="mailto:<?php echo htmlspecialchars($c['email'] ?? ''); ?>" style="color: var(--text-color);"><?php echo htmlspecialchars($c['email'] ?? 'N/A'); ?></a></div>
                                <div style="color: var(--text-muted); margin-top: 2px;">📞 <?php echo htmlspecialchars($c['phone'] ?? 'N/A'); ?></div>
                            </td>
                            <td>
                                <span class="badge-sticker badge-premium" style="font-size: 0.75rem;">
                                    <?php echo htmlspecialchars($c['service_type'] ?? 'General Inquiry'); ?>
                                </span>
                            </td>
                            <td>
                                <strong style="color: var(--primary-accent); font-size: 0.88rem;">
                                    <?php echo htmlspecialchars($c['budget_range'] ?? '₹10,000 - ₹25,000'); ?>
                                </strong>
                            </td>
                            <td style="font-size: 0.85rem; max-width: 280px; line-height: 1.4;">
                                <div onclick="openInquiryModal('<?php echo $modalId; ?>')" style="background: #FAF9F6; padding: 0.5rem 0.8rem; border-radius: 8px; border: 1px solid var(--border-color); color: var(--text-color); font-weight: 500; cursor: pointer;">
                                    💬 "<?php echo htmlspecialchars(substr($msgText, 0, 80)) . (strlen($msgText) > 80 ? '...' : ''); ?>"
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                                    <button type="button" class="btn btn-outline btn-sm" onclick="openInquiryModal('<?php echo $modalId; ?>')" style="font-size: 0.75rem; font-weight: 700; padding: 4px 10px;">
                                        🔍 Read Message
                                    </button>
                                    <?php if (!empty($cleanPhone)): ?>
                                        <a href="<?php echo $waUrl; ?>" target="_blank" class="btn btn-primary btn-sm" style="background: #27ae60; border-color: #27ae60; padding: 4px 10px; font-size: 0.75rem;">
                                            💬 WhatsApp
                                        </a>
                                    <?php endif; ?>
                                    <a href="?action=delete&delete_id=<?php echo $c['id']; ?>" onclick="return confirm('Are you sure you want to delete this lead inquiry?')" class="btn btn-outline btn-sm" style="color: #c0392b; border-color: #c0392b; padding: 4px 10px; font-size: 0.75rem;">
                                        🗑️ Delete
                                    </a>
                                </div>

                                <!-- 🔍 FULL INQUIRY & MESSAGE MODAL -->
                                <div id="<?php echo $modalId; ?>" class="inquiry-modal" style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.65); z-index: 99999; justify-content: center; align-items: center; padding: 1rem;">
                                    <div style="background: #FFFFFF; border-radius: 20px; max-width: 620px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 2rem; box-shadow: 0 20px 50px rgba(0,0,0,0.3); border: 1px solid var(--border-color); text-align: left;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 1.2rem;">
                                            <div>
                                                <span class="badge-sticker badge-sales-god" style="margin-bottom: 0.3rem;">CLIENT INQUIRY</span>
                                                <h3 style="margin: 0; color: var(--text-color); font-size: 1.3rem;">From: <?php echo htmlspecialchars($c['name'] ?? 'Anonymous'); ?></h3>
                                                <small style="color: var(--text-muted);">Submitted at: <?php echo !empty($c['created_at']) ? date('d M Y, h:i A', strtotime($c['created_at'])) : 'Recent'; ?></small>
                                            </div>
                                            <button type="button" onclick="closeInquiryModal('<?php echo $modalId; ?>')" style="background: transparent; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">✕</button>
                                        </div>

                                        <div style="display: flex; flex-direction: column; gap: 1rem; font-size: 0.92rem;">
                                            <div style="background: #FAF9F6; padding: 1rem; border-radius: 12px; border: 1px solid var(--border-color); display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem;">
                                                <div><strong>✉️ Email Address:</strong><br><a href="mailto:<?php echo htmlspecialchars($c['email'] ?? ''); ?>" style="color: var(--primary-accent); font-weight: 600;"><?php echo htmlspecialchars($c['email'] ?? 'N/A'); ?></a></div>
                                                <div><strong>📞 Phone Number:</strong><br><span style="font-weight: 600;"><?php echo htmlspecialchars($c['phone'] ?? 'N/A'); ?></span></div>
                                                <div><strong>🎯 Service Requested:</strong><br><span class="badge-sticker badge-premium" style="font-size: 0.75rem; margin-top: 2px;"><?php echo htmlspecialchars($c['service_type'] ?? 'General Inquiry'); ?></span></div>
                                                <div><strong>💰 Budget Range:</strong><br><strong style="color: var(--primary-accent);"><?php echo htmlspecialchars($c['budget_range'] ?? '₹10,000 - ₹25,000'); ?></strong></div>
                                            </div>

                                            <?php echo renderStructuredRequirementBox($msgText); ?>
                                        </div>

                                        <div style="margin-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                                            <?php if (!empty($cleanPhone)): ?>
                                                <a href="<?php echo $waUrl; ?>" target="_blank" class="btn btn-primary btn-sm" style="background: #27ae60; border-color: #27ae60; padding: 8px 16px; font-weight: 700;">
                                                    💬 Chat Lead on WhatsApp ↗
                                                </a>
                                            <?php else: ?>
                                                <div></div>
                                            <?php endif; ?>
                                            <button type="button" onclick="closeInquiryModal('<?php echo $modalId; ?>')" class="btn btn-outline btn-sm">Close Window</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function filterInquiries() {
    const input = document.getElementById('inquirySearchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('inquiriesTable');
    const trs = table.getElementsByTagName('tr');
    for (let i = 1; i < trs.length; i++) {
        const tr = trs[i];
        const text = tr.innerText.toLowerCase();
        tr.style.display = (text.indexOf(filter) > -1) ? '' : 'none';
    }
}
function openInquiryModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.style.display = 'flex';
}
function closeInquiryModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.style.display = 'none';
}
</script>

<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
