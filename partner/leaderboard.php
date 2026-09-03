<?php
define('PAGE_TITLE', 'Leaderboard & Rank');
require_once __DIR__ . '/header.php';

// Fetch all approved partners and compute leaderboard
$allPartners = insforge()->select('partners');
$allUsers = insforge()->select('users');
$usersMap = [];
foreach ($allUsers as $u) {
    $usersMap[$u['id']] = $u;
}

// Sort by total_approved_clients descending
usort($allPartners, function ($a, $b) {
    return ($b['total_approved_clients'] ?? 0) <=> ($a['total_approved_clients'] ?? 0);
});

// Calculate next level progress
$mySales = $partner['total_approved_clients'] ?? 0;
$nextLevelTarget = 10;
$nextBadgeName = 'Premium Partner';

if ($mySales >= 100) {
    $nextLevelTarget = $mySales;
    $nextBadgeName = 'Sales God (Max Tier achieved!)';
} elseif ($mySales >= 50) {
    $nextLevelTarget = 100;
    $nextBadgeName = 'Sales God';
} elseif ($mySales >= 10) {
    $nextLevelTarget = 50;
    $nextBadgeName = 'Diamond Partner';
}

$neededSales = max(0, $nextLevelTarget - $mySales);
$progressPct = min(100, round(($mySales / $nextLevelTarget) * 100));
?>

<h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Partner Leaderboard & My Rank</h1>
<p style="color: var(--text-muted); margin-bottom: 2rem;">Compete with certified partners nationwide and unlock higher commission rates.</p>

<!-- Top Section: My Rank & Progress -->
<div class="card" style="margin-bottom: 2.5rem; border-left: 4px solid var(--secondary-accent);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
        <div>
            <div style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Your Current Status</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: var(--text-color); margin-top: 0.2rem;">
                <?php echo $badge['icon'] . ' ' . $badge['name']; ?>
            </div>
            <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.3rem;">
                Closed Sales: <strong><?php echo $mySales; ?></strong> | Commission Rate: <strong style="color: var(--primary-accent);"><?php echo number_format($partner['commission_percentage'], 0); ?>%</strong>
            </p>
        </div>

        <div style="flex: 1; min-width: 250px; max-width: 400px;">
            <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.4rem;">
                <span>Progress to <?php echo $nextBadgeName; ?></span>
                <span><?php echo $mySales; ?> / <?php echo $nextLevelTarget; ?> Sales</span>
            </div>
            <div style="width: 100%; height: 12px; background: var(--border-color); border-radius: 6px; overflow: hidden;">
                <div style="width: <?php echo $progressPct; ?>%; height: 100%; background: linear-gradient(90deg, var(--secondary-accent), var(--primary-accent)); border-radius: 6px; transition: width 0.8s ease;"></div>
            </div>
            <small style="color: var(--text-light); margin-top: 0.3rem; display: block;">
                <?php echo $neededSales > 0 ? "Only $neededSales more verified sales to reach next commission tier!" : "Top Tier Reached!"; ?>
            </small>
        </div>
    </div>
</div>

<!-- Leaderboard Table -->
<div class="table-responsive">
    <table class="data-table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Partner Name</th>
                <th>Badge Tier</th>
                <th>Total Verified Sales</th>
                <th>Commission Rate</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($allPartners)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                        No partner rankings available yet.
                    </td>
                </tr>
            <?php else: ?>
                <?php $rank = 1; ?>
                <?php foreach ($allPartners as $p): ?>
                    <?php 
                        $u = $usersMap[$p['user_id']] ?? ['name' => 'Partner ' . $p['id']];
                        $pBadge = getBadgeDetails($p['total_approved_clients'] ?? 0);
                        $isMe = ($p['user_id'] === $user['id']);
                        $rankMedal = "#" . $rank;
                        if ($rank === 1) $rankMedal = "🥇 #1";
                        if ($rank === 2) $rankMedal = "🥈 #2";
                        if ($rank === 3) $rankMedal = "🥉 #3";
                    ?>
                    <tr class="<?php echo $isMe ? 'highlight-user-row' : ''; ?>">
                        <td style="font-weight: bold; font-size: 1.1rem;"><?php echo $rankMedal; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($u['name']); ?></strong>
                            <?php if ($isMe): ?>
                                <span style="background: var(--primary-accent); color: #fff; padding: 2px 6px; border-radius: 10px; font-size: 0.7rem; margin-left: 0.4rem;">YOU</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge-sticker <?php echo $pBadge['css_class']; ?>">
                                <?php echo $pBadge['icon'] . ' ' . $pBadge['name']; ?>
                            </span>
                        </td>
                        <td style="font-weight: 800; font-size: 1.1rem;"><?php echo $p['total_approved_clients'] ?? 0; ?></td>
                        <td style="font-weight: bold; color: var(--primary-accent);"><?php echo number_format($p['commission_percentage'] ?? 20, 0); ?>%</td>
                    </tr>
                    <?php $rank++; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
