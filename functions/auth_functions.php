<?php
function register($data, $connect2db, &$result, &$resultClass)
{
    $stmt = $connect2db->prepare(
        "SELECT id FROM accounts WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $data["email"]);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $resultClass = "error";
        $result = "Email already registered.";
        return;
    }
    $stmt->close();

    $hashedPassword = password_hash($data["password"], PASSWORD_DEFAULT);

    $stmt = $connect2db->prepare(
        "INSERT INTO accounts (firstname, lastname, email, password, role_id, age, mobnum, branch_id, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
    );
    $stmt->bind_param(
        "ssssisis",
        $data["firstname"],
        $data["lastname"],
        $data["email"],
        $hashedPassword,
        $data["role_id"],
        $data["age"],
        $data["mobnum"],
        $data["branch_id"]
    );

    if ($stmt->execute()) {
        $resultClass = "success";
        $result = "Registered Successfully";
    } else {
        $resultClass = "error";
        $result = "Registration failed: " . $stmt->error;
    }
    $stmt->close();
}

/* =============================
   LOGIN — stores user_id AND role in session
============================= */
function login($data, $connect2db, &$result, &$resultClass)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($data["email"]) || !isset($data["password"])) {
        $resultClass = "error";
        $result = "Please fill in all fields.";
        return;
    }

    $email    = mysqli_real_escape_string($connect2db, trim($data["email"]));
    $password = $data["password"];

    $sql = "SELECT a.id, a.password, a.firstname, a.lastname, a.branch_id, r.role_name
            FROM accounts a
            JOIN roles r ON a.role_id = r.id
            WHERE a.email = '$email'
            LIMIT 1";

    $query = mysqli_query($connect2db, $sql);

    if (!$query || mysqli_num_rows($query) === 0) {
        $resultClass = "error";
        $result = "Account not found";
        return;
    }

    $row = mysqli_fetch_assoc($query);

    if (!password_verify($password, $row['password'])) {
        $resultClass = "error";
        $result = "Invalid password";
        return;
    }

    // Store session data
    $_SESSION['user_id']   = $row['id'];
    $_SESSION['user_role']  = $row['role_name'];
    $_SESSION['user_name']  = $row['firstname'] . ' ' . $row['lastname'];
    $_SESSION['branch_id'] = $row['branch_id']; 
    $resultClass = "success";
    $result = "Login successful";
}

/* =============================
   GET ROLE REDIRECT — returns the correct
   dashboard URL based on the user's role
============================= */
function getRoleRedirect($role)
{
    switch ($role) {
        case 'cashier':  return '../cashier/cashier-dash.php';
        case 'admin':    return '../admin/admin-dash.php';
        case 'manager':  return '../manager/manager.php';
        case 'kitchen':  return '../kitchen/kitchen.php';
        default:         return '../menu.php';
    }
}

/* =============================
   CHECK FORGOT PASSWORD
============================= */
function checkForgotPassword($postData, $connect2db, &$result, &$resultClass)
{
    $email = trim($postData['email'] ?? '');

    if (empty($email)) {
        $resultClass = "error";
        $result = "Email is required.";
        return;
    }

    if (!$connect2db) {
        $resultClass = "error";
        $result = "Database connection failed.";
        return;
    }

    $safeEmail = mysqli_real_escape_string($connect2db, $email);
    $sql   = "SELECT id FROM accounts WHERE email = '$safeEmail' LIMIT 1";
    $query = mysqli_query($connect2db, $sql);

    if ($query && mysqli_num_rows($query) > 0) {
        $resultClass = "success";
        $result = "Reset link sent to your email!";
    } else {
        $resultClass = "error";
        $result = "Email not found.";
    }
}

/* =============================
   GET MENU ITEMS
============================= */
function getMenu($connect2db, &$menuItems, &$resultClass)
{
    if (!$connect2db) {
        $resultClass = "error";
        $menuItems = [];
        return;
    }

    $sql   = "SELECT * FROM menu_items ORDER BY category, name ASC";
    $query = mysqli_query($connect2db, $sql);

    if ($query) {
        $menuItems = [];
        while ($row = mysqli_fetch_assoc($query)) {
            $menuItems[] = $row;
        }
        $resultClass = "success";
    } else {
        $resultClass = "error";
        $menuItems = [];
    }
}

/* =============================
   GET USER BY ID
============================= */
function getUserById($userId, $connect2db)
{
    if (!$connect2db) {
        return null;
    }

    $userId = intval($userId);

    $sql   = "SELECT a.id, a.firstname, a.lastname, a.email, r.role_name, a.age, a.mobnum FROM accounts a JOIN roles r ON a.role_id = r.id WHERE a.id = '$userId' LIMIT 1";
    $query = mysqli_query($connect2db, $sql);

    if (!$query || mysqli_num_rows($query) === 0) {
        return null;
    }

    return mysqli_fetch_assoc($query);
}

/* =============================
   SAVE ORDER — matches current
   orders + cart schema
============================= */
function saveOrder($orderData, $connect2db)
{
    $userId        = intval($orderData['user_id'] ?? $_SESSION['user_id']);
    $totalAmount   = floatval($orderData['total_amount'] ?? 0);
    $paymentMethod = mysqli_real_escape_string($connect2db, $orderData['payment_method'] ?? 'cash');

    $sql = "INSERT INTO orders (user_id, total_amount, payment_method, status, created_at)
            VALUES ('$userId', '$totalAmount', '$paymentMethod', 'pending', NOW())";

    if (!mysqli_query($connect2db, $sql)) {
        return false;
    }

    $orderId = mysqli_insert_id($connect2db);

    if (!empty($orderData['items'])) {
        foreach ($orderData['items'] as $item) {
            $menuItemId = intval($item['menu_item_id'] ?? 0);
            $itemName   = mysqli_real_escape_string($connect2db, $item['item_name']);
            $quantity   = intval($item['quantity']);
            $price      = floatval($item['price']);
            $subtotal   = $price * $quantity;

            $itemSql = "INSERT INTO cart (order_id, menu_item_id, item_name, quantity, price, subtotal)
                        VALUES ('$orderId', '$menuItemId', '$itemName', '$quantity', '$price', '$subtotal')";

            if (!mysqli_query($connect2db, $itemSql)) {
                return false;
            }
        }
    }

    return $orderId;
}
    

// ============================
// MARK: Verify User For Password Reset
// ============================
function verifyUserForReset($connect2db, string $firstname, string $lastname, string $email): bool {
    $stmt = $connect2db->prepare(
        "SELECT id FROM users WHERE firstname = ? AND lastname = ? AND email = ? LIMIT 1"
    );
    if (!$stmt) return false;

    $stmt->bind_param("sss", $firstname, $lastname, $email);
    $stmt->execute();
    $stmt->store_result();

    $found = $stmt->num_rows > 0;
    $stmt->close();

    return $found;
}

// ============================
// MARK: Update User Password
// ============================
function updateUserPassword($connect2db, string $firstname, string $lastname, string $email, string $newPassword): bool {
    $hashed = password_hash($newPassword, PASSWORD_BCRYPT);

    $stmt = $connect2db->prepare(
        "UPDATE accounts SET password = ? WHERE firstname = ? AND lastname = ? AND email = ? LIMIT 1"
    );
    if (!$stmt) return false;

    $stmt->bind_param("ssss", $hashed, $firstname, $lastname, $email);
    $stmt->execute();

    $affected = $stmt->affected_rows;
    $stmt->close();

    return $affected > 0;
}
