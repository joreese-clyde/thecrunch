<?php
include '../../db/connect.php';
include '../../functions/auth_functions.php';

$firstError = $lastError = $emailError = $passwordError = "";
$roleError = $ageError = $mnumError = "";
$successMessage = "";
$errorMessage = "";

// Default values
$firstname = $lastname = $email = "";
$password = $confirmpassword = "";
$role_id = $age = $mobnum = "";
$branch_id = "1";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = trim($_POST["firstname"] ?? "");
    $lastname = trim($_POST["lastname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmpassword = $_POST["confirmpassword"] ?? "";
    $role_id = $_POST["role_id"] ?? "";
    $age = $_POST["age"] ?? "";
    $mobnum = $_POST["mobnum"] ?? "";
    $branch_id = $_POST["branch_id"] ?? "1";

    if (!in_array($branch_id, ["1","2"])) {
        $branch_id = "1";
    }
    $branch_id = (int)$branch_id;

    // VALIDATION
    if ($firstname == "") $firstError = "Required";
    if ($lastname == "") $lastError = "Required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $emailError = "Invalid email";
    if ($role_id == "") $roleError = "Required";
    if ($mobnum == "") {$mnumError = "Required";
    } elseif (!preg_match('/^\d+$/', $mobnum)) {
        $mnumError = "Only numbers allowed";
    } elseif (!preg_match('/^09\d{9}$/', $mobnum)) {
    $mnumError = "Must be valid PH number (09XXXXXXXXX)";
    }
    if ($age == "") $ageError = "Required";

    if ($password == "") {
        $passwordError = "Required";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $passwordError = "Must have 1 uppercase letter";
    } elseif ($password !== $confirmpassword) {
        $passwordError = "Passwords do not match";
    }

    if (
        !$firstError && !$lastError && !$emailError &&
        !$roleError && !$mnumError && !$ageError && !$passwordError
    ) {

        $registerData = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'age' => $age,
            'email' => $email,
            'password' => $password,
            'role_id' => $role_id,
            'mobnum' => $mobnum,
            'branch_id' => $branch_id
        ];

        $result = "";
        $resultClass = "";

        register($registerData, $connect2db, $result, $resultClass);

        if ($resultClass === "success") {
            $successMessage = $result;
        } else {
            $errorMessage = $result;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Account Registration</title>
<link rel="stylesheet" href="../../css/register.css">
</head>

<body>

<form method="POST">
  <h1>Account Registration</h1>

  <!-- ALERTS -->
  <?php if ($successMessage != ""): ?>
    <div class="alert alert-success">
      <?php echo $successMessage; ?>
    </div>
  <?php endif; ?>

  <?php if ($errorMessage != ""): ?>
    <div class="alert alert-error">
      <?php echo $errorMessage; ?>
    </div>
  <?php endif; ?>

  <div class="formgroup">
    <div class="formcontrol">
      <label>First Name</label>
      <input type="text" name="firstname" placeholder="Enter first name" value="<?php echo $firstname; ?>">
      <small><?php echo $firstError; ?></small>
    </div>

    <div class="formcontrol">
      <label>Last Name</label>
      <input type="text" name="lastname" placeholder="Enter last name" value="<?php echo $lastname; ?>">
      <small><?php echo $lastError; ?></small>
    </div>
  </div>

  <div class="formgroup">
    <div class="formcontrol">
      <label>Age</label>
      <input type="number" name="age" placeholder="Enter age (18+)" value="<?php echo $age; ?>" min="18">
      <small><?php echo $ageError; ?></small>
    </div>

    <div class="formcontrol">
      <label>Role</label>
      <select name="role_id">
        <option value="">-- Select --</option>
        <option value="1" <?php if($role_id=="1") echo "selected"; ?>>Cashier</option>
        <option value="2" <?php if($role_id=="2") echo "selected"; ?>>Manager</option>
        <option value="4" <?php if($role_id=="4") echo "selected"; ?>>Kitchen</option>
      </select>
      <small><?php echo $roleError; ?></small>
    </div>
  </div>

  <div class="formgroup single">
    <div class="formcontrol">
      <label>Email</label>
      <input type="email" name="email" placeholder="Enter a valid email" value="<?php echo $email; ?>">
      <small><?php echo $emailError; ?></small>
    </div>
  </div>

  <div class="formgroup">
    <div class="formcontrol">
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter password">
      <small><?php echo $passwordError; ?></small>
    </div>

    <div class="formcontrol">
      <label>Confirm Password</label>
      <input type="password" name="confirmpassword" placeholder="Confirm password">
    </div>
  </div>

  <div class="formgroup single">
    <div class="formcontrol">
      <label>Mobile Number</label>
      <input type="text" name="mobnum" placeholder="Enter mobile number" value="<?php echo $mobnum; ?>">
      <small><?php echo $mnumError; ?></small>
    </div>
  </div>

  <div class="formgroup single">
    <div class="formcontrol">
      <label>Branch</label>
      <select name="branch_id">
        <option value="1" <?php if($branch_id=="1") echo "selected"; ?>>Quezon Ave</option>
        <option value="2" <?php if($branch_id=="2") echo "selected"; ?>>Gaisano</option>
      </select>
    </div>
  </div>

  <button type="submit">Register</button>
  <div class="formgroup single">
    <a href="../admin/admin-dash.php" class="back-link">Back to Admin</a>
  </div>
</form>

<!-- AUTO HIDE ALERT -->
<script>
setTimeout(() => {
  let alerts = document.querySelectorAll('.alert');
  alerts.forEach(a => a.style.display = 'none');
}, 3000);
</script>

</body>
</html>