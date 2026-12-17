<?php
session_name('gaisano_session');
session_start();
include '../../db/connect.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
$message = "";
if (isset($_POST['add_to_cart'])) {
    $itemId = intval($_POST['item_id']);
    $qty = max(1, intval($_POST['qty']));
    
    // Get item details from database
    $stmt = $connect2db->prepare("SELECT * FROM menu_items WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    
    if ($item) {
        $cartKey = $itemId;
        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'id' => $item['id'],
                'name' => $item['item_name'],
                'price' => $item['price'],
                'picture' => $item['picture'],
                'qty' => $qty
            ];
        }
        $message = htmlspecialchars($item['item_name']) . " added to cart!";
    }
    $stmt->close();
}

// Cart count
$cartCount = array_sum(array_column($_SESSION['cart'], 'qty'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | The Crunch</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet" href="../../css/dashboard.css">

</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="navbar-brand">
        <img src="../../assets/thecrunch.jpg" alt="Logo">
        THE CRUNCH
    </a>

    <div class="navbar-right">
        <a href="menu.php" class="navbar-order-btn">ORDER NOW!</a>
    </div>
</nav>

<!-- Message Display -->
<?php if ($message): ?>
<div class="cart-message" id="cartMessage">
    <?php echo $message; ?>
</div>
<script>
    setTimeout(() => {
        document.getElementById('cartMessage').style.display = 'none';
    }, 3000);
</script>
<?php endif; ?>

<div class="main-content">
    <div class="center-text">
        <div class="text-container">
            <h1>FIRST ever BONELESS FRIED CHICKEN in Iligan - CRUNCHY, YUMMY, nakaka-ADIK tlaga. Sarap balik-balikan!</h1>
            <p>ONCE YOU GO CRUNCH, YOU'LL CRAVE MORE!</p>
        </div>
        <div class="portrait-boxes">
            <div class="portrait-box">
                <img src="../../assets/1.jpg" alt="Product 1">
            </div>
            <div class="portrait-box">
                <img src="../../assets/katandjames.jpg" alt="Product 2">
            </div>
            <div class="portrait-box">
                <img src="../../assets/1crunch.jpg" alt="Product 3">
            </div>
            <div class="portrait-box">
                <img src="../../assets/2.jpg" alt="Product 4">
            </div>
            <div class="portrait-box">
                <img src="../../assets/3.jpg" alt="Product 5">
            </div>
            <div class="portrait-box">
                <img src="../../assets/4.jpg" alt="Product 6">
            </div>
        </div>
    </div>
</div>





<!-- ABOUT / HERO SECTION -->
<section class="about-crunch">
    <div class="about-container">
        
        <!-- LEFT: LOGO -->
        <div class="about-logo">
            <img src="../../assets/thecrunch.jpg" alt="The Crunch Logo">
        </div>

        <!-- RIGHT: TEXT -->
        <div class="about-text">
            <h2>WELCOME TO THE CRUNCH</h2>
            <p>
                Welcome to The Crunch, Iligan’s home of irresistibly crispy boneless fried chicken.
                Our menu brings you your favorite comfort bites with a crunchy twist—featuring
                signature chicken, flavorful meals, savory sides, and refreshing drinks.
            </p>

            <p>
                Indulge in perfectly seasoned chicken, fried to golden perfection and paired with
                rich sauces that keep you craving for more. Whether dining in, taking out, or ordering
                delivery—we serve every bite hot, fresh, and satisfying.
            </p>
        </div>

    </div>
</section>







<div class="menu-section">

  <!-- Featured Menu -->
  <div class="featured-menu-box">
  <div class="section-header">
    <h2>Featured Menu</h2>
    <a href="menu.php">View All</a>
  </div>

  <div class="menu-grid">
    <div class="menu-box">
      <img src="../../assets/BUNDLE A.jpg" alt="Bundle Meals">
      <p>BUNDLE A</p>
      <button class="view-bundle-btn" onclick="showBundleModal()">View Details</button>
    </div>

    <div class="menu-box">
      <img src="../../assets/Chicken.jpg" alt="Bundle Meals">
      <p>CHICKEN BUNDLE</p>
      <button class="view-bundle-btn" onclick="showChickenBundleModal()">View Details</button>
    </div>

    <div class="menu-box">
      <img src="../../assets/Blueberry.webp" alt="Fruit Soda">
      <p>Blueberry</p>
      <button class="view-bundle-btn" onclick="showBlueberryModal()">View Details</button>
    </div>

    <div class="menu-box">
      <img src="../../assets/Twister Fries.webp" alt="Sides">
      <p>Twister Fries</p>
      <button class="view-bundle-btn" onclick="showTwisterFriesModal()">View Details</button>
    </div>
  </div>
  </div>

  <!-- Bestsellers -->
  <div class="section-header">
    <h2>Best Sellers</h2>
    <a href="menu.php">View All</a>
  </div>

  <div class="menu-grid">
    <div class="menu-box">
      <img src="../../assets/The Crunch Aloha Burger.jpg" alt="Burger Meals">
      <p>The Crunch Aloha Burger</p>
      <button class="view-bundle-btn" onclick="showAlohaBurgerModal()">View Details</button>
    </div>

    <div class="menu-box">
      <img src="../../assets/Chicken Shots Rice & Beverage.webp" alt="Rice Meals">
      <p>Chicken Shots Rice & Beverage</p>
      <button class="view-bundle-btn" onclick="showFamilyBoxModal()">View Details</button>
    </div>

    <div class="menu-box">
      <img src="../../assets/Ice Choco Float.jpg" alt="Float Drinks">
      <p>Iced Choco Float</p>
      <button class="view-bundle-btn" onclick="showBurgerSteakModal()">View Details</button>
    </div>

    <div class="menu-box">
      <img src="../../assets/The Crunch Burger Combo.jpg" alt="Burger Meals">
      <p>The Crunch Burger Combo</p>
      <button class="view-bundle-btn" onclick="showComboMealModal()">View Details</button>
    </div>
  </div>

</div>








<div class="three-box-section">
    <div class="three-box-container">

        <!-- BOX 1 -->
        <div class="info-box">
            <img src="../../assets/1.jpg" alt="Order Online">
            <div class="info-content">
                <h3>Order Online</h3>
                <p>Order your favorite meals anytime, anywhere with just a few clicks.</p>
                <a href="menu.php" class="info-btn">Order Now</a>
            </div>
        </div>

        <!-- BOX 2 -->
        <div class="info-box">
            <img src="../../assets/katandjames.jpg" alt="Founder">
            <div class="info-content">
                <h3>Founder</h3>
                <p>The Crunch and our journey to bring you the best boneless fried chicken in Iligan.</p>
                <a href="#" class="info-btn" onclick="showAboutModal(); return false;">Learn More</a>
            </div>
        </div>

        <!-- BOX 3 -->
        <div class="info-box">
            <img src="../../assets/3.jpg" alt="Promos">
            <div class="info-content">  
                <h3>Hot Deals</h3>
                <p>Check out our latest promos and discounts available today.</p>
                <a href="#" class="info-btn" onclick="showPromoModal(); return false;">See Promos</a>
            </div>
        </div>

    </div>
</div>
<footer>
    &copy; <?php echo date('Y'); ?> 
    <span>The Crunch Ordering System</span>. All Rights Reserved.
    <div style="margin-top: 0px; display: flex; justify-content: space-between; align-items: center;">
        <a href="https://www.bing.com/maps/search?v=2&pc=FACEBK&mid=8100&mkt=en-US&FORM=FBKPL1&q=74+Manuel+L.+Quezon+Ave%2C+Iligan+City%2C+Philippines%2C+9200&cp=8.228479%7E124.241845&lvl=16&style=r" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; color: #ffffff; text-decoration: none; padding: 8px 15px; background: rgba(255,255,255,0.1); border-radius: 20px; transition: all 0.3s ease;">
            <i class="fas fa-map-marked-alt" style="font-size: 18px;"></i>
            <span style="font-family: 'Poppins', sans-serif; font-size: 12px; font-weight: 500;">View Our Locations</span>
        </a>
        <div style="display: inline-flex; align-items: center; gap: 8px; color: #ffffff; padding: 8px 15px; background: rgba(255,255,255,0.1); border-radius: 20px;">
            <i class="fas fa-phone" style="font-size: 18px;"></i>
            <span style="font-family: 'Poppins', sans-serif; font-size: 12px; font-weight: 500;">Hotline: 0952 487 7082</span>
        </div>
    </div>
</footer>

<!-- About Us Modal -->
<div id="aboutModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeAboutModal()">&times;</span>
        <h2>Kat and James</h2>
        <div class="modal-body">
            <div class="modal-image-container">
                <img src="../../assets/katjames.jpg" alt="About The Crunch" class="modal-image">
            </div>
            <div class="modal-section">
                <h3>Our Story</h3>
                <p>Boneless Fried Chicken was started by couple Joel and Kat (often referred to as Joel Javier and Katrina “Kat” Ermino) during the COVID‑19 pandemic in 2020 in Las Piñas City, Philippines. They began the brand by creating different flavored boneless fried chicken to sell locally.</p>
                <p>Our commitment to quality and innovation has made us a beloved destination for chicken lovers. We take pride in serving you the crunchiest, most delicious boneless fried chicken that will keep you coming back for more.</p>
            </div>
            <div class="modal-section">
                <h3>About Them</h3>
                <ul>
                    <li>Joel & Kat are also content creators / influencers on social media who promoted the business through their online platforms while growing the brand. They expanded The Crunch through franchising, offering packages for entrepreneurs to open their own outlets under the brand.</li>
                    
                </ul>
            </div>
            <div class="modal-section">
                <h3>Our Promise</h3>
                <p>At The Crunch, every bite is a memorable experience. We promise to deliver not just great food, but great moments shared with family and friends. Once you go crunch, you'll crave more!</p>
            </div>
        </div>
    </div>
</div>

<!-- Promo Modal -->
<div id="promoModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closePromoModal()">&times;</span>
        <h2>Hot Deals & Promos</h2>
        <div class="modal-body">
            <div class="promo-item">
                <div class="promo-header">
                    <h3>🔥 Crunchy Combo Meal</h3>
                    <span class="promo-price">₱199</span>
                </div>
                <p>Get 6 pieces of our signature boneless fried chicken with 2 rice and 2 regular drinks. Perfect for sharing!</p>
                <p class="promo-savings">Save ₱50!</p>
            </div>
            
            <div class="promo-item">
                <div class="promo-header">
                    <h3>🎉 Family Feast Bundle</h3>
                    <span class="promo-price">₱599</span>
                </div>
                <p>18 pieces boneless chicken, 6 rice, 6 drinks, and 1 free dessert. The ultimate family meal!</p>
                <p class="promo-savings">Save ₱150!</p>
            </div>
            
            <div class="promo-item">
                <div class="promo-header">
                    <h3>⭐ Student Special</h3>
                    <span class="promo-price">₱89</span>
                </div>
                <p>3 pieces boneless chicken with rice and drink. Just show your student ID to avail!</p>
                <p class="promo-savings">Available daily, 10AM-3PM</p>
            </div>
            
            <div class="promo-item">
                <div class="promo-header">
                    <h3>🍗 Bucket of Crunch</h3>
                    <span class="promo-price">₱349</span>
                </div>
                <p>12 pieces of our crispy boneless fried chicken. Best for parties and gatherings!</p>
                <p class="promo-savings">Includes free dipping sauce!</p>
            </div>
            
            <div class="promo-note">
                <p><strong>Note:</strong> All prices are for dine-in and takeout. Delivery charges may apply. Promos cannot be combined with other discounts.</p>
            </div>
        </div>
    </div>
</div>

<!-- Bundle Modal -->
<div id="bundleModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeBundleModal()">&times;</span>
        <h2>BUNDLE A</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/BUNDLE A.jpg" alt="BUNDLE A">
                    <h3>BUNDLE A</h3>
                    <p>6 pieces boneless chicken + 2 rice + drinks</p>
                    <p class="bundle-price">₱1,233.60</p>
                    <p class="featured-badge"> Featured Menu</p>
                    <p class="featured-description">Perfect value meal for small groups! Our most balanced bundle that satisfies both cravings and budget.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chicken Bundle Modal -->
<div id="chickenBundleModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeChickenBundleModal()">&times;</span>
        <h2>CHICKEN BUNDLE</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/Chicken.jpg" alt="CHICKEN BUNDLE">
                    <h3>CHICKEN BUNDLE</h3>
                    <p>Family pack with 24 pieces chicken + sides</p>
                    <p class="bundle-price">₱573.60</p>
                    <p class="featured-badge"> Featured Menu</p>
                    <p class="featured-description">Our bestselling family pack! Perfect for celebrations and gatherings with loved ones.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Twister Fries Modal -->
<div id="twisterFriesModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeTwisterFriesModal()">&times;</span>
        <h2>Twister Fries</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/Twister Fries.webp" alt="Twister Fries">
                    <h3>Twister Fries</h3>
                    <p>Crispy, spiral-cut fried potatoes with special seasoning</p>
                    <p class="bundle-price">₱224.40</p>
                    <p class="featured-badge"> Featured Menu</p>
                    <p class="featured-description">Our unique twist on classic fries! Fun to eat and addictive - customers can't get enough!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Blueberry Modal -->
<div id="blueberryModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeBlueberryModal()">&times;</span>
        <h2>Blueberry Fruit Soda</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/Blueberry.webp" alt="Blueberry">
                    <h3>Blueberry Fruit Soda</h3>
                    <p>Refreshing blueberry-flavored fruit soda with real fruit extracts</p>
                    <p class="bundle-price">₱89</p>
                    <p class="featured-badge"> Featured Menu</p>
                    <p class="featured-description">Our refreshing fruit soda that perfectly complements our crispy chicken! A customer favorite.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Aloha Burger Modal -->
<div id="alohaBurgerModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeAlohaBurgerModal()">&times;</span>
        <h2>The Crunch Aloha Burger</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/The Crunch Aloha Burger.jpg" alt="Aloha Burger">
                    <h3>The Crunch Aloha Burger</h3>
                    <p>Juicy burger with pineapple slice, special sauce, and our signature crunch coating</p>
                    <p class="bundle-price">₱170.40</p>
                    <p class="bestseller-badge"> Bestseller</p>
                    <p class="bestseller-description">Our #1 selling burger! The perfect blend of sweet and savory that keeps customers coming back!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Family Box Modal -->
<div id="familyBoxModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeFamilyBoxModal()">&times;</span>
        <h2>Chicken Shots Rice & Beverage</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/Chicken Shots Rice & Beverage.webp" alt="Chicken Shots">
                    <h3>Chicken Shots Rice & Beverage</h3>
                    <p>6 pieces of our signature chicken shots served with steamed rice and your choice of drink</p>
                    <p class="bundle-price">₱215.20</p>
                    <p class="bestseller-badge"> Bestseller</p>
                    <p class="bestseller-description">Our most ordered rice meal! Bite-sized chicken pieces that are perfectly crispy and flavorful.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Burger Steak Modal -->
<div id="burgerSteakModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeBurgerSteakModal()">&times;</span>
        <h2>Iced Choco Float</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/Ice Choco Float.jpg" alt="Iced Choco Float">
                    <h3>Iced Choco Float</h3>
                    <p>Cold chocolate drink topped with vanilla ice cream and chocolate drizzle</p>
                    <p class="bundle-price">₱89</p>
                    <p class="bestseller-badge"> Bestseller</p>
                    <p class="bestseller-description">Our bestselling drink! The perfect treat to cool down and satisfy your sweet tooth cravings.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Combo Meal Modal -->
<div id="comboMealModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeComboMealModal()">&times;</span>
        <h2>The Crunch Burger Combo</h2>
        <div class="modal-body">
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="../../assets/The Crunch Burger Combo.jpg" alt="Crunch Burger Combo">
                    <h3>The Crunch Burger Combo</h3>
                    <p>Our signature burger with fries and drink - the complete meal deal</p>
                    <p class="bundle-price">₱199</p>
                    <p class="bestseller-badge"> Bestseller</p>
                    <p class="bestseller-description">The ultimate value combo! Everything you need in one meal - our customers' top choice!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="social-icons">
    <p class="follow-us-text">Follow us on</p>
    <a href="https://www.instagram.com/the_crunch_iligan/" target="_blank" class="social-icon">
        <i class="fab fa-instagram"></i>
    </a>
    <a href="https://www.facebook.com/profile.php?id=61577381272728" target="_blank" class="social-icon">
        <i class="fab fa-facebook"></i>
    </a>
    <a href="https://www.bing.com/maps/search?v=2&pc=FACEBK&mid=8100&mkt=en-US&FORM=FBKPL1&q=74+Manuel+L.+Quezon+Ave%2C+Iligan+City%2C+Philippines%2C+9200&cp=8.228479%7E124.241845&lvl=16&style=r" target="_blank" class="social-icon" title="View Our Locations">
        <i class="fas fa-map-marked-alt"></i>
    </a>
</div>

<script>
const slides = document.querySelectorAll('.bg-slideshow .slide');
let current = 0;

setInterval(() => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
}, 3000);

// Modal functions
function showAboutModal() {
    document.getElementById('aboutModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeAboutModal() {
    document.getElementById('aboutModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function showPromoModal() {
    document.getElementById('promoModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closePromoModal() {
    document.getElementById('promoModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const aboutModal = document.getElementById('aboutModal');
    const promoModal = document.getElementById('promoModal');
    const bundleModal = document.getElementById('bundleModal');
    const chickenBundleModal = document.getElementById('chickenBundleModal');
    const twisterFriesModal = document.getElementById('twisterFriesModal');
    const blueberryModal = document.getElementById('blueberryModal');
    const alohaBurgerModal = document.getElementById('alohaBurgerModal');
    const familyBoxModal = document.getElementById('familyBoxModal');
    const burgerSteakModal = document.getElementById('burgerSteakModal');
    const comboMealModal = document.getElementById('comboMealModal');
    
    if (event.target == aboutModal) {
        closeAboutModal();
    }
    if (event.target == promoModal) {
        closePromoModal();
    }
    if (event.target == bundleModal) {
        closeBundleModal();
    }
    if (event.target == chickenBundleModal) {
        closeChickenBundleModal();
    }
    if (event.target == twisterFriesModal) {
        closeTwisterFriesModal();
    }
    if (event.target == blueberryModal) {
        closeBlueberryModal();
    }
    if (event.target == alohaBurgerModal) {
        closeAlohaBurgerModal();
    }
    if (event.target == familyBoxModal) {
        closeFamilyBoxModal();
    }
    if (event.target == burgerSteakModal) {
        closeBurgerSteakModal();
    }
    if (event.target == comboMealModal) {
        closeComboMealModal();
    }
}

// Bundle modal functions
function showBundleModal() {
    document.getElementById('bundleModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeBundleModal() {
    document.getElementById('bundleModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Chicken Bundle modal functions
function showChickenBundleModal() {
    document.getElementById('chickenBundleModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeChickenBundleModal() {
    document.getElementById('chickenBundleModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Twister Fries modal functions
function showTwisterFriesModal() {
    document.getElementById('twisterFriesModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeTwisterFriesModal() {
    document.getElementById('twisterFriesModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Blueberry modal functions
function showBlueberryModal() {
    document.getElementById('blueberryModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeBlueberryModal() {
    document.getElementById('blueberryModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Bestseller modal functions
function showAlohaBurgerModal() {
    document.getElementById('alohaBurgerModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeAlohaBurgerModal() {
    document.getElementById('alohaBurgerModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function showFamilyBoxModal() {
    document.getElementById('familyBoxModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeFamilyBoxModal() {
    document.getElementById('familyBoxModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function showBurgerSteakModal() {
    document.getElementById('burgerSteakModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeBurgerSteakModal() {
    document.getElementById('burgerSteakModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function showComboMealModal() {
    document.getElementById('comboMealModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeComboMealModal() {
    document.getElementById('comboMealModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}
</script>

</body>
</html>
