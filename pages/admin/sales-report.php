<?php
session_name('admin_session');
session_start();
include '../../db/connect.php';

// Branch filter
$branchFilter = isset($_GET['branch']) ? intval($_GET['branch']) : 0;
$whereBranch = $branchFilter ? "AND o.branch_id = $branchFilter" : "";

// Filter: all or discounted
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// ================================
// FETCH BRANCHES FOR DROPDOWN
// ================================
$branchesQuery = mysqli_query($connect2db, "SELECT * FROM branches ORDER BY branch_name ASC");

// ================================
// FETCH ORDERS BASED ON FILTER
// ================================
if ($filter == 'discount') {
    // Only discounted orders (customer_type > 1)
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
            o.branch_id,
            ct.name AS customer_type_name,
            di.discount_id_number,
            di.discount_amount
        FROM discount_information di
        LEFT JOIN orders o ON di.order_id = o.id
        LEFT JOIN status s ON o.status = s.id
        LEFT JOIN discount_categories ct ON di.customer_type = ct.id
        WHERE di.customer_type > 1
        $whereBranch
        ORDER BY o.created_at DESC
    ");
} else {
    // All orders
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
            o.branch_id,
            ct.name AS customer_type_name,
            o.discount_id_number,
            o.discount_amount
        FROM orders o
        LEFT JOIN status s ON o.status = s.id
        LEFT JOIN discount_categories ct ON o.customer_type = ct.id
        WHERE 1=1
        $whereBranch
        ORDER BY o.created_at DESC
    ");
}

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

function getBranchName($branch_id, $connect2db) {
    $result = mysqli_query($connect2db, "SELECT branch_name FROM branches WHERE id = $branch_id LIMIT 1");
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['branch_name'];
    }
    return "Unknown";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sales Report | Admin</title>
<link rel="stylesheet" href="../../css/sales-report.css">
</head>
<body>

<div class="manager-header">
    <h1>Sales Report</h1>
    <div class="header-links">
        <a href="admin-dash.php">Dashboard</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="manager-container section-box">
    <h2>Orders Overview</h2>

    <!-- FILTER FORM -->
    <form method="GET" class="filter" style="display:flex; gap:10px; align-items:center; margin-bottom:10px;">
        <!-- Branch Filter -->
        <label for="branch">Filter by Branch:</label>
        <select name="branch" id="branch" onchange="this.form.submit()">
            <option value="0">All Branches</option>
            <?php while ($branch = mysqli_fetch_assoc($branchesQuery)): ?>
                <option value="<?= $branch['id'] ?>" <?= ($branchFilter == $branch['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($branch['branch_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- View Filter -->
        <label for="filter">View:</label>
        <select name="filter" id="filter" onchange="this.form.submit()">
            <option value="all" <?= ($filter=='all') ? 'selected' : '' ?>>All Orders</option>
            <option value="discount" <?= ($filter=='discount') ? 'selected' : '' ?>>Discounted Orders (PWD/SC)</option>
        </select>
    </form>

    <!-- PRINT BUTTON -->
    <button class="print-btn" onclick="window.print()">Print Report</button>

    <!-- SALES TABLE -->
    <table class="sales-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Branch</th>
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
                        <td><?= htmlspecialchars(getBranchName($row['branch_id'], $connect2db)) ?></td>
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
                    <td colspan="13" class="empty-msg">No orders found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>