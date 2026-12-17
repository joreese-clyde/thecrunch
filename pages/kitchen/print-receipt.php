<?php
session_name('kitchen_session');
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
   PREPARE ORDER DISPLAY VARIABLES
   Using only columns that exist in orders table
============================= */
$order_num  = str_pad($order_id, 5, '0', STR_PAD_LEFT);
$order_date = date('F d, Y', strtotime($order['created_at']));
$order_time = date('h:i A',  strtotime($order['created_at']));
$is_dinein  = ($order['convenience'] == 1);
$cust_type  = intval($order['customer_type'] ?? 1);
$is_sc_pwd  = ($cust_type == 2 || $cust_type == 3);
$cust_label = ($cust_type == 2) ? 'Senior Citizen' : (($cust_type == 3) ? 'PWD' : 'Regular');
$status = $order['status'] ?? '';
$beeper_number = $order['beeper_number'] ?? '';
$concerns = $order['concerns'] ?? '';
$kitchen_name = $order['kitchen_name'] ?? 'Kitchen Staff';

// Count total items quantity
$total_quantity = 0;
foreach ($items_array as $item) {
    $total_quantity += intval($item['quantity']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kitchen Order #<?php echo $order_num; ?></title>
<style>
body { font-family: 'Courier New', monospace; font-size: 13px; }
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
.status-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: bold;
}
.status-pending { background: #ff9800; color: #fff; }
.status-preparing { background: #2196f3; color: #fff; }
.status-ready { background: #4caf50; color: #fff; }
.concerns-box {
    background: #fff3e0;
    padding: 8px;
    margin: 10px 0;
    border-left: 3px solid #f39c12;
    font-size: 11px;
}
.beeper-info {
    background: #e3f2fd;
    padding: 5px;
    text-align: center;
    margin: 5px 0;
    font-weight: bold;
}
.sauce-line {
    font-size: 11px;
    color: #e67e22;
    margin-top: 3px;
    padding-left: 10px;
}
</style>
</head>
<body onload="window.print()">

<div class="receipt">

    <!-- HEADER -->
    <div class="center">
        <img src="../../assets/navpic.jpg" width="70"><br>
        <strong>The Crunch <?php echo htmlspecialchars($order['branch_name'] ?? 'Main Branch'); ?></strong><br>
        KITCHEN ORDER TICKET<br><br>
        Order #: <?php echo $order_num; ?><br>
        <?php echo $order_date; ?><br>
        <?php echo $order_time; ?><br>
        <?php echo $is_dinein ? 'DINE-IN' : 'TAKE-OUT'; ?> | <?php echo $cust_label; ?>
        <?php if (!empty($beeper_number) && $beeper_number != 'NULL'): ?>
        <br>Beeper #: <strong><?php echo $beeper_number; ?></strong>
        <?php endif; ?>
    </div>

    <!-- STATUS -->
    <?php if (!empty($status) && $status != 'NULL'): ?>
    <div class="center" style="margin: 5px 0;">
        <span class="status-badge status-<?php 
            if($status == 4) echo 'ready';
            elseif($status == 3) echo 'preparing';
            else echo 'pending';
        ?>">
            <?php 
            $status_text = '';
            switch($status) {
                case 3: $status_text = 'PREPARING'; break;
                case 4: $status_text = 'READY'; break;
                case 5: $status_text = 'COMPLETED'; break;
                case 6: $status_text = 'CANCELLED'; break;
                default: $status_text = 'PENDING';
            }
            echo $status_text;
            ?>
        </span>
    </div>
    <?php endif; ?>

    <!-- DIVIDER -->
    <div class="divider"></div>

    <!-- ITEMS -->
    <table class="items">
        <?php foreach ($items_array as $item): ?>
        <tr>
            <td>
                <strong><?php echo $item['quantity']; ?>x <?php echo htmlspecialchars($item['menu_item_name']); ?></strong>
                
                <?php if (!empty($item['selected_sauces'])): ?>
                    <br><small class="sauce-line">Sauces: <?php echo htmlspecialchars($item['selected_sauces']); ?></small>
                <?php endif; ?>
                
                <?php if ($is_sc_pwd): ?>
                    <br><small>[SC/PWD Priority]</small>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- CONCERNS / SPECIAL REQUESTS -->
    <?php if (!empty($concerns) && $concerns != 'NULL'): ?>
    <div class="concerns-box">
        <strong>SPECIAL CONCERNS:</strong><br>
        <?php echo nl2br(htmlspecialchars($concerns)); ?>
    </div>
    <?php endif; ?>

    <!-- TOTAL ITEMS -->
    <div class="totals">
        <div>
            <span>Total Items:</span>
            <span><?php echo $total_quantity; ?> pcs</span>
        </div>
    </div>

    <!-- BEEPER INFO FOR TAKE-OUT -->
    <?php if (!$is_dinein && !empty($beeper_number) && $beeper_number != 'NULL'): ?>
    <div class="beeper-info">
        BEEPER NUMBER: <?php echo $beeper_number; ?>
    </div>
    <?php endif; ?>

    <!-- PREP INSTRUCTIONS -->
    <div class="divider"></div>
    <div class="totals">
        <div>
            <span>KITCHEN INSTRUCTION</span>
        </div>
        <div style="font-size: 11px; padding-left: 10px;">
            • Prepare all items fresh and hot<br>
            • Double-check sauces before serving<br>
            • Priority: <?php echo $is_dinein ? 'DINE-IN' : 'TAKE-OUT'; ?> orders
            <?php if ($is_sc_pwd): ?>
            <br>• SC/PWD order - priority preparation
            <?php endif; ?>
        </div>
    </div>

    <!-- ALLERGEN INFO -->
    <div class="divider"></div>
    <div style="font-size: 9px; text-align: center; color: #c0392b; margin: 10px 0;">
        Allergen Info: Contains chicken, soy, wheat. Cross-contact possible.
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="divider"></div>
        <?php if (!empty($kitchen_name) && $kitchen_name != 'NULL'): ?>
        Prepared by: <?php echo htmlspecialchars($kitchen_name); ?><br>
        <?php endif; ?>
        Thank you!<br>
        <strong>The Crunch Kitchen Team</strong>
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