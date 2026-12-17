<?php
session_name('admin_session');
session_start();
include '../../db/connect.php';



/* =============================
   AUTO-CREATE TABLE IF NOT EXISTS
============================= */
$createTable = "
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    picture VARCHAR(255) DEFAULT NULL,
    category_id INT DEFAULT NULL,
    sauces VARCHAR(500) DEFAULT NULL,
    dips VARCHAR(500) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    availability TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES menu_categories(id)
)";
mysqli_query($connect2db, $createTable);

/* =============================
   HANDLE PICTURE UPLOAD
============================= */
function handleUpload($fileInput) {
    $uploadDir = '../../uploads/menu/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($fileInput) && $fileInput['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($ext, $allowed)) {
            return null;
        }

        $filename = uniqid('menu_') . '.' . $ext;
        $target = $uploadDir . $filename;

        if (move_uploaded_file($fileInput['tmp_name'], $target)) {
            return 'uploads/menu/' . $filename;
        }
    }
    return null;
}

/* =============================
   MESSAGES
============================= */
$msg = "";
$msgClass = "";

/* =============================
   FETCH CATEGORIES
============================= */
$catQuery = mysqli_query($connect2db, "SELECT * FROM menu_categories ORDER BY cat_name ASC");
$categories = [];
while($row = mysqli_fetch_assoc($catQuery)){
    $categories[] = $row;
}

/* =============================
   CREATE — Add Menu Item
============================= */
if (isset($_POST['add_item'])) {
    $name        = mysqli_real_escape_string($connect2db, trim($_POST['name']));
    $price       = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $sauces      = mysqli_real_escape_string($connect2db, trim($_POST['sauces']));
    $dips        = mysqli_real_escape_string($connect2db, trim($_POST['dips']));
    $desc        = mysqli_real_escape_string($connect2db, trim($_POST['description']));
    $availability = intval($_POST['availability']); // 1 = Available, 2 = Unavailable

    $picturePath = handleUpload($_FILES['picture']);

    if ($name === '') {
        $msg = "Item name is required.";
        $msgClass = "error";
    } else {
        $picVal = $picturePath ? "'$picturePath'" : "NULL";

        $sql = "INSERT INTO menu_items (item_name, price, picture, category_id, sauces, dips, description, availability)
                VALUES ('$name', '$price', $picVal, '$category_id', '$sauces', '$dips', '$desc', '$availability')";

        if (mysqli_query($connect2db, $sql)) {
            $msg = "Menu item added successfully!";
            $msgClass = "success";
        } else {
            $msg = "Error: " . mysqli_error($connect2db);
            $msgClass = "error";
        }
    }
}

/* =============================
   UPDATE — Edit Menu Item
============================= */
if (isset($_POST['update_item'])) {
    $id          = intval($_POST['item_id']);
    $name        = mysqli_real_escape_string($connect2db, trim($_POST['item_name']));
    $price       = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $sauces      = mysqli_real_escape_string($connect2db, trim($_POST['sauces']));
    $dips        = mysqli_real_escape_string($connect2db, trim($_POST['dips']));
    $desc        = mysqli_real_escape_string($connect2db, trim($_POST['description']));
    $availability = intval($_POST['availability']);

    $picturePath = handleUpload($_FILES['picture']);

    $pictureSql = "";
    if ($picturePath) {
        $pictureSql = ", picture='$picturePath'";
    }

    $sql = "UPDATE menu_items SET
                item_name='$name',
                price='$price',
                category_id='$category_id',
                sauces='$sauces',
                dips='$dips',
                description='$desc',
                availability='$availability'
                $pictureSql
            WHERE id='$id'";

    if (mysqli_query($connect2db, $sql)) {
        $msg = "Menu item updated!";
        $msgClass = "success";
    } else {
        $msg = "Error: " . mysqli_error($connect2db);
        $msgClass = "error";
    }
}

/* =============================
   DELETE — Remove Menu Item
============================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $row = mysqli_fetch_assoc(mysqli_query($connect2db, "SELECT picture FROM menu_items WHERE id='$id'"));
    if ($row && $row['picture'] && file_exists('../' . $row['picture'])) {
        unlink('../' . $row['picture']);
    }

    if (mysqli_query($connect2db, "DELETE FROM menu_items WHERE id='$id'")) {
        $msg = "Item deleted.";
        $msgClass = "success";
    } else {
        $msg = "Error: " . mysqli_error($connect2db);
        $msgClass = "error";
    }
}

/* =============================
   READ — Fetch All Menu Items
============================= */
$menuQuery = mysqli_query($connect2db,
    "SELECT mi.*, mc.cat_name AS category_name
     FROM menu_items mi
     LEFT JOIN menu_categories mc ON mi.category_id = mc.id
     ORDER BY mc.cat_name, mi.item_name ASC"
);

/* =============================
   EDIT MODE — Load item for editing
============================= */
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editResult = mysqli_query($connect2db, "SELECT * FROM menu_items WHERE id='$editId'");
    $editItem = mysqli_fetch_assoc($editResult);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | The Crunch</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/admin-dash.css">
</head>
<body>

<div class="admin-header">
    <h1>Admin Dashboard</h1>
    <div class="header-links">
        <a href="sales-report.php">Sales Report</a>
        <a href="manage-dash.php">Manage Accounts</a>
        <a href="user-log.php">User Logs</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    </div>
</div>

<div class="admin-container">

<?php if ($msg !== ""): ?>
<div class="msg <?php echo $msgClass; ?>">
    <?php echo $msg; ?>
</div>
<?php endif; ?>

<div class="form-section">
    <h2><?php echo $editItem ? 'Edit Menu Item' : 'Add New Menu Item'; ?></h2>

    <form method="POST" enctype="multipart/form-data">

        <?php if ($editItem): ?>
        <input type="hidden" name="item_id" value="<?php echo $editItem['id']; ?>">
        <?php endif; ?>

        <div class="form-grid">

            <div class="form-group">
                <label>Item Name</label>
                <input type="text" name="<?php echo $editItem ? 'item_name' : 'name'; ?>" placeholder="e.g. Crispy Chicken"
                    value="<?php echo $editItem ? htmlspecialchars($editItem['item_name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Price (₱)</label>
                <input type="number" name="price" step="0.01" min="0" placeholder="0.00"
                    value="<?php echo $editItem ? $editItem['price'] : ''; ?>" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"
                            <?php if ($editItem && $editItem['category_id'] == $cat['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($cat['cat_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Picture</label>
                <input type="file" name="picture" accept="image/*">
                <?php if ($editItem && $editItem['picture']): ?>
                <small>Current: <?php echo basename($editItem['picture']); ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Sauces</label>
                <input type="text" name="sauces" placeholder="e.g. Ketchup, Mayo, BBQ"
                    value="<?php echo $editItem ? htmlspecialchars($editItem['sauces']) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Dips</label>
                <input type="text" name="dips" placeholder="e.g. Ranch, Cheese, Garlic"
                    value="<?php echo $editItem ? htmlspecialchars($editItem['dips']) : ''; ?>">
            </div>

            <div class="form-group">
                <label>Availability</label>
                <select name="availability" required>
                    <option value="1" <?php if($editItem && $editItem['availability']==1) echo 'selected'; ?>>Available</option>
                    <option value="2" <?php if($editItem && $editItem['availability']==2) echo 'selected'; ?>>Unavailable</option>
                </select>
            </div>

        </div>

        <div class="form-group full">
            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Short description of the item..."><?php echo $editItem ? htmlspecialchars($editItem['description']) : ''; ?></textarea>
        </div>

        <div class="form-actions">
            <?php if ($editItem): ?>
            <button type="submit" name="update_item">Update Item</button>
            <a href="admin-dash.php" class="btn-cancel">Cancel</a>
            <?php else: ?>
            <button type="submit" name="add_item">Add Item</button>
            <?php endif; ?>
        </div>

    </form>
</div>

<div class="table-section">
    <h2>Menu Items</h2>

    <?php if (mysqli_num_rows($menuQuery) === 0): ?>
    <p class="no-items">No menu items yet. Add one above!</p>
    <?php else: ?>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Picture</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Sauces</th>
                <th>Dips</th>
                <th>Availability</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($item = mysqli_fetch_assoc($menuQuery)): ?>
            <tr>
                <td class="td-picture">
                    <?php if ($item['picture']): ?>
                    <img src="../../<?php echo htmlspecialchars($item['picture']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                    <?php else: ?>
                    <span class="no-img">No Image</span>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                <td>₱<?php echo number_format($item['price'], 2); ?></td>
                <td><span class="badge"><?php echo htmlspecialchars($item['category_name']); ?></span></td>
                <td><?php echo htmlspecialchars($item['sauces'] ?: '—'); ?></td>
                <td><?php echo htmlspecialchars($item['dips'] ?: '—'); ?></td>
                <td><?php echo $item['availability']==1 ? 'Available' : 'Unavailable'; ?></td>
                <td class="td-desc"><?php echo htmlspecialchars($item['description'] ?: '—'); ?></td>
                <td class="td-actions">
                    <a href="admin-dash.php?edit=<?php echo $item['id']; ?>" class="btn-edit">Edit</a>
                    <a href="admin-dash.php?delete=<?php echo $item['id']; ?>" class="btn-delete"
                       onclick="return confirm('Delete this item?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>

    <?php endif; ?>
</div>

</div>

</body>
</html>