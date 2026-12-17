<?php
session_name('gaisano_session');
session_start();
include '../../db/connect.php';

/* ================================
   HELPER FUNCTIONS
================================ */
function e($val) {
    return htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8');
}

/* ================================
   INIT CART
================================ */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ================================
   MESSAGES
================================ */
$msg = "";
$msgClass = "";

/* ================================
   UPDATE ITEM QUANTITY OR SAUCES
================================ */
if (isset($_POST['edit_item'])) {
    $cartKey = $_POST['item_id'];
    $new_qty = max(1, intval($_POST['qty']));
    $new_sauces = $_POST['sauces'] ?? [];

    if (isset($_SESSION['cart'][$cartKey])) {
        $_SESSION['cart'][$cartKey]['qty'] = $new_qty;
        $_SESSION['cart'][$cartKey]['sauces'] = $new_sauces;
        $msg = "Item updated successfully!";
        $msgClass = "success";
    }
}

/* ================================
   REMOVE ITEM
================================ */
if (isset($_GET['remove'])) {
    $cartKey = $_GET['remove'];
    if (isset($_SESSION['cart'][$cartKey])) {
        unset($_SESSION['cart'][$cartKey]);
        $msg = "Item removed.";
        $msgClass = "success";
    }
}

/* ================================
   CLEAR CART
================================ */
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    $msg = "Cart cleared.";
    $msgClass = "success";
}

/* ================================
   ADD TO CART
================================ */
if (isset($_POST['add_to_cart'])) {
    $item_id = intval($_POST['item_id']);
    $qty = max(1, intval($_POST['qty']));

    $stmt = $connect2db->prepare("
        SELECT id, item_name, price, picture, category_id
        FROM menu_items
        WHERE id = ?
    ");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($item) {
        $cartKey = $item_id;
        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'id' => $item['id'],
                'name' => $item['item_name'],
                'price' => floatval($item['price']),
                'picture' => $item['picture'],
                'qty' => $qty,
                'sauces' => [],
                'category_id' => $item['category_id']
            ];
        }
        $msg = $item['item_name'] . " added!";
        $msgClass = "success";
    }
}

/* ================================
   PLACE ORDER
================================ */
/* ================================
   PLACE ORDER
================================ */
if (isset($_POST['place_order'])) {

    if (empty($_SESSION['cart'])) {
        $msg = "Cart is empty!";
        $msgClass = "error";
    } else {

        $payment_method_id = intval($_POST['payment_method'] ?? 1);
        $customer_type = intval($_POST['customer_type'] ?? 1);
        $convenience_id = intval($_POST['convenience_id'] ?? 1);
        $branch_id = 2;

        // TOTAL CALCULATION
        $total = 0;
        foreach ($_SESSION['cart'] as $c) {
            $total += $c['price'] * $c['qty'];
        }
        $discount = in_array($customer_type, [2,3]) ? $total * 0.2 : 0;
        $finalTotal = $total - $discount;
        $status = 1; // pending

        // INSERT ORDER
        $stmtOrder = $connect2db->prepare("
            INSERT INTO orders (total_amount, status, customer_type, convenience, payment_method, branch_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmtOrder->bind_param("diiiii", $finalTotal, $status, $customer_type, $convenience_id, $payment_method_id, $branch_id);

        if ($stmtOrder->execute()) {
            $order_id = $stmtOrder->insert_id;
            $stmtOrder->close();
            
        foreach ($_SESSION['cart'] as $item) {

            $item_name = $item['name'];
            $price = $item['price'];
            $qty = $item['qty'];
            $subtotal = $price * $qty;

            $menu_item_id = intval($item['id']);

            if ($menu_item_id <= 0) {
                continue;
            }

            $sc_pwd_eligible = 0;

            $stmtItem = $connect2db->prepare("
                INSERT INTO order_items 
                (order_id, menu_item_id, item_name, quantity, price, subtotal, sc_pwd_eligible)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmtItem->bind_param("iisiddi",
                $order_id,
                $menu_item_id,
                $item_name,
                $qty,
                $price,
                $subtotal,
                $sc_pwd_eligible
            );

            if ($stmtItem->execute()) {
                $order_item_id = $stmtItem->insert_id;
                
                // ✅ FIXED SAUCES INSERT
                if (!empty($item['sauces']) && is_array($item['sauces'])) {
                    // Prepare the sauce insert statement once
                    $stmtSauce = $connect2db->prepare("
                        INSERT INTO order_item_sauces (order_item_id, sauce_id, created_at)
                        VALUES (?, ?, NOW())
                    ");
                    
                    if ($stmtSauce) {
                        foreach ($item['sauces'] as $sauce_id) {
                            $sauce_id = intval($sauce_id);
                            
                            if ($sauce_id > 0) {
                                $stmtSauce->bind_param("ii", $order_item_id, $sauce_id);
                                if (!$stmtSauce->execute()) {
                                    // Log error if needed
                                    error_log("Failed to insert sauce ID $sauce_id for order item $order_item_id: " . $stmtSauce->error);
                                }
                            }
                        }
                        $stmtSauce->close();
                    } else {
                        error_log("Failed to prepare sauce insert statement: " . $connect2db->error);
                    }
                }
            }
            
            $stmtItem->close();
        }

            // INSERT DISCOUNT INFO
            $stmtDiscount = $connect2db->prepare("
                INSERT INTO discount_information (order_id, customer_type, total_amount, discount_amount)
                VALUES (?, ?, ?, ?)
            ");
            $stmtDiscount->bind_param("iidd", $order_id, $customer_type, $total, $discount);
            $stmtDiscount->execute();
            $stmtDiscount->close();

            // INSERT PAYMENT RECORD
            $stmtPayment = $connect2db->prepare("
                INSERT INTO payments (order_id, payment_method, amount_due, amount_paid, change_amount, payment_status, payment_date)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $paid = 0; $change = 0; $status_pay = 1;
            $stmtPayment->bind_param("iiidii", $order_id, $payment_method_id, $finalTotal, $paid, $change, $status_pay);
            $stmtPayment->execute();
            $stmtPayment->close();

            $_SESSION['cart'] = [];
            header("Location: invoice.php?order_id=$order_id");
            exit;
        } else {
            $msg = "Failed to place order: " . $stmtOrder->error;
            $msgClass = "error";
        }
    }
}

/* ================================
   CART SUMMARY
================================ */
$cartTotal = $cartCount = 0;
foreach ($_SESSION['cart'] as $c) {
    $cartTotal += $c['price'] * $c['qty'];
    $cartCount += $c['qty'];
}

/* ================================
   PENDING ORDERS
================================ */
$pendingOrders = mysqli_query($connect2db, "
    SELECT o.*, dc.name AS customer_type_name, s.status_name
    FROM orders o
    LEFT JOIN discount_categories dc ON dc.id = o.customer_type
    LEFT JOIN status s ON s.id = o.status
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart | The Crunch</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/add-to-cart.css">
</head>

<body>

<!-- HEADER -->
<div class="cart-header">
    <h1>Your Cart</h1>
    <div class="header-links">
        <a href="menu.php">Back to Menu</a>
        <a href="dashboard.php">Home</a>
    </div>
</div>

<div class="cart-container">

<!-- MESSAGE -->
<?php if ($msg !== ""): ?>
<div class="msg <?php echo $msgClass; ?>">
    <?php echo $msg; ?>
</div>
<?php endif; ?>

<!-- CART SECTION -->
<div class="cart-section">

    <div class="section-head">
        <h2>Cart Items (<?php echo $cartCount; ?>)</h2>

        <?php if (!empty($_SESSION['cart'])): ?>
        <a href="add-to-cart.php?clear=1"
           class="btn-clear"
           onclick="return confirm('Clear entire cart?');">
           Clear Cart
        </a>
        <?php endif; ?>
    </div>

    <?php if (empty($_SESSION['cart'])): ?>
        <p class="empty-msg">
            Your cart is empty.
            <a href="menu.php">Browse the menu</a> to add items!
        </p>
    <?php else: ?>
    <div class="notice-warning">
        <strong>Note:</strong> Click <strong>Save Button</strong> only if you changed the quantity or selected sauces.
        If no changes were made, no need to click the Save button.
    </div>
    <!-- CART TABLE -->
    <div class="cart-table-wrapper">
    <table class="cart-table">

        <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Sauces</th>
                <th>Subtotal</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($_SESSION['cart'] as $cartKey => $c): ?>
        <tr>

            <!-- ITEM -->
            <td class="td-item">
                <?php if (!empty($c['picture'])): ?>
                    <img src="../../<?php echo htmlspecialchars($c['picture']); ?>">
                <?php endif; ?>

                <div>
                    <span><?php echo htmlspecialchars($c['name']); ?></span>
                </div>
            </td>

            <!-- PRICE -->
            <td>₱<?php echo number_format($c['price'], 2); ?></td>

            <!-- FORM START -->
            <form method="POST" class="edit-form">

            <!-- QTY -->
            <td>
                <input type="hidden" name="item_id" value="<?php echo $cartKey; ?>">
                <input type="number" name="qty"
                       value="<?php echo $c['qty']; ?>"
                       min="1" max="99">
            </td>

            <!-- SAUCES -->
            <td>
                <?php
                // Check if this item is from a food category that should have sauces
                $foodCategories = ['bundle meals', 'rice meals', 'burger meals', 'sides'];
                
                // Get the category name for this item
                $catQuery = mysqli_query($connect2db, "
                    SELECT mc.cat_name 
                    FROM menu_items mi
                    LEFT JOIN menu_categories mc ON mc.id = mi.category_id
                    WHERE mi.id = '{$c['id']}'
                    LIMIT 1
                ");
                
                $itemCategory = mysqli_fetch_assoc($catQuery);
                $isFoodItem = in_array(strtolower($itemCategory['cat_name'] ?? ''), $foodCategories);
                
                if ($isFoodItem):
                    // Only show sauces for food items
                    $sauceRes = mysqli_query($connect2db, "SELECT id, name FROM sauces ORDER BY id ASC");
                    $selectedSauces = is_array($c['sauces']) ? $c['sauces'] : [];
                    
                    if (mysqli_num_rows($sauceRes) > 0):
                        while ($s = mysqli_fetch_assoc($sauceRes)):
                            $checked = in_array($s['id'], $selectedSauces) ? 'checked' : '';
                        ?>
                        <label style="display:block;">
                            <input type="checkbox" name="sauces[]"
                                value="<?php echo $s['id']; ?>"
                                <?php echo $checked; ?>>
                            <?php echo htmlspecialchars($s['name']); ?>
                        </label>
                        <?php 
                        endwhile;
                    else:
                        echo "No sauces available";
                    endif;
                else:
                    // For drinks and non-food items, show that no sauces are available
                    echo "—";
                endif;
                ?>
            </td>

            <!-- SUBTOTAL -->
            <td>
                ₱<?php echo number_format($c['price'] * $c['qty'], 2); ?>
            </td>

            <!-- ACTIONS -->
            <td>
                <!-- Form for Save (sauces only) -->
                <form method="POST" class="edit-form" style="display:inline-block; margin-right:5px;">
                    <input type="hidden" name="item_id" value="<?php echo $cartKey; ?>">
                    <button type="submit" name="edit_item" class="btn-edit">Save</button>
                </form>

                <!-- Remove link -->
                <a href="add-to-cart.php?remove=<?php echo urlencode($cartKey); ?>"
                class="btn-remove"
                onclick="return confirm('Remove this item?');"
                style="display:inline-block;">
                Remove
                </a>
            </td>

        </tr>
        <?php endforeach; ?>
        </tbody>

        <tfoot>
            <tr>
                <td colspan="4" class="total-label">Total</td>
                <td colspan="2" class="total-amount">
                    ₱<?php echo number_format($cartTotal, 2); ?>
                </td>
            </tr>
        </tfoot>

    </table>
    </div>

    <!-- CHECKOUT -->
    <form method="POST" class="checkout-form">

        <!-- CONVENIENCE -->
        <div class="checkout-field">
            <label>Convenience</label>

            <div class="convenience-group">
                <?php
                $convRes = mysqli_query($connect2db, "SELECT id, con_cat FROM convenience_category");
                $first = true;

                while ($conv = mysqli_fetch_assoc($convRes)):
                ?>
                <label class="conv-btn">
                    <input type="radio"
                           name="convenience_id"
                           value="<?php echo $conv['id']; ?>"
                           <?php echo $first ? 'checked' : ''; ?>
                           required>
                    <span><?php echo htmlspecialchars($conv['con_cat']); ?></span>
                </label>
                <?php $first = false; endwhile; ?>
            </div>
        </div>

        <!-- ROW -->
        <div class="checkout-row">

            <!-- CUSTOMER TYPE -->
            <div class="checkout-field">
                <label>Customer Type</label>
                <select name="customer_type" required>
                    <?php
                    $res = mysqli_query($connect2db, "
                        SELECT id, name 
                        FROM discount_categories
                        ORDER BY CASE WHEN id = 1 THEN 0 ELSE 1 END, name ASC
                    ");

                    while ($r = mysqli_fetch_assoc($res)):
                    ?>
                    <option value="<?php echo $r['id']; ?>">
                        <?php echo htmlspecialchars($r['name']); ?>
                    </option>
                    <?php endwhile; ?>
                    </select>
            </div>

            <!-- PAYMENT -->
            <div class="checkout-field">
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <?php
                    $res = mysqli_query($connect2db, "SELECT id, payment_method_name FROM payment_method");
                    while ($r = mysqli_fetch_assoc($res)):
                    ?>
                    <option value="<?php echo $r['id']; ?>">
                        <?php echo htmlspecialchars($r['payment_method_name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- PLACE ORDER -->
            <button type="submit"
                    name="place_order"
                    class="btn-order"
                    onclick="return confirm('Place order?');">
                Place Order
            </button>

        </div>

    </form>

    <?php endif; ?>
</div>

<!-- ORDERS -->
<div class="orders-section">
    <h2>Pending Orders</h2>

    <?php if ($pendingOrders && mysqli_num_rows($pendingOrders) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($pendingOrders)): ?>
        <div class="order-card">

            <div class="order-head">
                <strong>Order #<?php echo $order['id']; ?></strong>
                <span class="order-status">
                    <?php echo htmlspecialchars($order['status_name']); ?>
                </span>
            </div>

            <div class="order-meta">
                <span><strong>Type:</strong>
                    <?php echo ($order['convenience'] == 1) ? "Dine-In" : "Take-Out"; ?>
                </span>

                <span><strong>Customer:</strong>
                    <?php echo htmlspecialchars($order['customer_type_name'] ?? 'Regular'); ?>
                </span>

                <span><strong>Date:</strong>
                    <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?>
                </span>
            </div>

            <table class="order-items-table">
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>

                <?php
                $items = mysqli_query($connect2db,
                    "SELECT * FROM order_items WHERE order_id='{$order['id']}'"
                );

                while ($oi = mysqli_fetch_assoc($items)):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($oi['item_name']); ?></td>
                    <td><?php echo $oi['quantity']; ?></td>
                    <td>₱<?php echo number_format($oi['price'], 2); ?></td>
                    <td>₱<?php echo number_format($oi['subtotal'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>

        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="empty-msg">No pending orders yet.</p>
    <?php endif; ?>

</div>

</div>

</body>
</html>