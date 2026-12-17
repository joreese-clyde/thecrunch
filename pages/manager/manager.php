<?php
session_name('manager_session');
session_start();
include '../../db/connect.php';

// ✅ FIX TIMEZONE
date_default_timezone_set('Asia/Manila');

// Fetch manager info
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userQuery = mysqli_query($connect2db,
    "SELECT branch_id, firstname, lastname 
     FROM accounts 
     WHERE id='{$_SESSION['user_id']}' 
     LIMIT 1"
);

$userData = mysqli_fetch_assoc($userQuery);

// Manager's branch
$branch_id = $userData['branch_id'] ?? 0;

// Manager's name
$managerName = trim(($userData['firstname'] ?? '') . ' ' . ($userData['lastname'] ?? ''));

/* =============================
   SEARCH FILTERS
============================= */
$search_date  = $_GET['search_date'] ?? '';
$search_order = $_GET['search_order'] ?? '';
$search_view  = $_GET['view'] ?? 'all';
$search_status = $_GET['status'] ?? '';

/* =============================
   BUILD QUERY
============================= */
$where = "WHERE o.branch_id='$branch_id'";

if ($search_order !== '') {
    $safeOrder = intval($search_order);
    $where .= " AND o.id='$safeOrder'";
}

if ($search_date !== '') {
    $safeDate = mysqli_real_escape_string($connect2db, $search_date);
    $where .= " AND DATE(o.created_at)='$safeDate'";
}

if ($search_status !== '') {
    $safeStatus = intval($search_status);
    $where .= " AND o.status='$safeStatus'";
}

if ($search_view === 'cashier') {
    $where .= " AND o.cashier_processed_at IS NOT NULL";
} elseif ($search_view === 'kitchen') {
    $where .= " AND o.kitchen_completed_at IS NOT NULL";
}

// Orders Query
$ordersQuery = mysqli_query($connect2db,
    "SELECT o.*, s.status_name 
     FROM orders o
     LEFT JOIN status s ON o.status = s.id
     $where 
     ORDER BY o.created_at DESC 
     LIMIT 100"
);

/* =============================
   STATS
============================= */
$todayDate = date('Y-m-d');

// ✅ FIX: Only count COMPLETED orders for revenue
$statTotal = mysqli_fetch_assoc(mysqli_query($connect2db,
    "SELECT COUNT(*) as cnt, COALESCE(SUM(total_amount),0) as revenue 
     FROM orders 
     WHERE branch_id='$branch_id' 
     AND DATE(created_at)='$todayDate'"
));

// =============================
// GET STATUS IDS (FIXED LOWERCASE)
// =============================
$statuses = [];
$statusQuery = mysqli_query($connect2db, "SELECT id, status_name FROM status");

while($s = mysqli_fetch_assoc($statusQuery)) {
    $statuses[strtolower($s['status_name'])] = $s['id']; // ✅ FIX HERE
}

// SAFE fallback (avoid undefined index)
$pending_id   = $statuses['pending']   ?? 0;
$cashier_id   = $statuses['in cashier'] ?? 0;
$kitchen_id   = $statuses['in kitchen'] ?? 0;
$completed_id = $statuses['completed'] ?? 0;
$paid_id      = $statuses['paid'] ?? 0;
$canceled_id  = $statuses['canceled'] ?? 0;

// =============================
// STATUS COUNTS
// =============================
$statPending = mysqli_fetch_assoc(mysqli_query($connect2db,
    "SELECT COUNT(*) as cnt 
     FROM orders 
     WHERE branch_id='$branch_id' AND status='$pending_id' AND DATE(created_at)='$todayDate'"
));

$statInCashier = mysqli_fetch_assoc(mysqli_query($connect2db,
    "SELECT COUNT(*) as cnt 
     FROM orders 
     WHERE branch_id='$branch_id' AND status='$cashier_id' AND DATE(created_at)='$todayDate'"
));

$statInKitchen = mysqli_fetch_assoc(mysqli_query($connect2db,
    "SELECT COUNT(*) as cnt 
     FROM orders 
     WHERE branch_id='$branch_id' AND status='$kitchen_id' AND DATE(created_at)='$todayDate'"
));

$statCompleted = mysqli_fetch_assoc(mysqli_query($connect2db,
    "SELECT COUNT(*) as cnt 
     FROM orders 
     WHERE branch_id='$branch_id' AND status='$completed_id' AND DATE(created_at)='$todayDate'"
));

$statPaid = mysqli_fetch_assoc(mysqli_query($connect2db,
    "SELECT COUNT(*) as cnt 
     FROM orders 
     WHERE branch_id='$branch_id' AND status='$paid_id' AND DATE(created_at)='$todayDate'"
));

$statCanceled = mysqli_fetch_assoc(mysqli_query($connect2db,
    "SELECT COUNT(*) as cnt 
     FROM orders 
     WHERE branch_id='$branch_id' AND status='$canceled_id' AND DATE(created_at)='$todayDate'"
));

/* =============================
   STATUS BADGE FUNCTION
============================= */
function getStatusBadgeClass($status_id, $status_name) {
    $status_name = strtolower($status_name);
    switch($status_name) {
        case 'pending': return 'status-pending';
        case 'in cashier': return 'status-cashier';
        case 'in kitchen': return 'status-kitchen';
        case 'completed': return 'status-completed';
        case 'paid': return 'status-paid';
        case 'canceled': return 'status-canceled';
        default: return 'status-default';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manager | The Crunch</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/manager.css">
</head>
<body>

<!-- ============================
     HEADER
============================= -->
<div class="manager-header">
    <h1>Manager Dashboard</h1>
    <div class="header-links">
        <span style="color:#FEC627; font-weight:600; margin-right:15px;">
            Manager's Name: <?php echo htmlspecialchars($managerName); ?>
        </span>
        <a href="menu-stats.php">Menu Status</a>
        <a href="sales-report.php">Sales Report</a>
        <a href="employees.php">Manage Employees</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="manager-container">

<!-- ============================
     TODAY'S STATS (Updated with all statuses)
============================= -->
<div class="stats-row">
    <div class="stat-card">
        <span class="stat-number"><?php echo $statTotal['cnt']; ?></span>
        <span class="stat-label">Today's Orders</span>
    </div>
    <div class="stat-card">
        <span class="stat-number">₱<?php echo number_format($statTotal['revenue'], 2); ?></span>
        <span class="stat-label">Today's Revenue</span>
    </div>
    <div class="stat-card stat-pending">
        <span class="stat-number"><?php echo $statPending['cnt']; ?></span>
        <span class="stat-label">Pending</span>
    </div>
    <div class="stat-card stat-cashier">
        <span class="stat-number"><?php echo $statInCashier['cnt']; ?></span>
        <span class="stat-label">In Cashier</span>
    </div>
    <div class="stat-card stat-kitchen">
        <span class="stat-number"><?php echo $statInKitchen['cnt']; ?></span>
        <span class="stat-label">In Kitchen</span>
    </div>
    <div class="stat-card stat-done">
        <span class="stat-number"><?php echo $statCompleted['cnt']; ?></span>
        <span class="stat-label">Completed</span>
    </div>
    <div class="stat-card stat-paid">
        <span class="stat-number"><?php echo $statPaid['cnt']; ?></span>
        <span class="stat-label">Paid</span>
    </div>
    <div class="stat-card stat-canceled">
        <span class="stat-number"><?php echo $statCanceled['cnt']; ?></span>
        <span class="stat-label">Canceled</span>
    </div>
</div>

<!-- ============================
     SEARCH & FILTERS (Updated with status filter)
============================= -->
<div class="section-box">
    <h2>Order History</h2>
    <form method="GET" class="search-form">
        <div class="search-fields">
            <div class="field">
                <label>Search by Date</label>
                <input type="date" name="search_date" value="<?php echo htmlspecialchars($search_date); ?>">
            </div>
            <div class="field">
                <label>Search by Order #</label>
                <input type="number" name="search_order" placeholder="e.g. 25" value="<?php echo htmlspecialchars($search_order); ?>">
            </div>
            <div class="field">
                <label>View</label>
                <select name="view">
                    <option value="all" <?php if ($search_view === 'all') echo 'selected'; ?>>All Orders</option>
                    <option value="cashier" <?php if ($search_view === 'cashier') echo 'selected'; ?>>Cashier History</option>
                    <option value="kitchen" <?php if ($search_view === 'kitchen') echo 'selected'; ?>>Kitchen History</option>
                </select>
            </div>
        </div>
        
        <!-- Status Filter -->
        <div class="status-filter">
            <label style="display: block; margin-bottom: 8px; font-weight: 500;">Filter by Status:</label>
            <div class="filter-buttons">
                <a href="?<?php echo http_build_query(array_merge($_GET, ['status' => ''])); ?>" class="filter-btn <?php echo empty($search_status) ? 'active' : ''; ?>">All</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['status' => $statuses['pending']])); ?>" class="filter-btn <?php echo $search_status == $statuses['pending'] ? 'active' : ''; ?>">Pending</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['status' => $statuses['in cashier']])); ?>" class="filter-btn <?php echo $search_status == $statuses['in cashier'] ? 'active' : ''; ?>">In Cashier</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['status' => $statuses['in kitchen']])); ?>" class="filter-btn <?php echo $search_status == $statuses['in kitchen'] ? 'active' : ''; ?>">In Kitchen</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['status' => $statuses['completed']])); ?>" class="filter-btn <?php echo $search_status == $statuses['completed'] ? 'active' : ''; ?>">Completed</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['status' => $statuses['paid']])); ?>" class="filter-btn <?php echo $search_status == $statuses['paid'] ? 'active' : ''; ?>">Paid</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['status' => $statuses['canceled']])); ?>" class="filter-btn <?php echo $search_status == $statuses['canceled'] ? 'active' : ''; ?>">Canceled</a>
            </div>
        </div>
        
        <div class="search-actions">
            <button type="submit" class="btn-search">Search</button>
            <a href="manager.php" class="btn-reset">Reset</a>
        </div>
    </form>
</div>

<!-- ============================
     ORDERS LIST (Updated with proper status display)
============================= -->
<div class="section-box">

<?php if ($ordersQuery && mysqli_num_rows($ordersQuery) > 0): ?>

    <?php while ($order = mysqli_fetch_assoc($ordersQuery)): 
        // Get status name and class
        $statusName = $order['status_name'] ?? 'Unknown';
        $statusClass = getStatusBadgeClass($order['status'], $statusName);
    ?>
    <div class="order-card">

        <div class="order-head">
            <div class="order-id-block">
                <strong>Order #<?php echo $order['id']; ?></strong>
                <span class="status-badge <?php echo $statusClass; ?>">
                    <?php echo htmlspecialchars(ucfirst($statusName)); ?>
                </span>
            </div>
            <span class="order-datetime">
                <?php echo date('M d, Y — h:i A', strtotime($order['created_at'])); ?>
            </span>
        </div>

        <!-- Order Info -->
        <div class="order-info-grid">
            <div class="info-item">
                <span class="info-label">Mode of Payment</span>
                <span class="info-value">
                    <?php
                        echo match((string)$order['payment_method']) {
                            '1' => 'Cash',
                            '2' => 'GCash',
                            default => 'Unknown'
                        };
                    ?>
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Total</span>
                <span class="info-value total-val">₱<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>

        <!-- Payment Status -->
        <div class="order-info-grid">
            <div class="info-item">
                <span class="info-label">Payment Status</span>
                <span class="info-value">
                    <?php 
                        if (floatval($order['amount_paid']) > 0) {
                            echo '<span class="payment-paid">PAID</span>';
                        } else {
                            echo '<span class="payment-pending">PENDING</span>';
                        }
                    ?>
                </span>
            </div>
            <div class="info-item">
                <span class="info-label">Amount Paid</span>
                <span class="info-value">₱<?php echo number_format($order['amount_paid'], 2); ?></span>
            </div>
        </div>

        <!-- Cashier Info -->
        <?php if (!empty($order['cashier_name'])): ?>
        <div class="history-row cashier-row">
            <span class="history-icon">Cashier</span>
            <span>
                <strong><?php echo htmlspecialchars($order['cashier_name']); ?></strong>
                <?php if ($order['cashier_processed_at']): ?>
                    — Processed: <?php echo date('M d, Y h:i A', strtotime($order['cashier_processed_at'])); ?>
                <?php endif; ?>
            </span>
        </div>
        <?php endif; ?>

        <!-- Kitchen Info -->
        <?php if (!empty($order['kitchen_completed_at'])): ?>
        <div class="history-row kitchen-row">
            <span class="history-icon">Kitchen</span>
            <span>
                <?php 
                    $kitchenName = !empty($order['kitchen_name']) ? $order['kitchen_name'] : 'Staff';
                ?>
                <strong><?php echo htmlspecialchars($kitchenName); ?></strong>
                — Completed: <?php echo date('M d, Y h:i A', strtotime($order['kitchen_completed_at'])); ?>
            </span>
        </div>
        <?php endif; ?>

        <!-- Concerns -->
        <?php if (!empty($order['concerns'])): ?>
        <div class="concerns-box">
            <strong>Concerns:</strong> <?php echo htmlspecialchars($order['concerns']); ?>
        </div>
        <?php endif; ?>

        <!-- Order Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Sauces</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $itemsRes = mysqli_query($connect2db,
                    "SELECT oi.id AS order_item_id, oi.quantity, oi.price, oi.subtotal, mi.item_name
                     FROM order_items oi
                     LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
                     WHERE oi.order_id='{$order['id']}'"
                );
                while($item = mysqli_fetch_assoc($itemsRes)):
                    $saucesRes = mysqli_query($connect2db,
                        "SELECT s.name FROM order_item_sauces ois
                         LEFT JOIN sauces s ON ois.sauce_id = s.id
                         WHERE ois.order_item_id='{$item['order_item_id']}'"
                    );
                    $sauces = [];
                    while($sRow = mysqli_fetch_assoc($saucesRes)) $sauces[] = $sRow['name'];
            ?>
                 <tr>
                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>
                        <?php foreach($sauces as $s): ?>
                        <span class="sauce-badge"><?php echo htmlspecialchars($s); ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                    <td>₱<?php echo number_format($item['subtotal'], 2); ?></td>
                 </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    </div>
    <?php endwhile; ?>

<?php else: ?>
    <p class="empty-msg">No orders found matching your search.</p>
<?php endif; ?>

</div>
</div>

</body>
</html>