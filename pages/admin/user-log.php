<?php
session_name('admin_session');
session_start();
include '../../db/connect.php';

/* =============================
   REMOVE LOGIN CHECK
============================= */
// session_start(); // optional now, unless you still need session for some reason
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit();
// }

// $role = $_SESSION['user_role'] ?? '';
// if ($role !== 'admin') {
//     echo "<h3 style='color:red;text-align:center;'>Access Denied</h3>";
//     exit();
// }

/* =============================
   SEARCH FILTERS
============================= */
$search_date   = $_GET['search_date'] ?? '';
$search_user   = $_GET['search_user'] ?? '';
$search_branch = $_GET['branch_id'] ?? '';

$where = "WHERE 1=1";

if ($search_date !== '') {
    $safeDate = mysqli_real_escape_string($connect2db, $search_date);
    $where .= " AND DATE(ul.logged_at) = '$safeDate'";
}

if ($search_user !== '') {
    $safeUser = mysqli_real_escape_string($connect2db, $search_user);
    $where .= " AND ul.user_name LIKE '%$safeUser%'";
}

if ($search_branch !== '' && is_numeric($search_branch)) {
    $where .= " AND ul.branch_id = '$search_branch'";
}

/* =============================
   FETCH LOGS
============================= */
$query = "
SELECT ul.*, r.role_name, b.branch_name
FROM user_logs ul
LEFT JOIN roles r ON ul.role_id = r.id
LEFT JOIN branches b ON ul.branch_id = b.id
$where
ORDER BY ul.logged_at DESC
LIMIT 100
";
$result = mysqli_query($connect2db, $query);

/* =============================
   FETCH ALL BRANCHES
============================= */
$branchesQuery = mysqli_query($connect2db, "SELECT id, branch_name FROM branches ORDER BY branch_name ASC");
$branches = [];
while ($b = mysqli_fetch_assoc($branchesQuery)) {
    $branches[] = $b;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Logs | The Crunch</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/manager.css">
</head>
<body>

<!-- ============================
     HEADER
============================= -->
<div class="manager-header">
    <h1>User Logs</h1>
    <div class="header-links">
        <a href="admin-dash.php">Dashboard</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="manager-container">

<!-- ============================
     SEARCH & FILTER
============================= -->
<div class="section-box">
    <h2>Filter Logs</h2>
    <form method="GET" class="search-form">
        <div class="search-fields">
            <div class="field">
                <label>Date</label>
                <input type="date" name="search_date" value="<?= htmlspecialchars($search_date); ?>">
            </div>
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="search_user" placeholder="Enter fullname" value="<?= htmlspecialchars($search_user); ?>">
            </div>
            <div class="field">
                <label>Branch</label>
                <select name="branch_id">
                    <option value="">All Branches</option>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= $b['id']; ?>" <?= $search_branch == $b['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($b['branch_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="search-actions">
            <button type="submit" class="btn-search">Search</button>
            <a href="user_logs.php" class="btn-reset">Reset</a>
        </div>
    </form>
</div>

<!-- ============================
     LOG CARDS
============================= -->
<div class="section-box">
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <?php
            // Badge style for login/logout/other
            $badgeClass = "status-badge";
            $actionText = "Unknown";
            if ($row['action'] == 1) { $badgeClass .= " status-pending"; $actionText = "Login"; }
            elseif ($row['action'] == 2) { $badgeClass .= " status-completed"; $actionText = "Logout"; }
            else { $badgeClass .= " status-in_kitchen"; $actionText = "Action"; }

            // Branch Name fallback
            $branchName = $row['branch_name'] ?? '-';
            ?>
            <div class="order-card">
                <div class="order-head">
                    <div class="order-id-block">
                        <strong><?= htmlspecialchars($row['user_name']); ?></strong>
                        <span class="<?= $badgeClass; ?>"><?= $actionText; ?></span>
                    </div>
                    <span class="order-datetime"><?= date('M d, Y — h:i A', strtotime($row['logged_at'])); ?></span>
                </div>

                <div class="order-info-grid">
                    <div class="info-item">
                        <span class="info-label">User ID</span>
                        <span class="info-value"><?= $row['user_id']; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Role</span>
                        <span class="info-value"><?= htmlspecialchars($row['role_name']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Branch</span>
                        <span class="info-value"><?= htmlspecialchars($branchName); ?></span>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="empty-msg">No logs found for the selected filters.</p>
    <?php endif; ?>
</div>

</div>
</body>
</html>