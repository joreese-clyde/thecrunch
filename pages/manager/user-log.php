<?php
session_name('manager_session');
session_start();
include '../../db/connect.php';

/* auth check */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['user_role'] ?? '';
if ($role !== 'manager') {
    echo "<h3 style='color:red;text-align:center;'>Access Denied (Manager Only)</h3>";
    exit();
}

/* get branch */
$branch_id = $_SESSION['branch_id'] ?? 0;

/* filters */
$search_date = $_GET['search_date'] ?? '';
$search_user = $_GET['search_user'] ?? '';
$search_role = $_GET['role'] ?? '';

/* base query */
$where = "WHERE 1=1";

/* branch filter */
if ($branch_id > 0) {
    $where .= " AND branch_id = '$branch_id'";
}

/* hide admin */
$where .= " AND role_id != 3";

/* date filter */
if ($search_date !== '') {
    $safeDate = mysqli_real_escape_string($connect2db, $search_date);
    $where .= " AND DATE(logged_at) = '$safeDate'";
}

/* name filter */
if ($search_user !== '') {
    $safeUser = mysqli_real_escape_string($connect2db, $search_user);
    $where .= " AND user_name LIKE '%$safeUser%'";
}

/* role filter */
if ($search_role !== '' && is_numeric($search_role)) {
    $where .= " AND role_id = '$search_role'";
}

/* fetch logs */
$query = "SELECT * FROM user_logs $where ORDER BY logged_at DESC LIMIT 100";
$result = mysqli_query($connect2db, $query);

/* fetch roles */
$rolesQuery = mysqli_query($connect2db, "SELECT id, role_name FROM roles ORDER BY role_name ASC");
$roles = [];
while ($r = mysqli_fetch_assoc($rolesQuery)) {
    $roles[$r['id']] = $r['role_name'];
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

<div class="manager-header">
    <h1>User Logs</h1>
    <div class="header-links">
        <a href="manager.php">Dashboard</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="manager-container">

<!-- filters -->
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
                <label>Role</label>
                <select name="role">
                    <option value="">All Roles</option>
                    <?php foreach ($roles as $id => $name): ?>
                        <?php if (strtolower($name) === 'admin') continue; // skip admin ?>
                        <option value="<?= $id; ?>" <?= $search_role == $id ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <div class="search-actions">
            <button type="submit" class="btn-search">Search</button>
            <a href="user-log.php" class="btn-reset">Reset</a>
        </div>
    </form>
</div>

<!-- logs -->
<div class="section-box">
<?php if ($result && mysqli_num_rows($result) > 0): ?>
    
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <?php
        /* action badge */
        $badgeClass = "status-badge";
        $actionText = "Unknown";

        if ($row['action'] == 1) {
            $badgeClass .= " status-pending";
            $actionText = "Login";
        } elseif ($row['action'] == 2) {
            $badgeClass .= " status-completed";
            $actionText = "Logout";
        } else {
            $badgeClass .= " status-in_kitchen";
            $actionText = "Action";
        }

        /* role name */
        $roleName = $roles[$row['role_id']] ?? '-';
        ?>

        <div class="order-card">
            <div class="order-head">
                <div class="order-id-block">
                    <strong><?= htmlspecialchars($row['user_name']); ?></strong>
                    <span class="<?= $badgeClass; ?>"><?= $actionText; ?></span>
                </div>
                <span class="order-datetime">
                    <?= date('M d, Y — h:i A', strtotime($row['logged_at'])); ?>
                </span>
            </div>

            <div class="order-info-grid">
                <div class="info-item">
                    <span class="info-label">User ID</span>
                    <span class="info-value"><?= $row['user_id']; ?></span>
                </div>

                <div class="info-item">
                    <span class="info-label">Role</span>
                    <span class="info-value"><?= htmlspecialchars($roleName); ?></span>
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