<?php
session_name('manager_session'); 
session_start();
include '../../db/connect.php';

/* =============================
   LOG THE LOGOUT
============================= */
if (isset($_SESSION['user_id'])) {

    $uid      = intval($_SESSION['user_id']);
    $userName = mysqli_real_escape_string($connect2db, $_SESSION['user_name'] ?? '');
    $roleId   = intval($_SESSION['role_id'] ?? 0); // ✅ use role_id
    $branchId = intval($_SESSION['branch_id'] ?? 0);

    // Only log staff roles (by role_id check if needed)
    if ($roleId > 0) {
        mysqli_query($connect2db,
            "INSERT INTO user_logs (user_id, user_name, role_id, branch_id, action, logged_at)
             VALUES ('$uid', '$userName', '$roleId', '$branchId', 2, NOW())"
        );
    }
}

/* =============================
   DESTROY SESSION & REDIRECT
============================= */
session_unset();
session_destroy();

header("Location: login.php");
exit();
?>