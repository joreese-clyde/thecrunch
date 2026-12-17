<?php
session_name('cashier_session');
session_start();
include '../../db/connect.php';
/* ================================
   VARIABLES
================================ */
$emailError = "";
$passwordError = "";
$email = "";
$password = "";

/* ================================
   CASHIER-ONLY REDIRECT
================================ */
$cashierPage = '../cashier/cashier-dash.php';

/* ================================
   USER LOG FUNCTION
================================ */
function logUser($connect2db, $uid, $userName, $roleId, $branchId, $action = 1) {
    $userNameSafe = mysqli_real_escape_string($connect2db, $userName);
    $uid = intval($uid);
    $roleId = intval($roleId);
    $branchId = intval($branchId);

    mysqli_query($connect2db, "
        INSERT INTO user_logs (user_id, user_name, role_id, branch_id, action, logged_at)
        VALUES ('$uid', '$userNameSafe', '$roleId', '$branchId', '$action', NOW())
    ");
}

/* ================================
   LOGIN PROCESS
================================ */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($email == "") $emailError = "Email is required.";
    if ($password == "") $passwordError = "Password is required.";

    if ($emailError === "" && $passwordError === "") {

        $emailSafe = mysqli_real_escape_string($connect2db, $email);

        $query = "
            SELECT accounts.*, roles.role_name 
            FROM accounts
            JOIN roles ON accounts.role_id = roles.id
            WHERE accounts.email = '$emailSafe'
            LIMIT 1
        ";

        $result = mysqli_query($connect2db, $query);

        if ($result && mysqli_num_rows($result) === 1) {

            $row = mysqli_fetch_assoc($result);

            //Cashier-only check
            if (strtolower($row['role_name']) !== 'cashier') {
                $passwordError = "Access denied. Cashier only.";
            } elseif (password_verify($password, $row['password'])) {

                // Set session
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['firstname'] . ' ' . $row['lastname'];
                $_SESSION['role_id']   = $row['role_id'];
                $_SESSION['user_role'] = $row['role_name'];
                $_SESSION['branch_id'] = $row['branch_id'];

                // Log the successful login
                logUser(
                    $connect2db,
                    $_SESSION['user_id'],
                    $_SESSION['user_name'],
                    $_SESSION['role_id'],
                    $_SESSION['branch_id'],
                    1
                );

                // Redirect to cashier page
                header("Location: $cashierPage");
                exit();

            } else {
                $passwordError = "Wrong email or password.";
            }

        } else {
            $passwordError = "Wrong email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cashier Login | The Crunch</title>
  <link rel="stylesheet" href="../../css/login.css">
</head>

<body>

<nav class="navbar">
  <span class="navbar-brand">
    <img src="../../assets/navpic.jpg" alt="The Crunch">
    Login Dashboard
  </span>
</nav>

<div class="login-section">
  <div class="login-card">

    <img src="../../assets/thecrunch.jpg" class="login-logo" alt="The Crunch">

      <h1>Cashier Staff Login</h1>

    <?php if ($passwordError != ""): ?>
      <div class="alert alert-error">
        <?php echo $passwordError; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="formcontrol">
        <label>Email</label>
        <input type="email" placeholder="Enter registered email" name="email" required value="<?php echo htmlspecialchars($email); ?>">
      </div>

      <div class="formcontrol">
        <label>Password</label>
        <input type="password" placeholder="Enter password" name="password" required>
      </div>

      <button type="submit" onclick="return confirm('Are you sure you want to login?');">
        Login
      </button>

      <p>Forgot password? <a href="forgot-password.php">Click here</a></p>
    </form>

  </div>
</div>

</body>
</html>