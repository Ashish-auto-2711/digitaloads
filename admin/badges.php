<?php
define('PAGE_TITLE', 'Partner Badges & Level Override');
require_once __DIR__ . '/header.php';

$msg = '';

// Handle Manual Tier Override
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['override_partner_id'])) {
    $pId = $_POST['override_partner_id'];
    $newTier = $_POST['badge_tier'];
    $newComm = (float) $_POST['commission_percentage'];

    insforge()->update('partners', $pId, [
        'badge_tier' => $newTier,
        'commission_percentage' => $newComm
    ]);
    $msg = "Manual Override applied! Partner badge and commission updated instantly.";
}

$allPartners = insforge()->select('partners');
$allUsers = insforge()->select('users');
$usersMap = [];
foreach ($allUsers as $u) {
    $usersMap[$u['id']] = $u;
}
?>

<h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Partner Badges, Levels & Manual Overrides</h1>
<p style="color: var(--text-muted); margin-bottom: 2rem;">Review automatic tier leveling thresholds or manually adjust partner ranks.</p>

<?php if (!empty($msg)): ?>
    <div style="background: rgba(39, 174, 96, 0.15); color: #27ae60; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<!-- Auto-Tier System Rules Table -->
<div class="card" style="margin-bottom: 2.5rem; border-left: 4px solid var(--secondary-accent);">
    <h3 style="margin-bottom: 1rem; color: var(--primary-accent);">Automated Gamification Thresholds</h3>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Badge Tier</th>
                    <th>Sales Threshold</th>
                    <th>Default Commission %</th>
                    <th>Badge Graphic Preview</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Bronze Partner</strong></td>
                    <td>0 to 9 Verified Sales</td>
                    <td>20%</td>
                    <td><span class="badge-sticker badge-bronze">🥉 Bronze</span></td>
                </tr>
                <tr>
                    <td><strong>Premium Partner</strong></td>
                    <td>10 to 49 Verified Sales</td>
                    <td>25%</td>
                    <td><span class="badge-sticker badge-premium">🥈 Premium</span></td>
                </tr>
                <tr>
                    <td><strong>Diamond Partner</strong></td>
                    <td>50 to 99 Verified Sales</td>
                    <td>30%</td>
                    <td><span class="badge-sticker badge-diamond">💎 Diamond</span></td>
                </tr>
                <tr>
                    <td><strong>Sales God</strong></td>
                    <td>100+ Verified Sales</td>
                    <td>35%</td>
                    <td><span class="badge-sticker badge-sales-god">👑 Sales God</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Manual Partner Level Override Form Table -->
<div class="card">
    <h3 style="margin-bottom: 1rem; color: var(--primary-accent);">Partner Manual Level Override</h3>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Partner Name</th>
                    <th>Verified Sales</th>
                    <th>Current Tier</th>
                    <th>Current Rate</th>
                    <th>Manual Override</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allPartners)): ?>
                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No partners registered yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($allPartners as $p): ?>
                        <?php 
                            $u = $usersMap[$p['user_id']] ?? ['name' => 'Partner ' . $p['id']];
                            $badge = getBadgeDetails($p['total_approved_clients'] ?? 0);
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($u['name']); ?></strong></td>
                            <td><?php echo $p['total_approved_clients'] ?? 0; ?></td>
                            <td>
                                <span class="badge-sticker <?php echo $badge['css_class']; ?>">
                                    <?php echo $badge['icon'] . ' ' . $badge['name']; ?>
                                </span>
                            </td>
                            <td style="font-weight: bold; color: var(--primary-accent);"><?php echo number_format($p['commission_percentage'] ?? 20, 0); ?>%</td>
                            <td>
                                <form method="POST" action="" style="display: flex; gap: 0.5rem; align-items: center;">
                                    <input type="hidden" name="override_partner_id" value="<?php echo $p['id']; ?>">
                                    <select name="badge_tier" class="form-control" style="width: auto; margin-bottom: 0;">
                                        <option value="bronze" <?php echo (($p['badge_tier']??'') === 'bronze') ? 'selected' : ''; ?>>Bronze (20%)</option>
                                        <option value="premium" <?php echo (($p['badge_tier']??'') === 'premium') ? 'selected' : ''; ?>>Premium (25%)</option>
                                        <option value="diamond" <?php echo (($p['badge_tier']??'') === 'diamond') ? 'selected' : ''; ?>>Diamond (30%)</option>
                                        <option value="sales_god" <?php echo (($p['badge_tier']??'') === 'sales_god') ? 'selected' : ''; ?>>Sales God (35%)</option>
                                    </select>
                                    <input type="number" step="0.5" name="commission_percentage" value="<?php echo $p['commission_percentage'] ?? 20; ?>" class="form-control" style="width: 80px; margin-bottom: 0;">
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
