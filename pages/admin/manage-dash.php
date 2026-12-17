<?php
session_name('admin_session');
session_start();
include '../../db/connect.php';

/* =============================
   AUTH CHECK — ADMIN ONLY
============================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if admin
$check = mysqli_query($connect2db,
    "SELECT role_id FROM accounts WHERE id = '$user_id'"
);
$user = mysqli_fetch_assoc($check);

if ($user['role_id'] != 3) {
    echo "Access Denied!";
    exit();
}

/* =============================
   DELETE ACCOUNT
============================= */
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);

    if ($delete_id == $user_id) {
        echo "<script>alert('You cannot delete your own account!');</script>";
    } else {
        mysqli_query($connect2db, "DELETE FROM accounts WHERE id = $delete_id");
        echo "<script>alert('Account deleted successfully'); window.location='manage-dash.php';</script>";
    }
}

/* =============================
   UPDATE ACCOUNT
============================= */
if (isset($_POST['update'])) {

    $id = intval($_POST['id']);

    $firstname = mysqli_real_escape_string($connect2db, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($connect2db, $_POST['lastname']);
    $age       = intval($_POST['age']);
    $email     = mysqli_real_escape_string($connect2db, $_POST['email']);
    $role_id   = intval($_POST['role_id']);
    $branch_id = intval($_POST['branch_id']);
    $mobnum    = mysqli_real_escape_string($connect2db, $_POST['mobnum']);

    mysqli_query($connect2db, "
        UPDATE accounts SET
            firstname='$firstname',
            lastname='$lastname',
            age='$age',
            email='$email',
            role_id='$role_id',
            branch_id='$branch_id',
            mobnum='$mobnum'
        WHERE id='$id'
    ");

    echo "<script>alert('Account updated successfully'); window.location='manage-dash.php';</script>";
}

/* =============================
   FETCH USERS
============================= */
$accounts = mysqli_query($connect2db, "
    SELECT a.*, b.branch_name
    FROM accounts a
    LEFT JOIN branches b ON a.branch_id = b.id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Accounts</title>

<!-- CSS -->
<link rel="stylesheet" href="../../css/manage-dash.css">

</head>
<body>

<div class="manage-header">
    <h1>Manage Accounts</h1>
    <div class="header-links">
        <a href="admin-dash.php">Dashboard</a>
        <a href="register.php">Register an Account</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>
<div class="container">

    <h2>Manage Accounts</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>First</th>
            <th>Last</th>
            <th>Age</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Role</th>
            <th>Branch</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($accounts)) { ?>
        <tr>
        <form method="POST">

            <td><?php echo $row['id']; ?></td>

            <td>
                <input type="text" name="firstname"
                value="<?php echo htmlspecialchars($row['firstname'] ?? ''); ?>">
            </td>

            <td>
                <input type="text" name="lastname"
                value="<?php echo htmlspecialchars($row['lastname'] ?? ''); ?>">
            </td>

            <td>
                <input type="number" name="age"
                value="<?php echo htmlspecialchars($row['age'] ?? ''); ?>">
            </td>

            <td>
                <input type="email" name="email"
                value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>">
            </td>

            <td>
                <input type="text" name="mobnum"
                value="<?php echo htmlspecialchars($row['mobnum'] ?? ''); ?>">
            </td>

            <td>
                <select name="role_id">
                    <option value="1" <?php if($row['role_id']==1) echo "selected"; ?>>Cashier</option>
                    <option value="2" <?php if($row['role_id']==2) echo "selected"; ?>>Manager</option>
                    <option value="3" <?php if($row['role_id']==3) echo "selected"; ?>>Admin</option>
                    <option value="4" <?php if($row['role_id']==4) echo "selected"; ?>>Kitchen</option>
                </select>
            </td>

            <td>
                <select name="branch_id">
                    <option value="1" <?php if($row['branch_id']==1) echo "selected"; ?>>Quezon Ave</option>
                    <option value="2" <?php if($row['branch_id']==2) echo "selected"; ?>>Gaisano</option>
                </select>
            </td>

            <td>
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <button type="submit" name="update" class="btn-save">
                    Save
                </button>

                <a href="?delete=<?php echo $row['id']; ?>"
                   class="btn-delete"
                   onclick="return confirm('Delete this account?')">
                   Delete
                </a>
            </td>

        </form>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>