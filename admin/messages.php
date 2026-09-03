<?php
define('PAGE_TITLE', 'Direct Messages & Support');
require_once __DIR__ . '/header.php';

$activeTab      = sanitize($_GET['tab'] ?? 'clients'); // 'clients' or 'partners'
$selectedUserId = sanitize($_GET['user_id'] ?? '');

// Fetch all users and messages from Supabase DB
$allUsers    = insforge()->select('users');
$allMessages = insforge()->select('messages');

// Build users lookup
$usersMap = [];
foreach ($allUsers as $u) {
    $usersMap[$u['id']] = $u;
}

// Filter users by active tab role
$targetRole = ($activeTab === 'partners') ? 'partner' : 'client';
$filteredUsers = array_filter($allUsers, fn($u) => ($u['role'] ?? 'client') === $targetRole);

// Calculate Unread Counts Per User
$unreadCountsMap = [];
foreach ($allMessages as $m) {
    if (($m['receiver_id'] ?? '') === $currentUser['id'] && empty($m['is_read'])) {
        $senderId = $m['sender_id'] ?? '';
        $unreadCountsMap[$senderId] = ($unreadCountsMap[$senderId] ?? 0) + 1;
    }
}

// Group messages by counterpart user for Admin
$conversations = [];
foreach ($allMessages as $msg) {
    $counterpartId = null;
    if ($msg['sender_id'] === $currentUser['id']) {
        $counterpartId = $msg['receiver_id'];
    } elseif ($msg['receiver_id'] === $currentUser['id']) {
        $counterpartId = $msg['sender_id'];
    }
    
    if ($counterpartId && isset($usersMap[$counterpartId])) {
        $counterpartUser = $usersMap[$counterpartId];
        if (($counterpartUser['role'] ?? 'client') === $targetRole) {
            if (!isset($conversations[$counterpartId])) {
                $conversations[$counterpartId] = [
                    'user' => $counterpartUser,
                    'messages' => [],
                    'last_msg_time' => $msg['created_at'] ?? ''
                ];
            }
            $conversations[$counterpartId]['messages'][] = $msg;
            if (strcmp($msg['created_at'] ?? '', $conversations[$counterpartId]['last_msg_time']) > 0) {
                $conversations[$counterpartId]['last_msg_time'] = $msg['created_at'];
            }
        }
    }
}

// Sort conversations by newest message
uasort($conversations, fn($a, $b) => strcmp($b['last_msg_time'], $a['last_msg_time']));

// If no selected user, pick the first user from conversations or filteredUsers
if (!$selectedUserId && !empty($conversations)) {
    $selectedUserId = array_key_first($conversations);
} elseif (!$selectedUserId && !empty($filteredUsers)) {
    $firstU = reset($filteredUsers);
    $selectedUserId = $firstU['id'];
}

// Handle Admin sending a reply message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['reply_body']) && !empty($_POST['target_user_id'])) {
    $replyText = sanitize($_POST['reply_body']);
    $targetId  = sanitize($_POST['target_user_id']);
    
    insforge()->insert('messages', [
        'id'          => generateUuidV4(),
        'sender_id'   => $currentUser['id'],
        'receiver_id' => $targetId,
        'message_body'=> $replyText,
        'is_read'     => false,
        'created_at'  => date('Y-m-d H:i:s')
    ]);
    
    header("Location: " . APP_URL . "/admin/messages.php?tab={$activeTab}&user_id={$targetId}");
    exit;
}

// Mark unread messages from selected user to Admin as READ
if ($selectedUserId) {
    foreach ($allMessages as $m) {
        if (($m['sender_id'] ?? '') === $selectedUserId && ($m['receiver_id'] ?? '') === $currentUser['id'] && empty($m['is_read'])) {
            insforge()->update('messages', $m['id'], ['is_read' => true]);
        }
    }
    // Update local map
    $unreadCountsMap[$selectedUserId] = 0;
}

$selectedUser = $usersMap[$selectedUserId] ?? null;
$activeChatMsgs = [];
if ($selectedUserId) {
    // Refresh messages
    $freshMessages = insforge()->select('messages');
    $activeChatMsgs = array_values(array_filter($freshMessages, function ($m) use ($currentUser, $selectedUserId) {
        return ($m['sender_id'] === $currentUser['id'] && $m['receiver_id'] === $selectedUserId) ||
               ($m['sender_id'] === $selectedUserId && $m['receiver_id'] === $currentUser['id']);
    }));
    usort($activeChatMsgs, fn($a, $b) => strtotime($a['created_at']) <=> strtotime($b['created_at']));
}
?>

<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:1.8rem; margin:0; font-weight:800; color:var(--text-color);">💬 Live Communication Center</h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0; font-size:0.9rem;">WhatsApp-style messaging center with live contact search &amp; blue tick delivery status.</p>
    </div>
</div>

<!-- 2-TAB SWITCHER -->
<div style="display:flex; gap:0.6rem; margin-bottom:1.5rem; border-bottom:2px solid var(--border-color); padding-bottom:0.8rem;">
    <a href="<?php echo APP_URL; ?>/admin/messages.php?tab=clients" 
       class="btn <?php echo ($activeTab === 'clients') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.6rem 1.4rem;">
        👤 Client Direct Messages (<?php echo count(array_filter($allUsers, fn($u)=>($u['role']??'client')==='client')); ?>)
    </a>
    <a href="<?php echo APP_URL; ?>/admin/messages.php?tab=partners" 
       class="btn <?php echo ($activeTab === 'partners') ? 'btn-primary' : 'btn-outline'; ?>" 
       style="font-weight:700; border-radius:30px; padding:0.6rem 1.4rem;">
        🤝 Partner Direct Messages (<?php echo count(array_filter($allUsers, fn($u)=>($u['role']??'')==='partner')); ?>)
    </a>
</div>

<!-- CHAT INTERFACE LAYOUT -->
<div style="display:grid; grid-template-columns: 350px 1fr; gap:1.5rem; min-height: 600px;" class="dashboard-grid-2col-chat">
    
    <!-- LEFT COLUMN: CONVERSATION / USER LIST & SEARCH -->
    <div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden; display:flex; flex-direction:column;">
        
        <!-- REAL-TIME CONTACT SEARCH BOX -->
        <div style="padding:0.8rem 1rem; background:#FAF9F6; border-bottom:1px solid var(--border-color);">
            <input type="text" id="contactSearchInput" onkeyup="filterContactList()" placeholder="🔍 Search contacts by name, email..." style="width:100%; padding:0.6rem 0.9rem; border-radius:10px; border:1px solid var(--border-color); font-size:0.85rem; font-weight:600; box-sizing:border-box; outline:none; background:#FFFFFF;">
        </div>

        <div style="padding:0.6rem 1.2rem; background:#FAF9F6; border-bottom:1px solid var(--border-color); font-weight:800; font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px;">
            <?php echo ($activeTab === 'partners') ? '🤝 Partner Contacts' : '👤 Client Contacts'; ?>
        </div>
        
        <div style="flex:1; overflow-y:auto; max-height:520px;" id="contactListContainer">
            <?php if (empty($filteredUsers)): ?>
                <div style="padding:2rem; text-align:center; color:var(--text-muted); font-size:0.85rem;">
                    No <?php echo $activeTab; ?> found in database.
                </div>
            <?php else: ?>
                <?php foreach ($filteredUsers as $u):
                    $uId = $u['id'];
                    $hasChat = isset($conversations[$uId]);
                    $lastMsg = $hasChat ? end($conversations[$uId]['messages']) : null;
                    $isSelected = ($uId === $selectedUserId);
                    $unreadCount = $unreadCountsMap[$uId] ?? 0;
                    $isLastMsgMine = $lastMsg ? ($lastMsg['sender_id'] === $currentUser['id']) : false;
                ?>
                <a href="<?php echo APP_URL; ?>/admin/messages.php?tab=<?php echo $activeTab; ?>&user_id=<?php echo $uId; ?>" 
                   class="contact-item-row"
                   data-search-text="<?php echo strtolower(htmlspecialchars($u['name'] . ' ' . $u['email'] . ' ' . ($lastMsg['message_body'] ?? ''))); ?>"
                   style="display:block; padding:0.9rem 1.2rem; border-bottom:1px solid #f5f2ec; text-decoration:none; color:inherit; background:<?php echo $isSelected ? 'rgba(217,119,87,0.08)' : '#fff'; ?>; border-left:4px solid <?php echo $isSelected ? 'var(--primary-accent)' : 'transparent'; ?>; transition:all 0.2s;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="display:flex; align-items:center; gap:0.4rem;">
                            <strong style="font-size:0.9rem; color:var(--text-color);"><?php echo htmlspecialchars($u['name']); ?></strong>
                            <?php if ($unreadCount > 0): ?>
                                <span style="background:#25D366; color:#fff; font-size:0.7rem; font-weight:900; padding:2px 8px; border-radius:12px; box-shadow:0 2px 6px rgba(37,211,102,0.4);">
                                    🟢 <?php echo $unreadCount; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <span style="font-size:0.68rem; color:var(--text-muted);"><?php echo $lastMsg ? date('d M', strtotime($lastMsg['created_at'])) : ''; ?></span>
                    </div>
                    
                    <div style="font-size:0.78rem; color:var(--text-muted); margin-top:0.2rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        <?php if ($lastMsg): ?>
                            <?php if ($isLastMsgMine): ?>
                                <?php if (!empty($lastMsg['is_read'])): ?>
                                    <span style="color:#34B7F1; font-weight:900; font-size:0.82rem;" title="Seen (Blue Ticks)">✓✓</span>
                                <?php else: ?>
                                    <span style="color:#a0a0a0; font-weight:700; font-size:0.82rem;" title="Delivered">✓✓</span>
                                <?php endif; ?>
                            <?php endif; ?>
                            <span style="color:var(--text-color); font-weight:600;"><?php echo htmlspecialchars($lastMsg['message_body']); ?></span>
                        <?php else: ?>
                            📧 <?php echo htmlspecialchars($u['email']); ?>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- RIGHT COLUMN: ACTIVE CHAT WINDOW -->
    <div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden; display:flex; flex-direction:column; height:600px;">
        <?php if ($selectedUser): ?>
            <!-- CHAT HEADER WITH SENDER DETAILS -->
            <div style="padding:1.1rem 1.5rem; background:#1E1E1E; color:#fff; border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="display:flex; align-items:center; gap:0.6rem;">
                        <h3 style="margin:0; font-size:1.15rem; color:#fff; font-weight:800;">
                            <?php echo htmlspecialchars($selectedUser['name']); ?>
                        </h3>
                        <span style="background:var(--secondary-accent); color:#1a1a1a; font-size:0.68rem; font-weight:800; padding:2px 8px; border-radius:6px; text-transform:uppercase;">
                            <?php echo htmlspecialchars($selectedUser['role']); ?>
                        </span>
                    </div>
                    <small style="color:rgba(255,255,255,0.75); font-size:0.8rem; margin-top:3px; display:block;">
                        📧 <?php echo htmlspecialchars($selectedUser['email']); ?> &nbsp;|&nbsp; 📱 <?php echo htmlspecialchars($selectedUser['phone'] ?? 'N/A'); ?>
                    </small>
                </div>
                <div>
                    <?php if (!empty($selectedUser['phone'])): ?>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $selectedUser['phone']); ?>" target="_blank" class="btn btn-sm" style="background:#25D366; color:#fff; font-size:0.78rem; font-weight:700; border:none;">
                        💬 WhatsApp Sender ↗
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- CHAT BUBBLES WITH WHATSAPP BLUE TICKS -->
            <div id="adminChatContainer" style="flex:1; padding:1.5rem; overflow-y:auto; display:flex; flex-direction:column; gap:0.9rem; background:#FAF9F6;">
                <?php if (empty($activeChatMsgs)): ?>
                    <div style="text-align:center; color:var(--text-muted); margin:auto; padding:2rem;">
                        <div style="font-size:2.5rem; margin-bottom:0.5rem;">✉️</div>
                        <h4 style="margin:0 0 0.3rem; color:var(--text-color);">No chat messages yet</h4>
                        <p style="font-size:0.88rem; margin:0;">Send a direct message to <?php echo htmlspecialchars($selectedUser['name']); ?> below.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($activeChatMsgs as $m):
                        $isAdminSender = ($m['sender_id'] === $currentUser['id']);
                        $isRead = !empty($m['is_read']);
                    ?>
                    <div style="max-width:75%; <?php echo $isAdminSender ? 'margin-left:auto; background:var(--primary-accent); color:#fff;' : 'margin-right:auto; background:#FFFFFF; color:var(--text-color); border:1px solid var(--border-color);'; ?> padding:0.85rem 1.2rem; border-radius:14px; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                        <div style="font-size:0.75rem; font-weight:700; opacity:0.85; margin-bottom:0.3rem;">
                            <?php echo $isAdminSender ? '🛡️ You (Admin)' : '👤 ' . htmlspecialchars($selectedUser['name']); ?>
                        </div>
                        <div style="font-size:0.92rem; line-height:1.4;"><?php echo htmlspecialchars($m['message_body']); ?></div>
                        <div style="font-size:0.72rem; opacity:0.85; text-align:right; margin-top:0.4rem; display:flex; align-items:center; justify-content:flex-end; gap:4px;">
                            <span><?php echo !empty($m['created_at']) ? date('h:i A', strtotime($m['created_at'])) : ''; ?></span>
                            <?php if ($isAdminSender): ?>
                                <?php if ($isRead): ?>
                                    <span style="color:#34B7F1; font-weight:900; font-size:0.88rem;" title="Seen by User (Blue Double Ticks)">✓✓</span>
                                <?php else: ?>
                                    <span style="color:rgba(255,255,255,0.7); font-weight:700; font-size:0.88rem;" title="Delivered (Sent)">✓✓</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- REPLY INPUT FORM -->
            <form method="POST" action="" style="padding:1rem 1.2rem; background:#FFFFFF; border-top:1px solid var(--border-color); display:flex; gap:0.8rem; align-items:center;">
                <input type="hidden" name="target_user_id" value="<?php echo htmlspecialchars($selectedUserId); ?>">
                <input type="text" name="reply_body" class="form-control" required placeholder="Type your reply message to <?php echo htmlspecialchars($selectedUser['name']); ?>..." style="margin-bottom:0; flex:1; min-width:0; width:100%; padding:0.85rem 1.2rem; border-radius:12px; font-size:0.95rem; background:#FAF9F6;">
                <button type="submit" class="sleek-black-btn" style="padding:0.85rem 1.6rem; font-size:0.9rem; border-radius:12px; white-space:nowrap; width:auto !important; flex-shrink:0; margin-top:0;">
                    Send Reply 🚀
                </button>
            </form>
        <?php else: ?>
            <div style="margin:auto; text-align:center; padding:3rem; color:var(--text-muted);">
                <div style="font-size:3rem; margin-bottom:0.5rem;">💬</div>
                <h3>Select a contact to view chat conversation</h3>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
function filterContactList() {
    const query = document.getElementById('contactSearchInput').value.toLowerCase().trim();
    const items = document.querySelectorAll('.contact-item-row');
    items.forEach(item => {
        const searchText = item.getAttribute('data-search-text') || '';
        if (searchText.indexOf(query) !== -1) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('adminChatContainer');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
