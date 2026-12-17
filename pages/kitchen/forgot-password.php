<?php
session_name('kitchen_session');
session_start();
include '../../db/connect.php';
// ============================
// MARK: Error Variables
// ============================
$firstError = "";
$emailError = "";
$roleError = "";
$errorMessage = "";

// ============================
// MARK: Default Values
// ============================
$firstname = "";
$email = "";
$role_id = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ============================
    // MARK: Get POST Values
    // ============================
    $firstname = $_POST["firstname"] ?? "";
    $email = $_POST["email"] ?? "";
    $role_id = $_POST["role_id"] ?? "";

    // ============================
    // MARK: Validations (same style as register.php)
    // ============================
    if ($firstname == "") $firstError = "First name is required.";

    if ($email == "") {
        $emailError = "Email is required.";
    } elseif (strpos($email, '@') === false || strpos($email, '.') === false) {
        $emailError = "Email must contain @ and . (e.g. user@example.com).";
    }

    if ($role_id == "") $roleError = "Role is required.";

    // ============================
    // MARK: If No Errors
    // ============================
    if ($firstError == "" && $emailError == "" && $roleError == "") {

        // ============================
        // MARK: Check if user exists
        // ============================
        $stmt = mysqli_prepare($connect2db,
            "SELECT id FROM accounts WHERE firstname=? AND email=? AND role_id=?"
        );

        mysqli_stmt_bind_param($stmt, "ssi", $firstname, $email, $role_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            // ============================
            // MARK: Store session for reset
            // ============================
            $_SESSION['reset_verified'] = true;
            $_SESSION['reset_firstname'] = $firstname;
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_role_id'] = $role_id;

            // Redirect to reset page
            header("Location: reset-password.php");
            exit;

        } else {
            $errorMessage = "User not found or incorrect details.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | The Crunch</title>
<link rel="stylesheet" href="../../css/forgot-password.css">
</head>
<body>

<nav class="dashboard-navbar">
    <div class="nav-logo">The Crunch</div>
    <ul class="nav-links">
    </ul>
</nav>

<div class="auth-container">
    <div class="auth-card">

        <!-- Step Indicator -->
        <div class="steps" style="margin-bottom: 18px;">
            <div class="step active">
                <span class="step-num">1</span>
                <span class="step-label">Verify Identity</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <span class="step-num">2</span>
                <span class="step-label">New Password</span>
            </div>
        </div>

        <h2>Verify Your Account</h2>
        <p>Enter your details to continue.</p>

        <!-- ERROR -->
        <?php if ($errorMessage != ""): ?>
            <div class="alert alert-error" style="margin-bottom: 12px;">
                <?php echo $errorMessage; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            
            <div class="input-group">
                <label>First Name</label>
                <input type="text" name="firstname" value="<?php echo $firstname; ?>" placeholder="Enter your first name">
                <small><?php echo $firstError; ?></small>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $email; ?>" placeholder="Enter your registered email">
                <small><?php echo $emailError; ?></small>
            </div>

            <div class="input-group">
                <label>Role</label>
                <select name="role_id">
                    <option value="">-- Select Role --</option>
                    <option value="1" <?php if($role_id=="1") echo "selected"; ?>>Cashier</option>
                    <option value="2" <?php if($role_id=="2") echo "selected"; ?>>Manager</option>
                    <option value="4" <?php if($role_id=="4") echo "selected"; ?>>Kitchen</option>
                </select>
                <small><?php echo $roleError; ?></small>
            </div>

            <button type="submit" class="btn-primary">
                Verify Account
            </button>

        </form>

        <div class="auth-footer">
            <a href="login.php">Back to Login</a>
        </div>

    </div>
</div>

</body>
</html>