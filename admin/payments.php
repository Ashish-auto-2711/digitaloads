<?php
define('PAGE_TITLE', 'Payment Status');
require_once __DIR__ . '/header.php';

$allOrders  = insforge()->select('orders');
$allClients = insforge()->select('clients');

$clientsMap = [];
foreach ($allClients as $c) $clientsMap[$c['id']] = $c;

usort($allOrders, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

$msg = '';
$msgType = '';

// Handle payment status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_payment'])) {
    $oid = sanitize($_POST['order_id'] ?? '');
    $payStatus = sanitize($_POST['payment_status'] ?? '');
    $payNote   = sanitize($_POST['payment_note'] ?? '');

    $validPay = ['Unpaid', 'Advance Paid', 'Fully Paid', 'Refunded'];
    if ($oid && in_array($payStatus, $validPay)) {
        $existingArr = insforge()->select('orders', ['id' => $oid]);
        $existing = $existingArr[0] ?? null;
        if ($existing) {
            $existing['payment_status'] = $payStatus;
            $existing['payment_note']   = $payNote;
            $existing['payment_updated_at'] = date('Y-m-d H:i:s');
            insforge()->update('orders', $oid, $existing);
            $msg = "Payment status for Order $oid updated to: $payStatus";
            $msgType = 'success';
        }
    }
    $allOrders = insforge()->select('orders');
    usort($allOrders, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
}

// Stats
$totalRevenue  = array_sum(array_column($allOrders, 'actual_price'));
$unpaidTotal   = 0; $paidTotal = 0; $advanceTotal = 0;
foreach ($allOrders as $o) {
    $ps = $o['payment_status'] ?? 'Unpaid';
    if ($ps === 'Unpaid')       $unpaidTotal  += $o['actual_price'] ?? 0;
    elseif ($ps === 'Fully Paid') $paidTotal  += $o['actual_price'] ?? 0;
    elseif ($ps === 'Advance Paid') $advanceTotal += $o['actual_price'] ?? 0;
}

function payBadge($s) {
    $m = [
        'Unpaid'       => ['#fff3cd','#856404','💰'],
        'Advance Paid' => ['#cce5ff','#004085','💵'],
        'Fully Paid'   => ['#d1e7dd','#0f5132','✅'],
        'Refunded'     => ['#f8d7da','#721c24','↩️'],
    ];
    $c = $m[$s] ?? ['#f0f0f0','#555','•'];
    return "<span style='padding:3px 10px;border-radius:20px;font-size:0.78rem;font-weight:700;background:{$c[0]};color:{$c[1]};'>{$c[2]} {$s}</span>";
}
?>

<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div>
        <h1 style="font-size:1.8rem; margin:0; font-weight:800;">💳 Payment Status</h1>
        <p style="color:var(--text-muted); margin:0.3rem 0 0;">Track and update payment collection status for every order.</p>
    </div>
</div>

<?php if ($msg): ?>
    <div style="margin-bottom:1.2rem; padding:0.9rem 1.2rem; border-radius:10px; font-weight:600; font-size:0.9rem;
        background:<?php echo $msgType==='success'?'rgba(39,174,96,0.12)':'rgba(192,57,43,0.12)'; ?>;
        border:1px solid <?php echo $msgType==='success'?'rgba(39,174,96,0.3)':'rgba(192,57,43,0.3)'; ?>;
        color:<?php echo $msgType==='success'?'#1a7a42':'#922b21'; ?>;">
        <?php echo htmlspecialchars($msg); ?>
    </div>
<?php endif; ?>

<!-- Stats -->
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:1.5rem;">
    <?php foreach ([
        ['Total Order Value','₹'.number_format($totalRevenue,0,'.', ','),'#333'],
        ['Unpaid','₹'.number_format($unpaidTotal,0,'.', ','),'#856404'],
        ['Advance Paid','₹'.number_format($advanceTotal,0,'.', ','),'#004085'],
        ['Fully Paid','₹'.number_format($paidTotal,0,'.', ','),'#27ae60'],
    ] as [$lbl,$val,$col]): ?>
    <div style="background:#fff; border:1px solid var(--border-color); border-radius:14px; padding:1.1rem 1.3rem;">
        <div style="font-size:0.75rem; color:var(--text-muted); font-weight:700; text-transform:uppercase;"><?php echo $lbl; ?></div>
        <div style="font-size:1.7rem; font-weight:900; color:<?php echo $col; ?>; margin-top:0.3rem;"><?php echo $val; ?></div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Orders Payment Table -->
<?php if (empty($allOrders)): ?>
    <div style="text-align:center; padding:3rem; background:#fff; border-radius:20px; border:1px solid var(--border-color); color:var(--text-muted);">
        <div style="font-size:3rem;">📭</div>
        <h3>No orders yet</h3>
    </div>
<?php else: ?>
<div style="background:#fff; border-radius:18px; border:1px solid var(--border-color); overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.04);">
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:0.88rem;">
            <thead>
                <tr style="background:#FAF9F6; border-bottom:2px solid var(--border-color);">
                    <th style="text-align:left; padding:0.8rem 1rem; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.4px; color:var(--text-muted);">Order ID</th>
                    <th style="text-align:left; padding:0.8rem 1rem; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.4px; color:var(--text-muted);">Client</th>
                    <th style="text-align:left; padding:0.8rem 1rem; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.4px; color:var(--text-muted);">Service</th>
                    <th style="text-align:left; padding:0.8rem 1rem; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.4px; color:var(--text-muted);">Grand Total</th>
                    <th style="text-align:left; padding:0.8rem 1rem; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.4px; color:var(--text-muted);">Order Status</th>
                    <th style="text-align:left; padding:0.8rem 1rem; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.4px; color:var(--text-muted);">Payment Status</th>
                    <th style="text-align:left; padding:0.8rem 1rem; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.4px; color:var(--text-muted);">Update Payment</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allOrders as $o):
                    $cl = $clientsMap[$o['client_id']] ?? null;
                    $payStatus = $o['payment_status'] ?? 'Unpaid';
                ?>
                <tr style="border-bottom:1px solid #f5f2ec;">
                    <td style="padding:0.85rem 1rem;">
                        <code style="font-size:0.8rem; font-weight:700; color:var(--primary-accent);"><?php echo htmlspecialchars($o['id']); ?></code><br>
                        <small style="color:var(--text-muted);"><?php echo date('d M Y', strtotime($o['created_at'] ?? 'now')); ?></small>
                    </td>
                    <td style="padding:0.85rem 1rem;">
                        <strong><?php echo htmlspecialchars($cl['name'] ?? '—'); ?></strong><br>
                        <small style="color:var(--text-muted);"><?php echo htmlspecialchars($cl['phone'] ?? ''); ?></small>
                    </td>
                    <td style="padding:0.85rem 1rem; max-width:160px;">
                        <span style="font-size:0.85rem;"><?php echo htmlspecialchars($o['service_name']); ?></span>
                    </td>
                    <td style="padding:0.85rem 1rem; font-weight:800; color:#27ae60;">
                        ₹<?php echo number_format($o['actual_price'] ?? 0, 0, '.', ','); ?>
                    </td>
                    <td style="padding:0.85rem 1rem;">
                        <span style="padding:2px 8px; border-radius:20px; font-size:0.75rem; font-weight:700; background:#FAF9F6; border:1px solid var(--border-color);">
                            <?php echo htmlspecialchars($o['status'] ?? 'Pending'); ?>
                        </span>
                    </td>
                    <td style="padding:0.85rem 1rem;">
                        <?php echo payBadge($payStatus); ?>
                        <?php if (!empty($o['payment_note'])): ?>
                            <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.3rem; font-style:italic;"><?php echo htmlspecialchars($o['payment_note']); ?></div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:0.85rem 1rem;">
                        <form method="POST" style="display:flex; gap:0.4rem; flex-direction:column; min-width:180px;">
                            <input type="hidden" name="update_payment" value="1">
                            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($o['id']); ?>">
                            <select name="payment_status" style="font-size:0.8rem; padding:4px 6px; border:1px solid var(--border-color); border-radius:6px; background:#FAF9F6;">
                                <?php foreach (['Unpaid','Advance Paid','Fully Paid','Refunded'] as $ps): ?>
                                    <option value="<?php echo $ps; ?>" <?php echo ($payStatus === $ps) ? 'selected' : ''; ?>><?php echo $ps; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="payment_note" value="<?php echo htmlspecialchars($o['payment_note'] ?? ''); ?>" placeholder="Note (optional)" style="font-size:0.78rem; padding:4px 6px; border:1px solid var(--border-color); border-radius:6px;">
                            <button type="submit" class="btn btn-primary btn-sm" style="font-size:0.78rem; padding:4px 10px; font-weight:700;">✔ Update</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
