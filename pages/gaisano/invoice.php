<?php
session_name('gaisano_session');
session_start();
include '../../db/connect.php';

/* ================================
   SAFE OUTPUT HELPER
================================ */
function e($val) {
    return htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8');
}

/* ================================
   GET ORDER ID
================================ */
$order_id = intval($_GET['order_id'] ?? 0);
if (!$order_id) {
    header("Location: add-to-cart.php");
    exit;
}

/* ================================
   FETCH ORDER
================================ */
$orderQuery = mysqli_query($connect2db, "
    SELECT o.*,
           dc.name AS customer_type_name,
           s.status_name,
           cc.con_cat AS convenience_name,
           pm.payment_method_name
    FROM orders o
    LEFT JOIN discount_categories dc ON dc.id = o.customer_type
    LEFT JOIN status s ON s.id = o.status
    LEFT JOIN convenience_category cc ON cc.id = o.convenience
    LEFT JOIN payment_method pm ON pm.id = o.payment_method
    WHERE o.id = '$order_id'
");

$order = mysqli_fetch_assoc($orderQuery);
if (!$order) die("Order not found.");

/* ================================
   FETCH ORDER ITEMS + SAUCES
================================ */
$itemsQuery = mysqli_query($connect2db, "
    SELECT 
        oi.*,
        oi.item_name AS menu_name,
        GROUP_CONCAT(s.name SEPARATOR ', ') AS selected_sauces,
        oi.sc_pwd_eligible
    FROM order_items oi
    LEFT JOIN order_item_sauces ois ON ois.order_item_id = oi.id
    LEFT JOIN sauces s ON s.id = ois.sauce_id
    WHERE oi.order_id = '$order_id'
    GROUP BY oi.id
");

/* ================================
   CALCULATE TOTALS - MATCHING CASHIER DASHBOARD LOGIC
================================ */
$items = [];
$subtotal_gross = 0;
$final_total = 0;
$discount_amount = 0;
$vatable_sales = 0;

$customer_type_id = intval($order['customer_type'] ?? 1);
$customer_type_name = strtolower($order['customer_type_name'] ?? 'regular');
$has_discount = ($customer_type_id == 2 || $customer_type_id == 3);

while ($row = mysqli_fetch_assoc($itemsQuery)) {
    $items[] = $row;
    $item_subtotal = floatval($row['subtotal']);
    $subtotal_gross += $item_subtotal;
    
    // Exact same calculation as cashier dashboard
    if ($has_discount && $row['sc_pwd_eligible']) {
        $priceExVAT = $item_subtotal / 1.12;
        $discountPerItem = $priceExVAT * 0.20;
        $discount_amount += $discountPerItem;
        $final_price = $priceExVAT - $discountPerItem;
        $final_total += $final_price;
        $vatable_sales += $final_price;
    } else {
        $final_total += $item_subtotal;
        $vatable_sales += $item_subtotal / 1.12;
    }
}

$discount_amount = round($discount_amount, 2);
$final_total = round($final_total, 2);
$subtotal_gross = round($subtotal_gross, 2);
$vatable_sales = round($vatable_sales, 2);
$vat_amount = round($final_total - $vatable_sales, 2);

// If discount wasn't calculated but should be, update the order
if ($has_discount && $discount_amount > 0) {
    mysqli_query($connect2db, "UPDATE orders SET discount_amount = '$discount_amount' WHERE id = '$order_id'");
}

/* ================================
   FORMAT ORDER INFO
================================ */
$order_num = str_pad($order_id, 5, '0', STR_PAD_LEFT);
$order_date = date('F d, Y', strtotime($order['created_at']));
$order_time = date('h:i A', strtotime($order['created_at']));

/* ================================
   DETERMINE CUSTOMER TYPE DISPLAY
================================ */
$customer_type_display = ucfirst($order['customer_type_name'] ?? 'Regular');
$is_discounted = ($has_discount && $discount_amount > 0);
$discount_label = $is_discounted ? "20% " . strtoupper($customer_type_display) . " Discount" : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice #<?php echo $order_num; ?> | The Crunch</title>
<link rel="stylesheet" href="../../css/invoice.css">
<style>
    .customer-type-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 8px;
    }
    .badge-regular {
        background: #e0e0e0;
        color: #666;
    }
    .badge-pwd, .badge-senior {
        background: #ff9800;
        color: #fff;
    }
    .discount-note {
        background: #fff3e0;
        border-left: 3px solid #ff9800;
        padding: 8px 12px;
        margin-top: 10px;
        font-size: 12px;
        color: #e65100;
    }
    .payment-method-icon {
        display: inline-block;
        margin-right: 5px;
    }
    .totals-final {
        font-size: 18px;
        font-weight: bold;
        border-top: 2px solid #333;
        margin-top: 10px;
    }
    .totals-final .amt {
        color: #d32f2f;
        font-size: 22px;
    }
    .id-number-row {
        background: #f5f5f5;
        padding: 5px 10px;
        border-radius: 4px;
        margin-top: 5px;
        font-size: 12px;
    }
</style>
</head>
<body>

<div class="page-action-bar">
    <a href="add-to-cart.php" class="btn-back">Back to Cart</a>
    <?php if($final_total > 0 && $order['payment_method_name'] != 'Paid'): ?>
    <a href="qrcode.php?order_id=<?php echo $order_id; ?>" class="btn-back">Pay with GCash</a>
    <?php endif; ?>
    <button onclick="window.print();" class="btn-back">Print Invoice</button>
</div>

<div class="invoice-card">

    <div class="inv-header">
        <h1>
            Invoice #<?php echo $order_num; ?>
            <?php if($is_discounted): ?>
            <span class="customer-type-badge badge-<?php echo $customer_type_id == 2 ? 'senior' : 'pwd'; ?>">
                <?php echo $customer_type_display; ?> (20% OFF)
            </span>
            <?php else: ?>
            <span class="customer-type-badge badge-regular">
                <?php echo $customer_type_display; ?>
            </span>
            <?php endif; ?>
        </h1>
        <div class="inv-meta">
            <div class="meta-block">
                <span class="meta-label">Date:</span> 
                <?php echo $order_date; ?>
            </div>
            <div class="meta-block">
                <span class="meta-label">Time:</span> 
                <?php echo $order_time; ?>
            </div>
            <div class="meta-block">
                <span class="meta-label">Customer Type:</span> 
                <?php echo $customer_type_display; ?>
            </div>
            <div class="meta-block">
                <span class="meta-label">Service Type:</span> 
                <?php echo e($order['convenience_name'] ?: 'Dine In'); ?>
            </div>
            <div class="meta-block">
                <span class="meta-label">Status:</span> 
                <strong style="color: <?php echo $order['status_name'] == 'Paid' ? '#4caf50' : '#ff9800'; ?>;">
                    <?php echo e($order['status_name'] ?: 'Pending'); ?>
                </strong>
            </div>
        </div>
        <?php if($is_discounted && !empty($order['discount_id_number'])): ?>
        <div class="id-number-row">
            <strong><?php echo $customer_type_display; ?> ID Number:</strong> <?php echo e($order['discount_id_number']); ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="inv-body">
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 45%;">Item</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 20%;">Price</th>
                    <th style="width: 25%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($items) > 0): ?>
                    <?php foreach($items as $item): ?>
                    <tr>
                        <td>
                            <div class="item-name"><?php echo e($item['menu_name']); ?></div>
                            <?php if(!empty($item['selected_sauces'])): ?>
                            <div class="item-sauce">
                                <span style="font-size: 11px; color: #999;">Sauces:</span> 
                                <?php echo e($item['selected_sauces']); ?>
                            </div>
                            <?php endif; ?>
                            <?php if($is_discounted && $item['sc_pwd_eligible']): ?>
                            <div class="item-sauce" style="color: #ff9800; font-size: 11px;">
                                (SC/PWD Eligible - 20% discount applied)
                            </div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center;"><?php echo intval($item['quantity']); ?></td>
                        <td>₱<?php echo number_format($item['price'], 2); ?></td>
                        <td>₱<?php echo number_format($item['subtotal'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px;">
                            No items found for this order.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="totals-wrap">
            <table class="totals-table">
                <tbody>
                    <tr>
                        <td class="lbl">Subtotal (Gross)</td>
                        <td class="val">₱<?php echo number_format($subtotal_gross, 2); ?></td>
                    </tr>
                    
                    <?php if($is_discounted && $discount_amount > 0): ?>
                    <tr style="background: #fff3e0;">
                        <td class="lbl" style="color: #e65100;">
                            Less 20% <?php echo $customer_type_display; ?> Discount
                        </td>
                        <td class="val" style="color: #e65100;">- ₱<?php echo number_format($discount_amount, 2); ?></td>
                    </tr>
                    <tr style="border-top: 1px dashed #ddd;">
                        <td class="lbl"><strong>Subtotal After Discount</strong></td>
                        <td class="val"><strong>₱<?php echo number_format($final_total, 2); ?></strong></td>
                    </tr>
                    <?php endif; ?>
                    
                    <tr>
                        <td class="lbl">VATable Sales (12%)</td>
                        <td class="val">₱<?php echo number_format($vatable_sales, 2); ?></td>
                    </tr>
                    <tr>
                        <td class="lbl">VAT Amount (12%)</td>
                        <td class="val">₱<?php echo number_format($vat_amount, 2); ?></td>
                    </tr>
                    
                    <tr class="totals-final">
                        <td class="lbl">Amount Due</td>
                        <td class="amt">₱<?php echo number_format($final_total, 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="payment-note" style="margin-top: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    Payment via <strong><?php echo e($order['payment_method_name'] ?: 'Cash'); ?></strong>
                </div>
                <?php if($order['payment_method_name'] == 'GCash'): ?>
                <div style="color: #00b4d8; font-size: 12px;">
                    QR Code Payment
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if(!$is_discounted && $customer_type_display == 'Regular'): ?>
        <div class="discount-note" style="background: #e8f5e9; border-left-color: #4caf50; color: #2e7d32;">
            <strong>Regular Customer</strong><br>
            No discount applied. VAT is already included in the item prices.
            <br><em>Tip: PWD and Senior citizens get 20% discount! Present your valid ID.</em>
        </div>
        <?php endif; ?>

        <div class="inv-footer">
            <div class="footer-thanks">
                Thank you for dining with us!
                <div class="footer-sub">The Crunch | Boneless Fried Chicken</div>
            </div>
            <div class="footer-info">
                Order #<?php echo $order_num; ?><br>
                <?php echo $order_date . ' ' . $order_time; ?><br>
                <span style="font-size: 10px;">-Quezon Avenue, Iligan City 9200 Philippines-</span>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 20px; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px;">
            Printed on: <?php echo date('F d, Y h:i A'); ?>
        </div>
    </div>
</div>

</body>
</html>