<?php
// Path to the QR code image
$image = '../../assets/qrcode.jpg';

// Check if the file exists
if (!file_exists($image)) {
    die("QR code image not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QR Code</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/qrcode.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="qr-navbar">
    <a href="add-to-cart.php" class="btn-back"> BACK TO CART</a>
</nav>

<div class="qr-card">
    <h1>QR Code</h1>
    <img src="<?php echo htmlspecialchars($image); ?>" alt="QR Code">
    <p> SCAN QR CODE TO PAY </p>
</div>

</body>
</html>