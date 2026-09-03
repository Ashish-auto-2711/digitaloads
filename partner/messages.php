<?php
define('PAGE_TITLE', 'Admin Messages');
require_once __DIR__ . '/header.php';

// Find Admin User ID
$adminUsers = insforge()->select('users', ['role' => 'admin']);
$adminUser = $adminUsers[0] ?? ['id' => 'u-admin-001', 'name' => 'Digital Road Admin'];

// Send message handling
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_body'])) {
    $msgBody = sanitize($_POST['message_body']);
    if (!empty($msgBody)) {
        insforge()->insert('messages', [
            'id' => 'm-' . uniqid(),
            'sender_id' => $user['id'],
            'receiver_id' => $adminUser['id'],
            'message_body' => $msgBody,
            'is_read' => false,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}

// Fetch chat messages between this partner and admin
$allMsgs = insforge()->select('messages');
$chatMsgs = array_filter($allMsgs, function ($m) use ($user, $adminUser) {
    return ($m['sender_id'] === $user['id'] && $m['receiver_id'] === $adminUser['id']) ||
           ($m['sender_id'] === $adminUser['id'] && $m['receiver_id'] === $user['id']);
});

usort($chatMsgs, function ($a, $b) {
    return strtotime($a['created_at']) <=> strtotime($b['created_at']);
});
?>

<h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Chat with Digital Road Admin</h1>
<p style="color: var(--text-muted); margin-bottom: 2rem;">Direct communication for project support, custom quotes, or payment queries.</p>

<div class="card" style="max-width: 800px; margin: 0 auto; padding: 0; overflow: hidden; display: flex; flex-direction: column; height: 550px;">
    <!-- Chat Header -->
    <div style="padding: 1.2rem 1.5rem; background: #FAF9F6; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; gap: 0.8rem;">
        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary-accent); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: bold;">
            DR
        </div>
        <div>
            <h4 style="margin: 0;"><?php echo htmlspecialchars($adminUser['name']); ?></h4>
            <small style="color: #27ae60; font-weight: 600;">● Online Admin Support</small>
        </div>
    </div>

    <!-- Chat Messages Body -->
    <div style="flex: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1rem; background: var(--bg-color);">
        <?php if (empty($chatMsgs)): ?>
            <div style="text-align: center; color: var(--text-muted); margin: auto;">
                No messages yet. Send your first inquiry to the Admin below!
            </div>
        <?php else: ?>
            <?php foreach ($chatMsgs as $m): ?>
                <?php $isMe = ($m['sender_id'] === $user['id']); ?>
                <div style="max-width: 70%; <?php echo $isMe ? 'margin-left: auto; background: var(--primary-accent); color: #fff;' : 'margin-right: auto; background: #FFFFFF; color: var(--text-color); border: 1px solid var(--border-color);'; ?> padding: 0.8rem 1.2rem; border-radius: var(--radius-md); box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                    <div style="font-size: 0.95rem;"><?php echo htmlspecialchars($m['message_body']); ?></div>
                    <div style="font-size: 0.72rem; opacity: 0.8; text-align: right; margin-top: 0.3rem;">
                        <?php echo date('h:i A', strtotime($m['created_at'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Message Input Bar -->
    <form method="POST" action="" style="padding: 1rem; background: #FFFFFF; border-top: 1px solid var(--border-color); display: flex; gap: 0.8rem;">
        <input type="text" name="message_body" class="form-control" required placeholder="Type your message to Admin..." style="margin-bottom: 0;">
        <button type="submit" class="btn btn-primary">Send 🚀</button>
    </form>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
