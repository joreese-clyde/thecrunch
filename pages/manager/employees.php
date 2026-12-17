<?php
session_name('manager_session');
session_start();
include '../../db/connect.php';

/* =============================
   AUTH CHECK — MANAGER ONLY
============================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get manager info
$check = mysqli_query($connect2db,
    "SELECT role_id, branch_id FROM accounts WHERE id = '$user_id'"
);
$user = mysqli_fetch_assoc($check);

// Role 2 = Manager
if ($user['role_id'] != 2) {
    echo "<h3 style='color:red;'>Access Denied!</h3>";
    exit();
}

/* =============================
   FETCH EMPLOYEES IN MANAGER'S BRANCH
   HIDE ADMIN IN BRANCH 1
============================= */
$branch_id = intval($user['branch_id']);

$employees = mysqli_query($connect2db, "
    SELECT a.id, a.firstname, a.lastname, a.email, a.role_id, b.branch_name, a.mobnum
    FROM accounts a
    LEFT JOIN branches b ON a.branch_id = b.id
    WHERE a.branch_id = '$branch_id'
      AND NOT (a.role_id = 3 AND a.branch_id = 1)
    ORDER BY a.role_id ASC, a.firstname ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../../css/manage-dash.css">
<title>Manage Employees</title>
</head>
<body>

<div class="manage-header">
    <h1>Manage Employees</h1>
    <div class="header-links">
        <a href="manager.php">Dashboard</a>
        <a href="user-log.php">User Logs</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Employees in Your Branch</h2>

    <table border="1" cellspacing="0" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Role</th>
            <th>Branch</th>
        </tr>

        <?php if (mysqli_num_rows($employees) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($employees)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['firstname']); ?></td>
                    <td><?php echo htmlspecialchars($row['lastname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['mobnum']); ?></td>
                    <td>
                        <?php
                            switch($row['role_id']){
                                case 1: echo "Cashier"; break;
                                case 2: echo "Manager"; break;
                                case 3: echo "Admin"; break;
                                case 4: echo "Kitchen"; break;
                                default: echo "Unknown";
                            }
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['branch_name']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align:center;">No employees found in your branch.</td>
            </tr>
        <?php endif; ?>

    </table>

</div>

</body>
</html>