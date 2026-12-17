<?php
session_name('cashier_session');
session_start();
include '../../db/connect.php';

/* =============================
   GET & VALIDATE ORDER ID
============================= */
if (empty($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    die("Invalid or missing order ID.");
}
$order_id = intval($_GET['order_id']);

/* =============================
   FETCH ORDER + BRANCH
============================= */
$orderQuery = "
    SELECT o.*, 
           dc.name AS customer_type_name, 
           pm.payment_method_name,
           b.branch_name
    FROM orders o
    LEFT JOIN discount_categories dc ON dc.id = o.customer_type
    LEFT JOIN payment_method pm ON pm.id = o.payment_method
    LEFT JOIN branches b ON b.id = o.branch_id
    WHERE o.id = '$order_id'
";
$orderResult = mysqli_query($connect2db, $orderQuery);
$order = mysqli_fetch_assoc($orderResult);

if (!$order) {
    die("Order not found.");
}

/* =============================
   FETCH ITEMS JOIN menu_items + SAUCES
============================= */
$items_array = [];
$itemsResult = mysqli_query($connect2db, "
    SELECT oi.*, mi.item_name AS menu_item_name
    FROM order_items oi
    LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
    WHERE oi.order_id = '$order_id'
");

while ($item = mysqli_fetch_assoc($itemsResult)) {
    // Fetch sauces for this item
    $saucesRes = mysqli_query($connect2db, "
        SELECT s.name 
        FROM order_item_sauces ois
        LEFT JOIN sauces s ON s.id = ois.sauce_id
        WHERE ois.order_item_id = '{$item['id']}'
    ");
    $sauceNames = [];
    while ($sRow = mysqli_fetch_assoc($saucesRes)) {
        $sauceNames[] = $sRow['name'];
    }
    $item['selected_sauces'] = implode(', ', $sauceNames);

    $items_array[] = $item;
}

/* =============================
   COMPUTE TOTALS
============================= */
$subtotal         = 0;
$vat_exempt_total = 0;
$non_sc_subtotal  = 0;

foreach ($items_array as $item) {
    $item_subtotal = floatval($item['subtotal']);
    $subtotal     += $item_subtotal;

    if (intval($item['sc_pwd_eligible'] ?? 0) === 1) {
        $vat_exempt_total += round($item_subtotal / 1.12, 2);
    } else {
        $non_sc_subtotal  += $item_subtotal;
    }
}

$discount    = floatval($order['discount_amount'] ?? 0);
$final_total = round($subtotal - $discount, 2);

$vatable_sales = round($non_sc_subtotal / 1.12, 2);
$vat_amount    = round($non_sc_subtotal - $vatable_sales, 2);

$order_num  = str_pad($order_id, 5, '0', STR_PAD_LEFT);
$order_date = date('F d, Y', strtotime($order['created_at']));
$order_time = date('h:i A',  strtotime($order['created_at']));
$is_dinein  = ($order['convenience'] == 1);
$cust_type  = intval($order['customer_type'] ?? 1);
$is_sc_pwd  = ($cust_type == 2 || $cust_type == 3);
$cust_label = ($cust_type == 2) ? 'Senior Citizen' : (($cust_type == 3) ? 'PWD' : 'Regular');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Receipt #<?php echo $order_num; ?></title>
<style>
body { font-family: Arial, sans-serif; font-size: 13px; }
.receipt { width: 300px; margin: auto; }
.center { text-align: center; }
.items { width: 100%; border-collapse: collapse; margin-top:10px; }
.items td { padding: 4px 0; vertical-align: top; }
.totals { margin-top: 10px; }
.totals div { display: flex; justify-content: space-between; padding: 2px 0; }
.divider { border-top: 1px dashed #000; margin:5px 0; }
.total-bold { font-weight: bold; border-top: 1px solid #000; padding-top:5px; }
.footer { text-align:center; margin-top:10px; font-size:12px; }
.footer-address { text-align:center; margin-top:8px; font-size:11px; color:#333; }
small { font-size:11px; color:#555; }
</style>
</head>
<body onload="window.print()">

<div class="receipt">

    <!-- HEADER -->
    <div class="center">
        <img src="../../assets/navpic.jpg" width="70"><br>
        <strong>The Crunch <?php echo htmlspecialchars($order['branch_name'] ?? 'Main Branch'); ?></strong><br>
        Official Receipt<br><br>
        Order #: <?php echo $order_num; ?><br>
        <?php echo $order_date; ?><br>
        <?php echo $order_time; ?><br>
    </div>

    <!-- ITEMS -->
    <table class="items">
        <?php foreach ($items_array as $item): ?>
        <tr>
            <td>
                <?php echo htmlspecialchars($item['menu_item_name']); ?> x<?php echo $item['quantity']; ?>
                <?php if ($is_sc_pwd && intval($item['sc_pwd_eligible'] ?? 0) === 1): ?>
                    <br><small>[VAT-Exempt]</small>
                <?php endif; ?>
                <?php if (!empty($item['selected_sauces'])): ?>
                    <br><small>Sauces: <?php echo htmlspecialchars($item['selected_sauces']); ?></small>
                <?php endif; ?>
            </td>
            <td style="text-align:right;">
                ₱<?php echo number_format($item['subtotal'], 2); ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- TOTALS -->
    <div class="totals">
        <div>
            <span>Subtotal</span>
            <span>₱<?php echo number_format($subtotal, 2); ?></span>
        </div>

        <?php if ($vatable_sales > 0): ?>
        <div>
            <span>VATable Sales</span>
            <span>₱<?php echo number_format($vatable_sales, 2); ?></span>
        </div>
        <div>
            <span>VAT (12%)</span>
            <span>₱<?php echo number_format($vat_amount, 2); ?></span>
        </div>
        <?php endif; ?>

        <?php if ($is_sc_pwd): ?>
        <div>
            <span>VAT-Exempt Sales</span>
            <span>₱<?php echo number_format($vat_exempt_total, 2); ?></span>
        </div>
        <?php endif; ?>

        <?php if ($is_sc_pwd && $discount > 0): ?>
            <div class="divider"></div>
            <div>
                <span>Less 20% <?php echo $cust_label; ?> Disc.</span>
                <span>-₱<?php echo number_format($discount, 2); ?></span>
            </div>
            <?php if (!empty($order['discount_id_number'])): ?>
            <div>
                <span><?php echo $cust_label; ?> ID:</span>
                <span><?php echo htmlspecialchars($order['discount_id_number']); ?></span>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="divider"></div>
        <div class="total-bold">
            <span>TOTAL</span>
            <span>₱<?php echo number_format($final_total, 2); ?></span>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        Payment: <strong><?php echo htmlspecialchars($order['payment_method_name'] ?? 'N/A'); ?></strong><br>
        Customer: <?php echo htmlspecialchars($cust_label); ?><br>
        Convenience: <?php echo $is_dinein ? 'Dine-In' : 'Take-Out'; ?><br>
        Cashier: <?php echo htmlspecialchars($order['cashier_name'] ?? 'N/A'); ?><br><br>

        Thank you for dining with us!<br>
        <strong>The Crunch Boneless Fried Chicken</strong>
    </div>

    <!-- ADDRESS & CONTACT -->
    <div class="divider"></div>
    <div class="footer-address">
        Quezon Avenue, Iligan City Philippines 9200<br>
         0912-345-6789
    </div>

</div>

</body>
</html>