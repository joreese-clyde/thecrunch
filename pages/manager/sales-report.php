<?php
session_name('manager_session'); 
session_start();
include '../../db/connect.php';

// Ensure user is logged in and is manager
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['user_role']) !== 'manager') {
    header("Location: login.php");
    exit();
}

$managerBranchId = intval($_SESSION['branch_id']); // Manager's branch

// FILTER (default = all)
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// ================================
// MAIN SALES QUERY
// ================================
$salesQuery = mysqli_query($connect2db, "
    SELECT 
        o.id AS order_id,
        o.reference_number,
        o.total_amount,
        o.amount_paid,
        o.payment_method,
        s.status_name,
        o.cashier_name,
        o.kitchen_name,
        o.created_at,
        ct.name AS customer_type_name,
        o.discount_id_number,
        o.discount_amount
    FROM orders o
    LEFT JOIN status s ON o.status = s.id
    LEFT JOIN discount_categories ct ON o.customer_type = ct.id
    WHERE o.branch_id = $managerBranchId
    ORDER BY o.created_at DESC
");

// ================================
// DISCOUNT ORDERS (customer_type > 1)
// ================================
$discountTableQuery = mysqli_query($connect2db, "
    SELECT 
        o.id AS order_id,
        o.reference_number,
        o.total_amount,
        o.amount_paid,
        o.payment_method,
        s.status_name,
        o.cashier_name,
        o.kitchen_name,
        o.created_at,
        ct.name AS customer_type_name,
        di.discount_id_number,
        di.discount_amount
    FROM discount_information di
    LEFT JOIN orders o ON di.order_id = o.id
    LEFT JOIN status s ON o.status = s.id
    LEFT JOIN discount_categories ct ON di.customer_type = ct.id
    WHERE o.branch_id = $managerBranchId
    AND di.customer_type > 1
    ORDER BY o.created_at DESC
");

// ================================
// HELPERS
// ================================
function statusBadgeClass($status_name) {
    switch(strtolower($status_name)) {
        case 'pending': return 'status-pending';
        case 'in cashier': return 'status-in_cashier';
        case 'in kitchen': return 'status-in_kitchen';
        case 'completed': return 'status-completed';
        case 'paid': return 'status-completed';
        case 'canceled': return 'status-canceled';
        default: return 'status-pending';
    }
}
// Map branch IDs to names
$branchNames = [
    1 => 'Quezon Avenue',
    2 => 'Gaisano',
];

// Get manager's branch name safely
$managerBranchName = isset($branchNames[$_SESSION['branch_id']]) 
    ? $branchNames[$_SESSION['branch_id']] 
    : 'Unknown Branch';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sales Report | Manager</title>
<link rel="stylesheet" href="../../css/sales-report.css">
</head>
<body>

<div class="manager-header">
    <h1>Sales Report | My Branch</h1>
    <div class="header-links">
        <span class="manager-name-box">
            Manager's Branch: <?= htmlspecialchars($managerBranchName) ?>
        </span>
        <a href="manager.php">Dashboard</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="manager-container section-box">
    <h2>Orders Overview</h2>

    <!-- FILTER -->
    <div style="display:flex; gap:10px; align-items:center;">
        <button class="print-btn" onclick="window.print()">Print Report</button>

        <select onchange="window.location.href='?filter=' + this.value" class="print-btn">
            <option value="all" <?= ($filter=='all')?'selected':'' ?>>All Orders</option>
            <option value="discount" <?= ($filter=='discount')?'selected':'' ?>>Discounted Orders</option>
        </select>
    </div>

    <!-- =========================
         ORDERS TABLE
    ========================== -->
    <?php if ($filter == 'all'): ?>
        <table class="sales-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Cashier</th>
                    <th>Kitchen</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                    <th>Amount Paid</th>
                    <th>Payment Method</th>
                    <th>Customer Type</th>
                    <th>Reference #</th>
                    <th>Discount #</th>
                    <th>Discount Amount</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($salesQuery) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($salesQuery)): ?>
                        <tr>
                            <td><?= $row['order_id'] ?></td>
                            <td><?= htmlspecialchars($row['cashier_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['kitchen_name'] ?? '-') ?></td>
                            <td>
                                <span class="status-badge <?= statusBadgeClass($row['status_name']) ?>">
                                    <?= htmlspecialchars($row['status_name'] ?? 'Unknown') ?>
                                </span>
                            </td>
                            <td><?= number_format($row['total_amount'], 2) ?></td>
                            <td><?= number_format($row['amount_paid'], 2) ?></td>
                            <td><?= ($row['payment_method'] == 1) ? 'Cash' : 'Gcash' ?></td>
                            <td><?= htmlspecialchars($row['customer_type_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['reference_number'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['discount_id_number'] ?? '-') ?></td>
                            <td><?= number_format($row['discount_amount'], 2) ?></td>
                            <td><?= $row['created_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" style="text-align:center; padding:20px;">No orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <table class="sales-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Cashier</th>
                    <th>Kitchen</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                    <th>Amount Paid</th>
                    <th>Payment Method</th>
                    <th>Customer Type</th>
                    <th>Reference #</th>
                    <th>Discount #</th>
                    <th>Discount Amount</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($discountTableQuery) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($discountTableQuery)): ?>
                        <tr>
                            <td><?= $row['order_id'] ?></td>
                            <td><?= htmlspecialchars($row['cashier_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['kitchen_name'] ?? '-') ?></td>
                            <td>
                                <span class="status-badge <?= statusBadgeClass($row['status_name']) ?>">
                                    <?= htmlspecialchars($row['status_name'] ?? 'Unknown') ?>
                                </span>
                            </td>
                            <td><?= number_format($row['total_amount'], 2) ?></td>
                            <td><?= number_format($row['amount_paid'], 2) ?></td>
                            <td><?= ($row['payment_method'] == 1) ? 'Cash' : 'Gcash' ?></td>
                            <td><?= htmlspecialchars($row['customer_type_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['reference_number'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['discount_id_number'] ?? '-') ?></td>
                            <td><?= number_format($row['discount_amount'], 2) ?></td>
                            <td><?= $row['created_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="13" style="text-align:center; padding:20px;">No orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
</body>
</html>