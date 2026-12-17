<?php
session_name('manager_session');
session_start();
include '../../db/connect.php';

/* =============================
   AUTH CHECK — Manager only
============================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* =============================
   TOGGLE AVAILABILITY (POST)
============================= */
$message = "";
$messageClass = "";

if (isset($_POST['toggle_availability'])) {

    $item_id = intval($_POST['item_id']);
    $new_status = intval($_POST['new_status']); // 1 = Available, 2 = Not Available

    $stmt = $connect2db->prepare(
        "UPDATE menu_items SET availability = ? WHERE id = ?"
    );
    $stmt->bind_param("ii", $new_status, $item_id);

    if ($stmt->execute()) {

        $query = $connect2db->query("
            SELECT m.item_name, ma.avab_name 
            FROM menu_items m
            JOIN menu_availability ma ON m.availability = ma.id
            WHERE m.id = $item_id
        ");

        if ($query && $query->num_rows > 0) {
            $row = $query->fetch_assoc();

            $message = htmlspecialchars($row['item_name']) . 
                       " is now set to <strong>" . 
                       htmlspecialchars($row['avab_name']) . "</strong>.";
            $messageClass = "success";
        }
    }

    $stmt->close();
}

/* =============================
   FETCH CATEGORIES (DYNAMIC)
============================= */
$categories = [];
$catQuery = mysqli_query($connect2db, "SELECT id, cat_name FROM menu_categories ORDER BY cat_name ASC");

while ($row = mysqli_fetch_assoc($catQuery)) {
    $categories[] = $row;
}

/* =============================
   FETCH MENU ITEMS BY CATEGORY
============================= */
$menuByCategory = [];

foreach ($categories as $cat) {

    $cat_id = $cat['id'];
    $cat_name = $cat['cat_name'];

    $stmt = $connect2db->prepare("
        SELECT m.*, ma.avab_name
        FROM menu_items m
        LEFT JOIN menu_availability ma ON m.availability = ma.id
        WHERE m.category_id = ?
        ORDER BY m.item_name ASC
    ");

    $stmt->bind_param("i", $cat_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $menuByCategory[$cat_name] = [];

    while ($row = $result->fetch_assoc()) {
        $menuByCategory[$cat_name][] = $row;
    }

    $stmt->close();
}

/* =============================
   FILTER
============================= */
$filter = $_GET['filter'] ?? 'all';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu Status | The Crunch</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/menu-stats.css">
</head>

<body>

<!-- HEADER -->
<div class="menu-header">
    <h1>Menu Status - Manager</h1>
    <div class="header-links">
        <a href="manager.php">Manager</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="menu-container">

<!-- MESSAGE -->
<?php if ($message !== ""): ?>
<div class="msg <?php echo $messageClass; ?>">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<!-- CATEGORY FILTER -->
<div class="filter-bar">
    <a href="?filter=all" class="filter-btn <?php if ($filter === 'all') echo 'active'; ?>">All</a>

    <?php foreach ($categories as $cat): ?>
        <a href="?filter=<?php echo urlencode($cat['cat_name']); ?>"
           class="filter-btn <?php if ($filter === $cat['cat_name']) echo 'active'; ?>">
           <?php echo ucfirst($cat['cat_name']); ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- MENU DISPLAY -->
<?php foreach ($menuByCategory as $cat => $items): ?>

<?php if ($filter !== 'all' && $filter !== $cat) continue; ?>
<?php if (empty($items)) continue; ?>

<div class="category-section">
    <h2 class="category-title"><?php echo ucfirst($cat); ?></h2>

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
                    <div class="no-image">No Image</div>
                <?php endif; ?>

                <?php
                    $statusLabel = $item['avab_name'] ?? 'Available';

                    // Use SAME logic as your sauces (category-based)
                    if (!$isAvailable && strtolower($cat) === 'drinks') {
                        $statusLabel = 'Out of Stock';
                    }
                ?>

                <span class="avail-badge <?php echo $isAvailable ? 'badge-available' : 'badge-unavailable'; ?>">
                    <?php echo htmlspecialchars($statusLabel); ?>
                </span>
            </div>

            <div class="card-body">
                <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                <p class="card-price">₱<?php echo number_format($item['price'], 2); ?></p>

                <?php if (!empty($item['description'])): ?>
                    <p class="card-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                <?php endif; ?>

                <form method="POST" class="toggle-form">
                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                    <input type="hidden" name="new_status" value="<?php echo $isAvailable ? 2 : 1; ?>">

                    <button type="submit" name="toggle_availability"
                        class="btn-toggle <?php echo $isAvailable ? 'btn-mark-unavail' : 'btn-mark-avail'; ?>">
                        <?php echo $isAvailable ? 'Mark as Not Available' : 'Mark as Available'; ?>
                    </button>
                </form>

            </div>

        </div>

    <?php endforeach; ?>
    </div>
</div>

<?php endforeach; ?>

<!-- EMPTY STATE -->
<?php
$totalItems = 0;
foreach ($menuByCategory as $cat => $items) {
    if ($filter === 'all' || $filter === $cat) {
        $totalItems += count($items);
    }
}
if ($totalItems === 0):
?>
<p class="no-items">No menu items available yet.</p>
<?php endif; ?>

</div>

</body>
</html>