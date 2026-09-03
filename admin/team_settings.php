<?php
define('PAGE_TITLE', 'Team Page Settings');
require_once __DIR__ . '/header.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['partner_id'])) {
    $pId = $_POST['partner_id'];
    $showStatus = isset($_POST['show_on_team']) ? true : false;

    insforge()->update('partners', $pId, ['is_approved' => $showStatus]);
    $msg = "Partner team page visibility updated!";
}

$allPartners = insforge()->select('partners');
$allUsers = insforge()->select('users');
$usersMap = [];
foreach ($allUsers as $u) {
    $usersMap[$u['id']] = $u;
}
?>

<h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Partner Team Page Visibility Settings</h1>
<p style="color: var(--text-muted); margin-bottom: 2rem;">Toggle visibility for certified partners on the public <code>/our-team.php</code> showcase page.</p>

<?php if (!empty($msg)): ?>
    <div style="background: rgba(39, 174, 96, 0.15); color: #27ae60; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Partner Name</th>
                <th>Bio Snippet</th>
                <th>Current Badge</th>
                <th>Show on Our Team Page</th>
                <th>Save Toggle</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($allPartners)): ?>
                <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No partners available.</td></tr>
            <?php else: ?>
                <?php foreach ($allPartners as $p): ?>
                    <?php 
                        $u = $usersMap[$p['user_id']] ?? ['name' => 'Partner ' . $p['id']];
                        $badge = getBadgeDetails($p['total_approved_clients'] ?? 0);
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($u['name']); ?></strong></td>
                        <td style="font-size: 0.85rem; color: var(--text-muted);"><?php echo htmlspecialchars($p['bio'] ?? 'N/A'); ?></td>
                        <td>
                            <span class="badge-sticker <?php echo $badge['css_class']; ?>">
                                <?php echo $badge['icon'] . ' ' . $badge['name']; ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="" style="display: flex; gap: 0.5rem; align-items: center;">
                                <input type="hidden" name="partner_id" value="<?php echo $p['id']; ?>">
                                <label style="cursor: pointer; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                                    <input type="checkbox" name="show_on_team" <?php echo !empty($p['is_approved']) ? 'checked' : ''; ?> style="width: 18px; height: 18px;">
                                    <?php echo !empty($p['is_approved']) ? 'Visible on Website' : 'Hidden'; ?>
                                </label>
                        </td>
                        <td>
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
