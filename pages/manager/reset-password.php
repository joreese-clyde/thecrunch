<?php
session_name('manager_session');
session_start();
include '../../db/connect.php';


// ============================
// MARK: Guard — must be verified first
// ============================
if (empty($_SESSION['reset_verified']) || $_SESSION['reset_verified'] !== true) {
    header("Location: forgot-password.php");
    exit;
}

// ============================
// MARK: Error Variables
// ============================
$passwordError  = "";
$confirmError   = "";
$generalError   = "";
$successMessage = "";

// ============================
// MARK: Default Values
// ============================
$password        = "";
$confirmpassword = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ============================
    // MARK: Get POST Values
    // ============================
    $password        = $_POST["password"] ?? "";
    $confirmpassword = $_POST["confirmpassword"] ?? "";

    // ============================
    // MARK: Validations (same style as register.php)
    // ============================
    if ($password == "") {
        $passwordError = "Password is required.";
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters.";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $passwordError = "Password must contain at least one uppercase letter.";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $passwordError = "Password must contain at least one number.";
    }

    if ($password !== $confirmpassword) {
        $confirmError = "Passwords do not match.";
    }

    // ============================
    // MARK: If No Errors — Update Password
    // ============================
    if ($passwordError == "" && $confirmError == "") {

        $firstname = $_SESSION['reset_firstname'];
        $email     = $_SESSION['reset_email'];
        $role_id   = $_SESSION['reset_role_id'];

        // 🔐 HASH PASSWORD (IMPORTANT)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // ============================
        // MARK: Update Query
        // ⚠️ CHANGE TABLE NAME if needed
        // ============================
        $stmt = mysqli_prepare($connect2db,
            "UPDATE accounts SET password=? WHERE firstname=? AND email=? AND role_id=?"
        );

        mysqli_stmt_bind_param($stmt, "sssi", $hashedPassword, $firstname, $email, $role_id);

        if (mysqli_stmt_execute($stmt)) {

            // ============================
            // MARK: Clear session
            // ============================
            unset(
                $_SESSION['reset_verified'],
                $_SESSION['reset_firstname'],
                $_SESSION['reset_email'],
                $_SESSION['reset_role_id']
            );

            $successMessage = "Password updated successfully! You can now log in.";

        } else {
            $generalError = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password | The Crunch</title>
<link rel="stylesheet" href="../../css/forgot-password.css">
</head>
<body>

<nav class="dashboard-navbar">
    <div class="nav-logo">The Crunch</div>
    <ul class="nav-links">
        <li><a href="login.php">Back to Login</a></li>
    </ul>
</nav>

<div class="auth-container">
    <div class="auth-card">

        <!-- Step Indicator -->
        <div class="steps" style="margin-bottom: 18px;">
            <div class="step done">
                <span class="step-num">1</span>
                <span class="step-label">Verify Identity</span>
            </div>
            <div class="step-line filled"></div>
            <div class="step active">
                <span class="step-num">2</span>
                <span class="step-label">New Password</span>
            </div>
        </div>

        <?php if ($successMessage != ""): ?>
            <!-- SUCCESS -->
            <div class="success-state">
                <h2>Password Updated!</h2>
                <p><?php echo $successMessage; ?></p>
                <a href="login.php" class="btn-primary">Go to Login</a>
            </div>
        <?php else: ?>

            <h2>Set New Password</h2>
            <p>Create a strong password for your account.</p>

            <!-- ERROR -->
            <?php if ($generalError != ""): ?>
                <div class="alert alert-error">
                    <?php echo $generalError; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="input-group">
                    <label>New Password</label>
                    <input type="password" placeholder="Enter new password" name="password">
                    <small><?php echo $passwordError; ?></small>
                </div>

                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" placeholder="Confirm new password" name="confirmpassword">
                    <small><?php echo $confirmError; ?></small>
                </div>

                <button type="submit" class="btn-primary">
                    Update Password
                </button>

            </form>

        <?php endif; ?>

        <div class="auth-footer">
            <a href="forgot-password.php">Back to Verification</a>
        </div>

    </div>
</div>

</body>
</html>