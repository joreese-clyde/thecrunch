<?php
session_name('kitchen_session');
session_start();
include '../../db/connect.php';
/* =============================
   CHECK IF USER IS LOGGED IN AND IS KITCHEN STAFF
============================= */
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$userQuery = mysqli_query($connect2db,
    "SELECT branch_id, firstname, lastname, role_id FROM accounts WHERE id='$user_id' LIMIT 1"
);
$userData = mysqli_fetch_assoc($userQuery);

// Only allow kitchen staff role (role_id = 4)
if (!$userData || $userData['role_id'] != 4) {
    header('Location: ../login.php');
    exit();
}

$branch_id         = $userData['branch_id'] ?? 0;
$kitchen_branch_id = $branch_id;
$kitchenName       = trim(($userData['firstname'] ?? '') . ' ' . ($userData['lastname'] ?? ''));

/* =============================
   HANDLE MARK AS COMPLETED
============================= */
$msg = "";
$msgClass = "";

if (isset($_POST['mark_completed'])) {
    $order_id = intval($_POST['order_id']);

    $update = mysqli_query($connect2db,
        "UPDATE orders 
         SET status='4', 
             kitchen_completed_at=NOW(),
             kitchen_name='" . mysqli_real_escape_string($connect2db, $kitchenName) . "'
         WHERE id='$order_id' AND status=3 AND branch_id='$branch_id'"
    );

    if ($update && mysqli_affected_rows($connect2db) > 0) {
        $msg = "Order #$order_id marked as completed!";
        $msgClass = "success";
    } else {
        $msg = "Failed to mark Order #$order_id as completed.";
        $msgClass = "error";
    }
}

/* =============================
   FETCH IN-KITCHEN ORDERS
============================= */
$kitchenOrders = mysqli_query($connect2db,
    "SELECT * FROM orders
     WHERE status=3 AND branch_id='$branch_id'
     ORDER BY cashier_processed_at ASC"
);

/* =============================
   FETCH RECENTLY COMPLETED ORDERS
============================= */
$completedOrders = mysqli_query($connect2db,
    "SELECT * FROM orders
     WHERE status=4 AND branch_id='$branch_id'
     AND DATE(kitchen_completed_at)=CURDATE()
     ORDER BY kitchen_completed_at DESC
     LIMIT 10"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kitchen | The Crunch</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/kitchen.css">
<meta http-equiv="refresh" content="15">
</head>
<body>

<div class="cashier-header">
    <h1>Kitchen Dashboard</h1>
    <div class="header-links">
        <span class="cashier-badge">Kitchen Staff: <?php echo htmlspecialchars($kitchenName); ?></span>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="kitchen-container">

<?php if ($msg !== ""): ?>
<div class="msg <?php echo $msgClass; ?>"><?php echo $msg; ?></div>
<?php endif; ?>

<!-- ORDERS TO PREPARE -->
<div class="section-box">
    <h2>Orders to Prepare</h2>

    <?php if ($kitchenOrders && mysqli_num_rows($kitchenOrders) > 0): ?>
    <div class="orders-grid">

    <?php while ($order = mysqli_fetch_assoc($kitchenOrders)): ?>
    <div class="kitchen-card">

        <div class="card-top">
            <div>
                <span class="order-number">Order #<?php echo $order['id']; ?></span>
                <span class="beeper-tag">Beeper: <?php echo htmlspecialchars($order['beeper_number'] ?? 'N/A'); ?></span>
            </div>
            <span class="status-badge status-kitchen">In Kitchen</span>
        </div>

        <div class="card-meta">
            <span>Cashier: <?php echo htmlspecialchars($order['cashier_name'] ?? 'N/A'); ?></span>
            <span>Received: <?php echo date('h:i A', strtotime($order['cashier_processed_at'])); ?></span>
        </div>

        <?php if (!empty($order['concerns'])): ?>
        <div class="concerns-box">
            <strong>Concerns:</strong> <?php echo htmlspecialchars($order['concerns']); ?>
        </div>
        <?php endif; ?>

        <!-- ITEMS -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Sauces Applied</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $items = mysqli_query($connect2db,
                "SELECT oi.id AS order_item_id, oi.quantity, 
                        COALESCE(mi.item_name, oi.item_name) AS item_name
                 FROM order_items oi
                 LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
                 WHERE oi.order_id='{$order['id']}'"
            );

            while ($item = mysqli_fetch_assoc($items)):

                $saucesRes = mysqli_query($connect2db,
                    "SELECT s.name 
                     FROM order_item_sauces ois
                     LEFT JOIN sauces s ON s.id = ois.sauce_id
                     WHERE ois.order_item_id='{$item['order_item_id']}'
                     ORDER BY ois.id ASC"
                );

                $sauceNames = [];
                while ($s = mysqli_fetch_assoc($saucesRes)) {
                    $sauceNames[] = $s['name'];
                }

                $sauceText = implode(', ', $sauceNames);
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($item['item_name'] ?? 'Unknown'); ?></strong></td>
                <td class="qty-cell"><?php echo $item['quantity']; ?></td>
                <td>
                    <?php echo !empty($sauceText) ? htmlspecialchars($sauceText) : '—'; ?>
                </td>
            </tr>
            <?php endwhile; ?>

            </tbody>
        </table>

        <!-- FOOTER -->
        <div class="card-footer">
            <span class="payment-info">
                <?php
                $paymentMode = match((string)$order['payment_method']) {
                    '1' => 'Cash',
                    '2' => 'GCash',
                    default => 'Unknown'
                };
                ?>
                Mode: <?php echo $paymentMode; ?> | Total: ₱<?php echo number_format($order['total_amount'], 2); ?>
            </span>

            <div class="footer-buttons">
                <a href="print-receipt.php?order_id=<?php echo $order['id']; ?>" 
                   target="_blank" class="btn-print">
                   Print Receipt
                </a>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <button type="submit" name="mark_completed" class="btn-done"
                        onclick="return confirm('Mark Order #<?php echo $order['id']; ?> as completed?');">
                        Mark Completed
                    </button>
                </form>
            </div>
        </div>

    </div>
    <?php endwhile; ?>

    </div>
    <?php else: ?>
        <p class="empty-msg">No orders to prepare right now.</p>
    <?php endif; ?>
</div>

<!-- COMPLETED -->
<div class="section-box">
    <h2>Recently Completed</h2>

    <?php if ($completedOrders && mysqli_num_rows($completedOrders) > 0): ?>
        <?php while ($co = mysqli_fetch_assoc($completedOrders)): ?>
        <div class="completed-card">
            <div class="completed-head">
                <strong>Order #<?php echo $co['id']; ?></strong>
                <span class="beeper-sm">Beeper: <?php echo htmlspecialchars($co['beeper_number'] ?? 'N/A'); ?></span>
                <span class="status-badge status-completed">Completed</span>
            </div>

            <p>
                Total: ₱<?php echo number_format($co['total_amount'], 2); ?> | 
                Done: <?php echo date('h:i A', strtotime($co['kitchen_completed_at'])); ?>
            </p>

            <div class="footer-buttons">
                <a href="print-receipt.php?order_id=<?php echo $co['id']; ?>" 
                   target="_blank" class="btn-print">
                   Print Receipt
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="empty-msg">No completed orders yet today.</p>
    <?php endif; ?>
</div>

</div>
</body>
</html>