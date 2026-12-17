<?php
session_name('cashier_session');
session_start();
include '../../db/connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch logged-in user info
$userQuery = mysqli_query($connect2db,
    "SELECT branch_id, firstname, lastname FROM accounts WHERE id='$user_id' LIMIT 1"
);
$userData = mysqli_fetch_assoc($userQuery);
$branch_id         = $userData['branch_id'] ?? 0;
$cashier_branch_id = $branch_id;
$cashierName       = trim(($userData['firstname'] ?? '') . ' ' . ($userData['lastname'] ?? ''));

$msg = "";
$computedChange = [];

function recalcDiscount($connect2db, $order_id) {
    $order = mysqli_fetch_assoc(mysqli_query($connect2db,
        "SELECT customer_type FROM orders WHERE id='$order_id' LIMIT 1"
    ));

    if (!$order || $order['customer_type'] == 1) {
        mysqli_query($connect2db, "UPDATE orders SET discount_amount = 0 WHERE id='$order_id'");
        return;
    }

    $items = mysqli_query($connect2db,
        "SELECT subtotal, sc_pwd_eligible FROM order_items WHERE order_id='$order_id'"
    );

    $discount = 0;

    while ($item = mysqli_fetch_assoc($items)) {
        if ($item['sc_pwd_eligible']) {
            $priceExVAT     = $item['subtotal'] / 1.12;  // remove VAT
            $discountPerItem = $priceExVAT * 0.20;       // 20% discount
            $discount += $discountPerItem;
        }
    }

    $discount = round($discount, 2);

    mysqli_query($connect2db,
        "UPDATE orders SET discount_amount='$discount' WHERE id='$order_id'"
    );
}

/* ==========================
   HANDLE FORM SUBMISSIONS
========================== */

// Add Menu Item
if (isset($_POST['add_to_order'])) {
    $order_id     = intval($_POST['order_id']);
    $menu_item_id = intval($_POST['menu_item_id']);
    $quantity     = max(1, intval($_POST['add_qty'] ?? 1));
    $sauce_ids    = $_POST['sauce_id'] ?? [];
    if (!is_array($sauce_ids)) $sauce_ids = [$sauce_ids];

    $menuItemQuery = mysqli_query($connect2db,
        "SELECT item_name, price FROM menu_items WHERE id='$menu_item_id' LIMIT 1"
    );
    $menuItem = mysqli_fetch_assoc($menuItemQuery);

    if ($menuItem) {
        $item_name = mysqli_real_escape_string($connect2db, $menuItem['item_name']);
        $price     = floatval($menuItem['price']);
        $subtotal  = $price * $quantity;

        $insertItemSQL = "
            INSERT INTO order_items (order_id, menu_item_id, item_name, quantity, price, subtotal)
            VALUES ('$order_id', '$menu_item_id', '$item_name', '$quantity', '$price', '$subtotal')
        ";
        if (mysqli_query($connect2db, $insertItemSQL)) {
            $order_item_id = mysqli_insert_id($connect2db);
            foreach ($sauce_ids as $sid) {
                $sid = intval($sid);
                if ($sid > 0) {
                    mysqli_query($connect2db,
                        "INSERT INTO order_item_sauces (order_item_id, sauce_id) VALUES ('$order_item_id', '$sid')"
                    );
                }
            }
            $msg = "Item added to order successfully!";
        } else {
            $msg = "Failed to add item: " . mysqli_error($connect2db);
        }
    } else {
        $msg = "Menu item not found!";
    }
}

// Update Quantity
if (isset($_POST['update_item'])) {
    $item_id = intval($_POST['item_id']);
    $newQty  = max(1, intval($_POST['new_qty'] ?? 1));
    $item = mysqli_fetch_assoc(mysqli_query($connect2db,
        "SELECT price FROM order_items WHERE id='$item_id'"
    ));
    if ($item) {
        $subtotal = $item['price'] * $newQty;
        mysqli_query($connect2db,
            "UPDATE order_items SET quantity='$newQty', subtotal='$subtotal' WHERE id='$item_id'"
        );
        $msg = "Quantity updated successfully!";
    }
}

// Remove Item
if (isset($_POST['remove_item'])) {
    $item_id = intval($_POST['item_id']);
    mysqli_query($connect2db, "DELETE FROM order_items WHERE id='$item_id'");
    $msg = "Item removed from order.";
}

// Compute Change
if (isset($_POST['compute_change'])) {
    $order_id   = intval($_POST['order_id']);
    $amountPaid = floatval($_POST['amount_paid'] ?? 0);

    if ($order_id > 0) {
        $orderRow = mysqli_fetch_assoc(mysqli_query($connect2db,
            "SELECT discount_amount FROM orders WHERE id='$order_id' AND branch_id='$cashier_branch_id' LIMIT 1"
        ));
        $cartRow = mysqli_fetch_assoc(mysqli_query($connect2db,
            "SELECT COALESCE(SUM(subtotal),0) AS cart_total FROM order_items WHERE order_id='$order_id'"
        ));
        if ($orderRow && $cartRow) {
            $gross  = floatval($cartRow['cart_total']);
            $disc   = floatval($orderRow['discount_amount'] ?? 0);
            $items2 = mysqli_query($connect2db,
                "SELECT subtotal, sc_pwd_eligible FROM order_items WHERE order_id='$order_id'"
            );

            $due = 0;

            while ($it = mysqli_fetch_assoc($items2)) {
                if ($orderRow['discount_amount'] > 0 && $it['sc_pwd_eligible']) {
                    $vatExempt = $it['subtotal'] / 1.12;
                    $due += $vatExempt * 0.80;
                } else {
                    $due += $it['subtotal'];
                }
            }

            $due = round($due, 2);
            $change = $amountPaid - $due;
            $computedChange[$order_id] = max($change, 0);
            if ($change < 0) $msg = "Insufficient payment!";
        }
    }
}

// Update Payment Method and Reference Number
if (isset($_POST['update_payment_method'])) {
    $order_id       = intval($_POST['order_id']);
    $payment_method = intval($_POST['payment_method']);
    $refNumber      = trim($_POST['reference_number'] ?? '');
    $refNumber      = mysqli_real_escape_string($connect2db, $refNumber);

    if ($payment_method == 2 && $refNumber == '') {
        $msg = "Reference number is required for GCash.";
    } else {
        $refSQL = $refNumber !== '' ? "'$refNumber'" : "NULL";
        mysqli_query($connect2db, "
            UPDATE orders
            SET payment_method = '$payment_method',
                reference_number = $refSQL
            WHERE id='$order_id' AND branch_id='$cashier_branch_id'
        ");
        $msg = "Payment method and reference number updated!";
    }
}

// Pass to Kitchen - Simplified (FIXED VERSION)
if (isset($_POST['pass_to_kitchen'])) {

    $order_id      = intval($_POST['order_id']);
    $beeper_number = mysqli_real_escape_string($connect2db, trim($_POST['beeper_number'] ?? ''));
    $convenience   = intval($_POST['convenience'] ?? 1);

    // Optional concerns
    $concerns = (isset($_POST['concerns']) && trim($_POST['concerns']) !== '')
        ? "'" . mysqli_real_escape_string($connect2db, trim($_POST['concerns'])) . "'"
        : "NULL";

    $amount_paid = floatval($_POST['amount_paid'] ?? 0);

    // Get ID from form (ONLY source, do not overwrite later)
    $discount_id_number = trim($_POST['discount_id_number'] ?? '');

    // Get customer type from DB
    $orderCheck = mysqli_fetch_assoc(mysqli_query($connect2db, "
        SELECT customer_type 
        FROM orders 
        WHERE id='$order_id' 
        LIMIT 1
    "));

    $custTypeCheck = intval($orderCheck['customer_type'] ?? 1);

    /* ==========================
       VALIDATION
    ========================== */

    // Require ID for SC/PWD
    if (($custTypeCheck == 2 || $custTypeCheck == 3) && $discount_id_number === '') {
        $msg = "Discount ID number is required for Senior Citizen/PWD customers!";

    // Require beeper
    } elseif ($order_id <= 0 || $beeper_number === '') {
        $msg = "Beeper number is required!";

    } else {

        // Fetch full order info
        $orderRow = mysqli_fetch_assoc(mysqli_query($connect2db, "
            SELECT customer_type, payment_method, reference_number 
            FROM orders 
            WHERE id='$order_id' 
            LIMIT 1
        "));

        $custType        = intval($orderRow['customer_type'] ?? 1);
        $payment_method  = intval($orderRow['payment_method'] ?? 1);

        // Safe reference number
        $reference_number = !empty($orderRow['reference_number'])
            ? "'" . mysqli_real_escape_string($connect2db, $orderRow['reference_number']) . "'"
            : "NULL";

        // Calculate totals
        $items = mysqli_query($connect2db, "SELECT subtotal, sc_pwd_eligible FROM order_items WHERE order_id='$order_id'");
        $amount_due = 0;
        $discount_amount = 0;

        while ($it = mysqli_fetch_assoc($items)) {
            $subtotal = floatval($it['subtotal']);
            if (($custType == 2 || $custType == 3) && $it['sc_pwd_eligible']) {
                $vatEx = $subtotal / 1.12;
                $disc = round($vatEx * 0.20, 2);
                $amount_due += round($vatEx - $disc, 2);
                $discount_amount += $disc;
            } else {
                $amount_due += $subtotal;
            }
        }

        $amount_due = round($amount_due, 2);
        $change = round($amount_paid - $amount_due, 2);

        if ($amount_paid < $amount_due) {
            $msg = "Insufficient payment! Amount due: ₱" . number_format($amount_due, 2);
        } else {
            $cashierNameEsc = mysqli_real_escape_string($connect2db, $cashierName);
            $discount_id_number_esc = mysqli_real_escape_string($connect2db, $discount_id_number);

            // Update order - FIXED: Properly handle discount_id_number
            if (!empty($discount_id_number)) {
                $updateQuery = "
                    UPDATE orders
                    SET status = 3,
                        cashier_id = '$user_id',
                        cashier_name = '$cashierNameEsc',
                        branch_id = '$cashier_branch_id',
                        convenience = '$convenience',
                        beeper_number = '$beeper_number',
                        concerns = $concerns,
                        cashier_processed_at = NOW(),
                        amount_paid = '$amount_paid',
                        discount_id_number = '$discount_id_number_esc'
                    WHERE id='$order_id'
                ";
            } else {
                $updateQuery = "
                    UPDATE orders
                    SET status = 3,
                        cashier_id = $user_id,
                        cashier_name = '$cashierNameEsc',
                        branch_id = '$cashier_branch_id',
                        convenience = '$convenience',
                        beeper_number = '$beeper_number',
                        concerns = $concerns,
                        cashier_processed_at = NOW(),
                        amount_paid = '$amount_paid',
                        discount_id_number = NULL
                    WHERE id='$order_id'
                ";
            }
            
            mysqli_query($connect2db, $updateQuery);

            // Insert or update payment
            mysqli_query($connect2db, "
                INSERT INTO payments (order_id, payment_method, amount_due, amount_paid, change_amount, reference_number, payment_status, cashier_id)
                VALUES ('$order_id', '$payment_method', '$amount_due', '$amount_paid', '$change', $reference_number, 1, '$user_id')
                ON DUPLICATE KEY UPDATE
                    payment_method = VALUES(payment_method),
                    amount_due = VALUES(amount_due),
                    amount_paid = VALUES(amount_paid),
                    change_amount = VALUES(change_amount),
                    reference_number = VALUES(reference_number),
                    payment_status = VALUES(payment_status),
                    cashier_id = VALUES(cashier_id)
            ");

            // Insert or update discount info
            if ($custType == 2 || $custType == 3) {
                $discountCheck = mysqli_query($connect2db, "SELECT id FROM discount_information WHERE order_id='$order_id'");
                if (mysqli_num_rows($discountCheck) > 0) {
                    $discountUpdateQuery = "
                        UPDATE discount_information
                        SET customer_type = '$custType',
                            discount_id_number = " . (!empty($discount_id_number) ? "'$discount_id_number_esc'" : "NULL") . ",
                            discount_amount = '$discount_amount',
                            total_amount = '$amount_due',
                            created_at = NOW()
                        WHERE order_id = '$order_id'
                    ";
                    mysqli_query($connect2db, $discountUpdateQuery);
                } else {
                    $discountInsertQuery = "
                        INSERT INTO discount_information
                        (order_id, customer_type, discount_id_number, discount_amount, total_amount, created_at)
                        VALUES ('$order_id', '$custType', " . (!empty($discount_id_number) ? "'$discount_id_number_esc'" : "NULL") . ",
                                '$discount_amount', '$amount_due', NOW())
                    ";
                    mysqli_query($connect2db, $discountInsertQuery);
                }
            }

            $msg = "Order #$order_id passed to kitchen successfully!";
        }
    }
}
// Toggle SC/PWD Eligible
if (isset($_POST['toggle_eligible'])) {
    $item_id  = intval($_POST['item_id']);
    $eligible = intval($_POST['eligible']);
    mysqli_query($connect2db, "UPDATE order_items SET sc_pwd_eligible='$eligible' WHERE id='$item_id'");

    $row      = mysqli_fetch_assoc(mysqli_query($connect2db, "SELECT order_id FROM order_items WHERE id='$item_id'"));
    $order_id = intval($row['order_id'] ?? 0);
    if ($order_id) recalcDiscount($connect2db, $order_id);
    $msg = "Item eligibility updated!";
}

// Set Customer Type
if (isset($_POST['set_customer_type'])) {
    $order_id = intval($_POST['order_id']);
    $custType = intval($_POST['customer_type']);
    $idNumber = trim($_POST['discount_id_number'] ?? '');

    if ($custType == 1) { // Regular
        mysqli_query($connect2db, "
            UPDATE orders
            SET customer_type = 1,
                discount_id_number = NULL,
                discount_amount = 0
            WHERE id='$order_id' AND branch_id='$cashier_branch_id'
        ");
        mysqli_query($connect2db, "DELETE FROM discount_information WHERE order_id='$order_id'");
        $msg = "Customer reverted to Regular. Discount removed.";
    } else { // SC/PWD
        if ($idNumber === '') {
            $msg = "ID number required for Senior Citizen / PWD.";
        } else {
            mysqli_query($connect2db, "
                UPDATE orders
                SET customer_type = '$custType',
                    discount_id_number = '$idNumber'
                WHERE id='$order_id' AND branch_id='$cashier_branch_id'
            ");
            recalcDiscount($connect2db, $order_id);
            $msg = "Customer type applied!";
        }
    }
}

// Cancel Order
if (isset($_POST['cancel_order'])) {
    $order_id = intval($_POST['order_id']);
    if ($order_id > 0) {
        mysqli_query($connect2db, "UPDATE orders SET status=6 WHERE id='$order_id' AND branch_id='$cashier_branch_id'");
        $msg = "Order #$order_id cancelled.";
    }
}

// Update Sauces
if (isset($_POST['update_sauces'])) {
    $item_id = intval($_POST['order_item_id']);
    $new_sauces = $_POST['sauce_id'] ?? [];
    mysqli_query($connect2db, "DELETE FROM order_item_sauces WHERE order_item_id='$item_id'");
    foreach ((array)$new_sauces as $sid) {
        $sid = intval($sid);
        if ($sid > 0) {
            mysqli_query($connect2db, "INSERT INTO order_item_sauces (order_item_id, sauce_id) VALUES ('$item_id', '$sid')");
        }
    }
    $msg = "Sauces updated successfully!";
}

/* ==========================
   FETCH DATA
========================== */
// Pending orders
$pendingOrders = mysqli_query($connect2db, "
    SELECT o.*, pm.payment_method_name AS payment_method_name, a.firstname, a.lastname
    FROM orders o
    LEFT JOIN payment_method pm ON o.payment_method = pm.id
    LEFT JOIN accounts a ON o.cashier_id = a.id
    WHERE o.status=1 AND o.branch_id='$cashier_branch_id'
    ORDER BY o.created_at ASC
");

// Kitchen orders
$kitchenOrders = mysqli_query($connect2db, "
    SELECT * FROM orders
    WHERE status=3 AND branch_id='$cashier_branch_id'
    ORDER BY cashier_processed_at DESC
");

// Menu items
$allMenuItems = [];
$menuQuery = mysqli_query($connect2db, "SELECT id, item_name, price, category_id FROM menu_items ORDER BY item_name ASC");
while ($m = mysqli_fetch_assoc($menuQuery)) $allMenuItems[] = $m;

// Sauces
$allSauces = [];
$sauceQuery = mysqli_query($connect2db, "SELECT id, name FROM sauces ORDER BY name ASC");
while ($s = mysqli_fetch_assoc($sauceQuery)) $allSauces[] = $s;

// Convenience Categories
$allConvenience = [];
$convQuery = mysqli_query($connect2db, "SELECT id, con_cat FROM convenience_category ORDER BY id ASC");
while ($c = mysqli_fetch_assoc($convQuery)) $allConvenience[] = $c;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cashier Dashboard | The Crunch</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/cashier-dash.css">
</head>
<body>

<div class="cashier-header">
    <h1>Cashier Dashboard</h1>
    <div class="header-info">
        <span class="cashier-badge">Cashier Staff: <?php echo htmlspecialchars($cashierName); ?></span>
        <a href="dashboard.php">Home</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="cashier-container">

<?php if ($msg !== ""): ?>
<div class="msg"><?php echo $msg; ?></div>
<?php endif; ?>

<?php
if ($pendingOrders && mysqli_num_rows($pendingOrders) > 0):
while ($order = mysqli_fetch_assoc($pendingOrders)):
$oid        = $order['id'];
$custType   = intval($order['customer_type'] ?? 1);
$discIdNum  = $order['discount_id_number'] ?? '';
$isDiscounted = ($custType == 2 || $custType == 3);
$payMethod  = $order['payment_method_name'] ?? 'Cash';
?>

<div class="order-card">
    <div class="order-head">
        <div><strong>Order #<?php echo $oid; ?></strong></div>
        <div>
            <span class="order-date"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
            <span class="status-badge status-pending">Pending</span>
        </div>
    </div>

    <div class="edit-order-bar">
        <button type="button"
                class="btn-sm btn-orange"
                onclick="toggleEditPanel(<?php echo $oid; ?>)">
            Edit Order
        </button>
    </div>

    <form method="POST" class="payment-edit-form">
        <input type="hidden" name="order_id" value="<?php echo $oid; ?>">

        <div class="kitchen-fields">
            <div class="payment-box">
                <div class="field">
                <label>Convenience</label>
                <div class="payment-options">
                        <?php foreach ($allConvenience as $conv): ?>
                        <label class="payment-option">
                            <input type="radio" name="convenience" value="<?php echo $conv['id']; ?>"
                                <?php echo (intval($order['convenience'] ?? 1) === intval($conv['id'])) ? 'checked' : ''; ?> required>
                            <div class="payment-card">
                                <?php echo htmlspecialchars($conv['con_cat']); ?>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <label class="payment-title">Select Payment Method</label>
                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="1"
                            <?php if ($order['payment_method'] == 1) echo 'checked'; ?>>
                        <div class="payment-card cash">Cash</div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="2"
                            <?php if ($order['payment_method'] == 2) echo 'checked'; ?>>
                        <div class="payment-card gcash">GCash</div>
                    </label>
                </div>

                <div class="field ref-field">
                    <label>GCash Reference No.</label>
                    <input type="text" name="reference_number"
                        placeholder="Please input valid ref. no."
                        value="<?php echo htmlspecialchars($order['reference_number'] ?? ''); ?>">
                    <button type="submit" name="update_payment_method" class="btn-sm btn-orange">
                        Submit Reference Number
                    </button>
                </div>
            </div>
        </div>
    </form>

    <div id="editpanel_<?php echo $oid; ?>" class="edit-order-panel" style="display:none;">
        <h4 class="edit-panel-title">Add Items from Menu</h4>

        <div class="menu-search-wrap">
            <input type="text"
                   id="menusearch_<?php echo $oid; ?>"
                   class="menu-search-input"
                   placeholder="Search menu item..."
                   oninput="filterMenu(<?php echo $oid; ?>)">
        </div>

        <div class="menu-grid" id="menugrid_<?php echo $oid; ?>">
            <?php if (!empty($allMenuItems)): ?>
                <?php foreach ($allMenuItems as $mi): ?>
                <div class="menu-grid-item"
                     data-name="<?php echo strtolower(htmlspecialchars($mi['item_name'])); ?>">
                    <div class="menu-item-name"><?php echo htmlspecialchars($mi['item_name']); ?></div>
                    <div class="menu-item-price">₱<?php echo number_format($mi['price'], 2); ?></div>

                    <form method="POST" class="inline-form menu-add-form" onsubmit="return validateSauceSelection(this)">
                        <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
                        <input type="hidden" name="menu_item_id" value="<?php echo $mi['id']; ?>">
                        <input type="number" name="add_qty"
                               value="1" min="1" max="99"
                               class="qty-input qty-mini">
                        
                        <?php 
                        $drinkCategoryIds = [5, 6, 7, 8, 9, 10, 11, 12];

                        if (!empty($allSauces) && !in_array($mi['category_id'], $drinkCategoryIds)): 
                        ?>
                        <select name="sauce_id[]" class="sauce-select" multiple required>
                            <option value="">Select Sauce</option>
                            <?php foreach ($allSauces as $sauce): ?>
                            <option value="<?php echo $sauce['id']; ?>">
                                <?php echo htmlspecialchars($sauce['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php else: ?>
                        <input type="hidden" name="sauce_id[]" value="">
                        <?php endif; ?>
                        
                        <button type="submit" name="add_to_order" class="btn-sm btn-green">
                            + Add
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#888; font-size:13px;">No menu items found.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="discount-section">
        <form method="POST" class="customer-type-form">
            <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
            
            <div class="discount-row" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">

                <!-- Customer Type -->
                <div class="field" style="flex:1 1 200px; display:flex; flex-direction:column;">
                    <label>Customer Type</label>
                    <select name="customer_type"
                            id="ctype_<?php echo $oid; ?>"
                            onchange="toggleIdField(<?php echo $oid; ?>)">
                        <option value="1" <?php if ($custType == 1) echo 'selected'; ?>>Regular Customer</option>
                        <option value="2" <?php if ($custType == 2) echo 'selected'; ?>>Senior Citizen</option>
                        <option value="3" <?php if ($custType == 3) echo 'selected'; ?>>PWD</option>
                    </select>
                </div>

                <!-- ID Number -->
                <div class="field id-field" id="idfield_<?php echo $oid; ?>" 
                    style="flex:1 1 200px; display:flex; flex-direction:column; <?php echo $isDiscounted ? '' : 'display:none;'; ?>">
                    <label id="idlabel_<?php echo $oid; ?>">
                        <?php echo ($custType == 2) ? "Senior Citizen ID Number *" : "PWD ID Number *"; ?>
                    </label>
                    <input type="text" name="discount_id_number"
                        value="<?php echo htmlspecialchars($discIdNum); ?>"
                        placeholder="Enter ID Number"
                        <?php echo $isDiscounted ? 'required' : ''; ?>>
                </div>

                <!-- Apply button -->
                <div class="field" style="display:flex; align-items:flex-end;">
                    <button type="submit" name="set_customer_type" class="btn-sm btn-blue">Apply</button>
                </div>

            </div>
        </form>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Sauce</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <?php if ($isDiscounted): ?>
                <th>SC/PWD Eligible</th>
                <?php endif; ?>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $items = mysqli_query($connect2db, "
            SELECT oi.*, mi.item_name AS menu_name,
                GROUP_CONCAT(s.name SEPARATOR ', ') AS sauce_name
            FROM order_items oi
            LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
            LEFT JOIN order_item_sauces ois ON ois.order_item_id = oi.id
            LEFT JOIN sauces s ON s.id = ois.sauce_id
            WHERE oi.order_id = '$oid'
            GROUP BY oi.id
        ");
        $vatExemptTotal = 0;
        $discountTotal  = 0;

        while ($item = mysqli_fetch_assoc($items)):
            $itemEligible = intval($item['sc_pwd_eligible'] ?? 0);
            $sauceIdsForItem = [];
            $sauceRes = mysqli_query($connect2db, "SELECT sauce_id FROM order_item_sauces WHERE order_item_id='{$item['id']}'");
            while ($sRow = mysqli_fetch_assoc($sauceRes)) {
                $sauceIdsForItem[] = intval($sRow['sauce_id']);
            }

            if ($isDiscounted && $itemEligible) {
                $vatExclusive    = $item['subtotal'] / 1.12;
                $discountedPrice = $vatExclusive * 0.80;
                $vatExemptTotal += $vatExclusive;
                $discountTotal  += ($vatExclusive - $discountedPrice);
            }

            // Determine if item is a drink
            $drinkCategoryIds = [5, 6, 7, 8, 9, 10, 11, 12];
            $itemCategoryQuery = mysqli_query($connect2db, "SELECT category_id FROM menu_items WHERE id='{$item['menu_item_id']}'");
            $itemCat = mysqli_fetch_assoc($itemCategoryQuery);
            $isDrink = in_array($itemCat['category_id'] ?? 0, $drinkCategoryIds);
        ?>
        <tr class="<?php echo ($isDiscounted && $itemEligible) ? 'row-eligible' : ''; ?>">
            <td>
                <?php 
                $displayName = !empty($item['menu_name']) ? $item['menu_name'] : $item['item_name'];
                echo htmlspecialchars($displayName ?? 'Unknown Item'); 
                ?>
                <?php if ($isDiscounted && $itemEligible): ?>
                    <span class="eligible-badge">SC/PWD</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if (!$isDrink): ?>
                <form method="POST" id="sauceform_<?php echo $item['id']; ?>">
                    <input type="hidden" name="order_item_id" value="<?php echo $item['id']; ?>">
                    <?php foreach ($allSauces as $s): 
                        $checked = in_array($s['id'], $sauceIdsForItem) ? 'checked' : '';
                    ?>
                    <label>
                        <input type="checkbox" name="sauce_id[]" value="<?php echo $s['id']; ?>" <?php echo $checked; ?>>
                        <?php echo htmlspecialchars($s['name']); ?>
                    </label>
                    <?php endforeach; ?>
                </form>
                <?php else: ?>
                <span style="color:#999;">—</span>
                <?php endif; ?>
            </td>
            <td>₱<?php echo number_format($item['price'], 2); ?></td>
            <td>
                <form method="POST" class="inline-form">
                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                    <input type="number" name="new_qty"
                        value="<?php echo $item['quantity']; ?>"
                        min="1" max="99" class="qty-input">
                    <button type="submit" name="update_item" class="btn-sm btn-blue">Update</button>
                </form>
            </td>
            <td>₱<?php echo number_format($item['subtotal'], 2); ?></td>

            <?php if ($isDiscounted): ?>
            <td>
                <form method="POST" class="inline-form">
                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                    <input type="hidden" name="eligible" value="<?php echo $itemEligible ? 0 : 1; ?>">
                    <button type="submit" name="toggle_eligible"
                            class="btn-sm <?php echo $itemEligible ? 'btn-green' : 'btn-gray'; ?>">
                        <?php echo $itemEligible ? '✓ Yes' : '✗ No'; ?>
                    </button>
                </form>
            </td>
            <?php endif; ?>

            <td>
                <div style="display:flex; gap:5px;">
                    <?php if (!$isDrink): ?>
                    <button type="submit"
                            form="sauceform_<?php echo $item['id']; ?>"
                            name="update_sauces"
                            class="btn-sm btn-green">Save</button>
                    <?php endif; ?>

                    <form method="POST" style="display:inline-block;">
                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                        <button type="submit" name="remove_item"
                                class="btn-sm btn-red"
                                onclick="return confirm('Remove this item?');">Remove</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <?php
    $cartTotalRow = mysqli_fetch_assoc(mysqli_query($connect2db,
        "SELECT COALESCE(SUM(subtotal), 0) AS cart_total FROM order_items WHERE order_id = '$oid'"
    ));
    $grossTotal  = floatval($cartTotalRow['cart_total']);
    $discountAmt = floatval($order['discount_amount'] ?? 0);
    $items2 = mysqli_query($connect2db,
        "SELECT subtotal, sc_pwd_eligible FROM order_items WHERE order_id='$oid'"
    );

    $finalTotal = 0;

    while ($it = mysqli_fetch_assoc($items2)) {
        if ($isDiscounted && $it['sc_pwd_eligible']) {
            $priceExVAT = $it['subtotal'] / 1.12;
            $discount = $priceExVAT * 0.20;
            $finalPrice = $priceExVAT - $discount;
            $finalTotal += round($finalPrice, 2);
        } else {
            $finalTotal += $it['subtotal'];
        }
    }

    $finalTotal = round($finalTotal, 2);

    mysqli_query($connect2db,
        "UPDATE orders SET total_amount = '$grossTotal' WHERE id = '$oid'"
    );
    ?>
    <div class="order-total">
        <?php if ($isDiscounted && $discountAmt > 0): ?>
            <div class="discount-breakdown">
                <div class="breakdown-row">
                    <span>Gross Total:</span>
                    <span>₱<?php echo number_format($grossTotal, 2); ?></span>
                </div>
                <div class="breakdown-row discount-highlight">
                    <span>Less 20% SC/PWD Discount (<?php echo ($custType == 2) ? 'Senior Citizen' : 'PWD'; ?>):</span>
                    <span>- ₱<?php echo number_format($discountAmt, 2); ?></span>
                </div>
                <div class="breakdown-row final-total">
                    <span>Amount Due:</span>
                    <span>₱<?php echo number_format($finalTotal, 2); ?></span>
                </div>
                <?php if ($discIdNum): ?>
                <div class="breakdown-row id-row">
                    <span><?php echo ($custType == 2) ? 'Senior Citizen' : 'PWD'; ?> ID:</span>
                    <span><?php echo htmlspecialchars($discIdNum); ?></span>
                </div>
                <?php endif; ?>
            </div>
        <?php elseif ($isDiscounted && $discountAmt == 0): ?>
            <div class="discount-breakdown">
                <div class="breakdown-row">
                    <span>Gross Total:</span>
                    <span>₱<?php echo number_format($grossTotal, 2); ?></span>
                </div>
                <div class="breakdown-row" style="color: #e65c00;">
                    <span>Click Apply to calculate the SC/PWD discount.</span>
                </div>
            </div>
        <?php else: ?>
            <strong>Total: ₱<?php echo number_format($grossTotal, 2); ?></strong>
        <?php endif; ?>

        &nbsp;|&nbsp; Payment:
        <span id="payment_label_<?php echo $oid; ?>">
            <?php echo ucfirst($payMethod); ?>
        </span>
    </div>

    <form method="POST" class="kitchen-form">
        <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
        
        <!-- Hidden field to capture discount ID -->
        <input type="hidden" name="discount_id_number" 
               value="<?php echo htmlspecialchars($discIdNum); ?>">

        <div class="kitchen-fields">
            <div class="field">
                <label>Beeper Number *</label>
                <input type="text" name="beeper_number" placeholder="Enter beeper number" required>
            </div>
            <div class="field">
                <label>Customer Concerns</label>
                <input type="text" name="concerns" placeholder="Enter customer concerns">
            </div>
            <div class="field">
                <label>Amount Paid (₱) *</label>
                <input type="text" name="amount_paid" required
                    placeholder="Enter amount paid - ₱<?php echo number_format($finalTotal, 2); ?>"
                    pattern="^\d+(\.\d{0,2})?$"
                    title="Enter a valid amount (numbers only, max 2 decimals)"
                    value="<?php echo isset($_POST['amount_paid']) ? number_format(floatval($_POST['amount_paid']), 2) : ''; ?>"
                    class="no-spinner"
                    oninput="formatAmount(this)"
                    onblur="validateAmount(this)">
            </div>
            <div class="field">
                <label>Change</label>
                <input type="text" readonly placeholder="Input in amount paid"
                    value="<?php echo isset($computedChange[$oid])
                        ? '₱' . number_format($computedChange[$oid], 2)
                        : ''; ?>">
            </div>
        </div>

        <div class="kitchen-actions">
            <div class="left">
                <button type="submit" name="compute_change" class="btn-sm btn-blue">
                    Compute Change
                </button>
            </div>
            <button type="submit" name="pass_to_kitchen" class="btn-kitchen"
                onclick="return confirm('Are you sure you want to pass this to the kitchen?');">
                Pass to Kitchen
            </button>
        </div>
    </form>

    <form method="POST" style="margin-top:10px;">
        <input type="hidden" name="order_id" value="<?php echo $oid; ?>">
        <button type="submit" name="cancel_order" class="btn-sm btn-red"
            onclick="return confirm('Are you sure you want to cancel this order?');">
            Cancel Order
        </button>
    </form>
</div>

<?php endwhile; else: ?>
<p class="empty-msg">No pending customer orders.</p>
<?php endif; ?>

<div class="section-box">
<h2>Sent to Kitchen</h2>
<?php if ($kitchenOrders && mysqli_num_rows($kitchenOrders) > 0):
while ($ko = mysqli_fetch_assoc($kitchenOrders)):
$koGross    = floatval($ko['total_amount']);
$koDisc     = floatval($ko['discount_amount'] ?? 0);
$koFinal    = round($koGross - $koDisc, 2);
$koCustType = intval($ko['customer_type'] ?? 1);
?>
<div class="order-card kitchen-card">
    <div class="order-head">
        <strong>Order #<?php echo $ko['id']; ?></strong>
        <span class="status-badge status-kitchen">In Kitchen</span>
    </div>
    <p>
        Beeper: <strong><?php echo htmlspecialchars($ko['beeper_number']); ?></strong>
        &nbsp;|&nbsp; Order Type: <strong><?php
            $convLabel = '';
            foreach ($allConvenience as $conv) {
                if ($conv['id'] == $ko['convenience']) {
                    $convLabel = $conv['con_cat'];
                    break;
                }
            }
            echo htmlspecialchars($convLabel ?: 'N/A');
        ?></strong>
        <?php if ($koDisc > 0): ?>
        &nbsp;|&nbsp; Gross: ₱<?php echo number_format($koGross, 2); ?>
        &nbsp;|&nbsp; Discount: -₱<?php echo number_format($koDisc, 2); ?>
        (<?php echo ($koCustType == 2) ? 'Senior Citizen' : 'PWD'; ?>)
        <br><strong>Final Total: ₱<?php echo number_format($koFinal, 2); ?></strong>
        <?php else: ?>
        &nbsp;|&nbsp; Total: ₱<?php echo number_format($koGross, 2); ?>
        <?php endif; ?>
        <?php if (!empty($ko['concerns'])): ?>
        <br>Concerns: <?php echo htmlspecialchars($ko['concerns']); ?>
        <?php endif; ?>
        <br><small>Sent: <?php echo date('h:i A', strtotime($ko['cashier_processed_at'])); ?></small>
    </p>
    <a href="print-receipt.php?order_id=<?php echo $ko['id']; ?>"
       target="_blank" class="btn-sm btn-green">Print Receipt</a>
</div>
<?php endwhile; else: ?>
<p class="empty-msg">No orders in kitchen right now.</p>
<?php endif; ?>
</div>

</div>

<script>
// Format amount as user types (remove commas, allow only numbers and decimal)
function formatAmount(input) {
    // Remove any non-digit characters except decimal point
    let value = input.value.replace(/[^\d.]/g, '');
    
    // Ensure only one decimal point
    let parts = value.split('.');
    if (parts.length > 2) {
        value = parts[0] + '.' + parts.slice(1).join('');
    }
    
    // Limit to 2 decimal places
    if (parts.length === 2 && parts[1].length > 2) {
        value = parts[0] + '.' + parts[1].substring(0, 2);
    }
    
    input.value = value;
}

// Validate amount on blur
function validateAmount(input) {
    let value = input.value.trim();
    
    if (value === '') {
        input.setCustomValidity('Please enter an amount');
        return false;
    }
    
    // Remove any commas and validate as number
    let numValue = parseFloat(value);
    
    if (isNaN(numValue) || numValue < 0) {
        input.setCustomValidity('Please enter a valid positive amount');
        input.value = '';
        return false;
    }
    
    // Check if value has more than 2 decimal places
    let decimalMatch = value.match(/\.(\d+)$/);
    if (decimalMatch && decimalMatch[1].length > 2) {
        input.setCustomValidity('Amount must have at most 2 decimal places');
        return false;
    }
    
    // Format with 2 decimals
    input.value = numValue.toFixed(2);
    input.setCustomValidity('');
    return true;
}

// Add this to your existing toggle functions
function toggleIdField(oid) {
    const select = document.getElementById('ctype_' + oid);
    const idField = document.getElementById('idfield_' + oid);
    const idLabel = document.getElementById('idlabel_' + oid);
    const input = idField.querySelector('input');

    if (select.value === '2') { // Senior Citizen
        idField.style.display = 'flex';
        idField.style.flexDirection = 'column';
        idLabel.textContent = "Senior Citizen ID Number *";
        input.required = true;
    } else if (select.value === '3') { // PWD
        idField.style.display = 'flex';
        idField.style.flexDirection = 'column';
        idLabel.textContent = "PWD ID Number *";
        input.required = true;
    } else { // Regular Customer
        idField.style.display = 'none';
        input.required = false;
        input.value = '';
    }
}


function toggleEditPanel(orderId) {
    var panel  = document.getElementById('editpanel_' + orderId);
    var isOpen = panel.style.display !== 'none' && panel.style.display !== '';
    panel.style.display = isOpen ? 'none' : 'block';
}

function filterMenu(orderId) {
    var query = document.getElementById('menusearch_' + orderId).value.toLowerCase().trim();
    var items = document.querySelectorAll('#menugrid_' + orderId + ' .menu-grid-item');
    items.forEach(function(item) {
        var name = item.getAttribute('data-name') || '';
        item.style.display = name.includes(query) ? '' : 'none';
    });
}

function validateSauceSelection(form) {
    var sauceSelect = form.querySelector('.sauce-select');
    if (sauceSelect && sauceSelect.value === '') {
        alert('Please select a sauce for this item');
        return false;
    }
    return true;
}
document.addEventListener('DOMContentLoaded', function() {
    const orderCards = document.querySelectorAll('.order-card');
    
    orderCards.forEach(card => {
        const cashRadio  = card.querySelector('input[name="payment_method"][value="1"]');
        const gcashRadio = card.querySelector('input[name="payment_method"][value="2"]');
        const refField   = card.querySelector('.ref-field');

        function toggleRefField() {
            if (gcashRadio.checked) {
                refField.style.display = 'block';
                const input = refField.querySelector('input[name="reference_number"]');
                input.required = true;
            } else {
                refField.style.display = 'none';
                const input = refField.querySelector('input[name="reference_number"]');
                input.required = false;
            }
        }

        // Initial toggle on page load
        toggleRefField();

        // Listen for changes
        cashRadio.addEventListener('change', toggleRefField);
        gcashRadio.addEventListener('change', toggleRefField);
    });
});
</script>
</body>
</html>