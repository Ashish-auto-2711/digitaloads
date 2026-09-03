<?php
define('PAGE_TITLE', 'Client Support Chat');
require_once __DIR__ . '/header.php';

$adminUsers = insforge()->select('users', ['role' => 'admin']);
$adminUser = $adminUsers[0] ?? ['id' => 'u-admin-main', 'name' => 'Digitaload Technical Team'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_body'])) {
    $msgBody = sanitize($_POST['message_body']);
    if (!empty($msgBody)) {
        insforge()->insert('messages', [
            'id' => generateUuidV4(),
            'sender_id' => $user['id'],
            'receiver_id' => $adminUser['id'],
            'message_body' => $msgBody,
            'is_read' => false,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}

// Mark Admin messages to this client as READ when client opens chat
$allMsgs = insforge()->select('messages');
foreach ($allMsgs as $m) {
    if (($m['sender_id'] ?? '') === $adminUser['id'] && ($m['receiver_id'] ?? '') === $user['id'] && empty($m['is_read'])) {
        insforge()->update('messages', $m['id'], ['is_read' => true]);
    }
}

// Re-fetch messages
$allMsgs = insforge()->select('messages');
$chatMsgs = array_filter($allMsgs, function ($m) use ($user, $adminUser) {
    return ($m['sender_id'] === $user['id'] && $m['receiver_id'] === $adminUser['id']) ||
           ($m['sender_id'] === $adminUser['id'] && $m['receiver_id'] === $user['id']);
});

usort($chatMsgs, function ($a, $b) {
    return strtotime($a['created_at']) <=> strtotime($b['created_at']);
});

$waMessage = urlencode("Hello Digitaload Agency, I need assistance with my client account (" . $user['email'] . ").");
$waUrl = "https://wa.me/919695144087?text=" . $waMessage;
?>

<div style="margin-bottom: 1.8rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h1 style="font-size: 1.8rem; margin: 0; font-weight: 800; color: var(--text-color);">💬 Agency Support &amp; Revisions</h1>
        <p style="color: var(--text-muted); margin: 0.3rem 0 0; font-size: 0.9rem;">Communicate directly with our technical team for project updates &amp; support.</p>
    </div>
    <a href="<?php echo $waUrl; ?>" target="_blank" class="btn btn-primary" style="background:#25D366; border-color:#25D366; color:#fff; font-weight:800; display:inline-flex; align-items:center; gap:0.5rem;">
        <span>💬</span> Chat via WhatsApp Instant ➔
    </a>
</div>

<div class="card" style="max-width: 850px; margin: 0 auto; padding: 0; overflow: hidden; display: flex; flex-direction: column; height: 580px; border-radius: 18px; border: 1px solid var(--border-color); background: #fff;">
    <!-- CHAT HEADER -->
    <div style="padding: 1.2rem 1.5rem; background: #1E1E1E; color: #fff; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between;">
        <div style="display:flex; align-items:center; gap:0.8rem;">
            <div style="width: 42px; height: 42px; border-radius: 50%; background: var(--secondary-accent); color: #1E1E1E; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.9rem;">
                DL
            </div>
            <div>
                <h4 style="margin: 0; color: #fff; font-weight: 800; font-size: 1rem;"><?php echo htmlspecialchars($adminUser['name']); ?></h4>
                <small style="color: #27ae60; font-weight: 700;">● Direct Project Support Active</small>
            </div>
        </div>
        <a href="<?php echo $waUrl; ?>" target="_blank" style="color: #25D366; text-decoration: none; font-size: 0.82rem; font-weight: 700;">WhatsApp Support ↗</a>
    </div>

    <!-- CHAT BUBBLES -->
    <div id="chatMessageContainer" style="flex: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1rem; background: #FAF9F6;">
        <?php if (empty($chatMsgs)): ?>
            <div style="text-align: center; color: var(--text-muted); margin: auto; padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">💬</div>
                <h4 style="margin: 0 0 0.3rem; color: var(--text-color);">No direct chat messages yet</h4>
                <p style="font-size: 0.88rem; margin: 0;">Type your project requirements or question below to message the team.</p>
            </div>
        <?php else: ?>
            <?php foreach ($chatMsgs as $m): ?>
                <?php $isMe = ($m['sender_id'] === $user['id']); ?>
                <div style="max-width: 75%; <?php echo $isMe ? 'margin-left: auto; background: var(--primary-accent); color: #fff;' : 'margin-right: auto; background: #FFFFFF; color: var(--text-color); border: 1px solid var(--border-color);'; ?> padding: 0.8rem 1.2rem; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <div style="font-size: 0.92rem; line-height: 1.4;"><?php echo htmlspecialchars($m['message_body']); ?></div>
                    <div style="font-size: 0.72rem; opacity: 0.85; text-align: right; margin-top: 0.4rem; display:flex; align-items:center; justify-content:flex-end; gap:4px;">
                        <span><?php echo date('h:i A', strtotime($m['created_at'])); ?></span>
                        <?php if ($isMe): ?>
                            <?php if (!empty($m['is_read'])): ?>
                                <span style="color:#34B7F1; font-weight:900; font-size:0.85rem;" title="Read by Admin (Blue Tick)">✓✓</span>
                            <?php else: ?>
                                <span style="color:rgba(255,255,255,0.7); font-weight:700; font-size:0.85rem;" title="Delivered (Sent)">✓✓</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- REPLY INPUT FORM -->
    <form method="POST" action="" style="padding:1rem 1.2rem; background:#FFFFFF; border-top:1px solid var(--border-color); display:flex; gap:0.8rem; align-items:center;">
        <input type="text" name="message_body" class="form-control" required placeholder="Type your message or project question..." style="margin-bottom:0; flex:1; min-width:0; width:100%; padding:0.85rem 1.2rem; border-radius:12px; font-size:0.95rem; background:#FAF9F6;">
        <button type="submit" class="sleek-black-btn" style="padding:0.85rem 1.6rem; font-size:0.9rem; border-radius:12px; white-space:nowrap; width:auto !important; flex-shrink:0; margin-top:0;">
            Send Message 🚀
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('chatMessageContainer');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
