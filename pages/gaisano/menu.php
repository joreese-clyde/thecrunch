<?php
session_name('gaisano_session');
session_start();
include '../../db/connect.php';
/* =============================
   CART INIT
============================= */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =============================
   FOOD CATEGORIES (FOR SAUCES)
============================= */
$foodCategories = ['bundle meals', 'rice meals', 'burger meals', 'sides'];

/* =============================
   HANDLE ADD TO CART
============================= */
$message = "";
$messageClass = "";
/* =============================
  DERE LABAY ANG ADD TO CART FUNCTION
============================= */
if (isset($_POST['add_to_cart'])) {

    $itemId = intval($_POST['item_id']);
    $qty = max(1, intval($_POST['qty']));

    $stmt = $connect2db->prepare("
        SELECT mi.*, mc.cat_name, ma.avab_name
        FROM menu_items mi
        LEFT JOIN menu_categories mc ON mc.id = mi.category_id
        LEFT JOIN menu_availability ma ON mi.availability = ma.id
        WHERE mi.id = ?
        LIMIT 1
    ");

    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();

    if ($item) {
        if ($item['availability'] != 1) {
            $message = "Item is not available.";
            $messageClass = "error";
        } else {
            $isFood = in_array(strtolower($item['cat_name']), $foodCategories);
            
            $selectedSauces = [];
            if ($isFood && !empty($_POST['sauces'])) {
                $selectedSauces = array_map('intval', $_POST['sauces']);
            }
            
            $cartKey = $itemId . '_' . md5(implode('-', $selectedSauces));
            
            if (isset($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['qty'] += $qty;
            } else {
                $_SESSION['cart'][$cartKey] = [
                    'id' => $item['id'],
                    'name' => $item['item_name'],
                    'price' => $item['price'],
                    'picture' => $item['picture'],
                    'qty' => $qty,
                    'sauces' => $selectedSauces,
                    'description' => $item['description'],
                    'category_name' => $item['cat_name'], // Add this line
                    'is_food' => $isFood // Add this line
                ];
            }

            $message = htmlspecialchars($item['item_name']) . " added to cart!";
            $messageClass = "success";
        }
    }

    $stmt->close();
}

/* =============================
   LOAD DATA
============================= */

// Cart count
$cartCount = array_sum(array_column($_SESSION['cart'], 'qty'));

// Categories
$categories = [];
$catResult = mysqli_query($connect2db, "SELECT * FROM menu_categories ORDER BY cat_name ASC");

while ($cat = mysqli_fetch_assoc($catResult)) {
    $categories[$cat['id']] = $cat;
}

// Menu items per category
$menuByCategory = [];

foreach ($categories as $catId => $cat) {

    $result = mysqli_query($connect2db, "
        SELECT mi.*, ma.avab_name
        FROM menu_items mi
        LEFT JOIN menu_availability ma ON mi.availability = ma.id
        WHERE mi.category_id = $catId
        ORDER BY mi.item_name ASC
    ");

    $menuByCategory[$catId] = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $menuByCategory[$catId][] = $row;
    }
}

// Sauces
$allSauces = [];
$sauceResult = mysqli_query($connect2db, "SELECT * FROM sauces ORDER BY name ASC");

while ($s = mysqli_fetch_assoc($sauceResult)) {
    $allSauces[] = $s;
}

$filter = $_GET['filter'] ?? 'all';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu | The Crunch</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/menu.css">
</head>

<body>

<!-- HEADER -->
<div class="menu-header">
    <h1>The Crunch Menu</h1>
    <div class="header-links">
        <a class="dashboard-link" href="dashboard.php">Dashboard</a>
        <a class="cart-link" href="add-to-cart.php">
            Cart <span class="cart-badge"><?php echo $cartCount; ?></span>
        </a>
    </div>
</div>

<!-- MESSAGE -->
<?php if ($message): ?>
<div class="msg <?php echo $messageClass; ?>">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<div class="menu-container">

<!-- FILTER -->
<div class="filter-bar">
    <a href="?filter=all"
       class="filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>">
        All
    </a>

    <?php foreach ($categories as $catId => $cat): ?>
        <a href="?filter=<?php echo $catId; ?>"
           class="filter-btn <?php echo $filter == $catId ? 'active' : ''; ?>">
           <?php echo htmlspecialchars(ucwords($cat['cat_name'])); ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- MENU -->
<?php foreach ($menuByCategory as $catId => $items):

    if ($filter !== 'all' && $filter != $catId) continue;
    if (empty($items)) continue;

    $catName = $categories[$catId]['cat_name'];
    $hasSauces = in_array(strtolower($catName), $foodCategories) && !empty($allSauces);
?>

<div class="category-section">
    <h2 class="category-title">
        <?php echo htmlspecialchars(ucwords($catName)); ?>
    </h2>

    <div class="menu-grid">
    <?php foreach ($items as $item):

        $isAvailable = ($item['availability'] == 1);
    ?>

    <div class="menu-card <?php echo !$isAvailable ? 'card-unavailable' : ''; ?>">

        <div class="card-image">
            <?php if (!empty($item['picture'])): ?>
                <img src="../../<?php echo htmlspecialchars($item['picture']); ?>"
                     alt="<?php echo htmlspecialchars($item['item_name']); ?>">
            <?php else: ?>
                <div class="no-image">Photo Unavailable</div>
            <?php endif; ?>

            <span class="avail-badge <?php echo $isAvailable ? 'badge-available' : 'badge-unavailable'; ?>">
                <?php echo htmlspecialchars($item['avab_name'] ?? 'Available'); ?>
            </span>
        </div>

        <div class="card-body">
            <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>

            <!-- Show Description -->
            <?php if (!empty($item['description'])): ?>
                <p class="card-description"><?php echo htmlspecialchars($item['description']); ?></p>
            <?php endif; ?>

            <p class="card-price">₱<?php echo number_format($item['price'], 2); ?></p>

            <form method="POST" class="add-form">
                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">

                <?php if ($hasSauces): ?>
                <div class="sauce-selection">
                    <label class="sauce-label">Choose Sauces:</label>

                    <div class="sauce-options">
                        <?php foreach ($allSauces as $sauce): ?>
                            <label class="sauce-checkbox">
                                <input type="checkbox"
                                       name="sauces[]"
                                       value="<?php echo $sauce['id']; ?>">
                                <?php echo htmlspecialchars($sauce['name']); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="qty-row">
                    <label>Qty:</label>
                    <input type="number" name="qty" value="1" min="1">
                </div>

                <button type="submit" name="add_to_cart"
                        class="btn-add"
                        <?php echo !$isAvailable ? 'disabled' : ''; ?>>
                    <?php
                        $btnText = $isAvailable ? 'Add to Cart' : 'Unavailable';

                        if (!$isAvailable && strtolower($catName) === 'drinks') {
                            $btnText = 'Out of Stock';
                        }
                    ?>

                    <?php echo $btnText; ?>
                </button>
            </form>
        </div>

    </div>

    <?php endforeach; ?>
    </div>
</div>

<?php endforeach; ?>

</div>
</body>
</html>