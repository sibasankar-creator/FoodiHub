<?php
session_start();
include 'admin/component/connection.php';

define('BASE_URL', '/FoodiHub/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FoodiHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./my_css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>

    </style>
</head>
<body>

<!-- ================= HEADER ================= -->
<header>
    <nav class="navbar flex between warpper">
        <a href="<?= BASE_URL ?>index.php" class="logo">FoodiHub</a>

        <ul class="navlist flex gap-3" id="navlist">
            <li><a href="#menu-item" class="nav-1">Statur Menu</a></li>
            <li><a href="./menu_section/menu.php" class="nav-1">Meal [ Veg & Non-veg ]</a></li>
            <li><a href="<?= BASE_URL ?>Navbar_package/service.php" class="nav-1">Services</a></li>
            <li><a href="<?= BASE_URL ?>Navbar_package/about.php" class="nav-1">About</a></li>
            <li><a href="contact.php" class="nav-1">Contact</a></li>
        </ul>

        <div class="desktop-action flex gap-2">
            <a href="<?= BASE_URL ?>cart.php" class="cart-icon">
                <i class="fa-solid fa-bag-shopping"></i>
                <span class="cart-value">
                    <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0 ?>
                </span>
            </a>

            <div class="user-menu">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE_URL ?>choose-login.php" class="user-icon"><i class="fa-solid fa-user"></i></a>
                <?php else: ?>
                    <span class="user-icon" id="userToggle">
                        <i class="fa-solid fa-user"></i>
                        <?= htmlspecialchars($_SESSION['username']); ?>
                    </span>
                    <div class="dropdown" id="userDropdown">
                        <a href="<?= BASE_URL ?>profile.php">Update Profile</a>
                        <a href="<?= BASE_URL ?>logout.php">Logout</a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="menu-icon" id="menuToggle">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </nav>
</header>




<!-- ================= HERO ================= -->
<section>
    <div class="hero-section flex warpper gap-4">
        <div class="content">
            <h1>Enjoy Your <span>Food</span></h1>
            <p class="para">Fresh food & fast delivery at your doorstep.</p>
            <a href="#menu-item" class="btn">Order Now</a>
        </div>

        <div class="image-container">
            <img src="<?= BASE_URL ?>images/img12.jpg" alt="Food Banner">
        </div>
    </div>
</section>



<section class="services-section">
    <div class="wrapper">

        <div class="section-header">
            <h5>Our Services</h5>
            <h2>How Does It Work</h2>
        </div>

        <div class="services-grid">

            <!-- Card 1 -->
            <div class="service-card">
                <div class="image-box">
                    <img src="images/img13.jpg" alt="Order food">
                </div>
                <h3>Easy to Order</h3>
                <p>You only need a few simple steps to order food online.</p>
            </div>

            <!-- Card 2 -->
            <div class="service-card">
                <div class="image-box">
                    <img src="images/sctooy.png" alt="Fast delivery">
                </div>
                <h3>Fast Delivery</h3>
                <p>Hot and fresh food delivered quickly to your door.</p>
            </div>

            <!-- Card 3 -->
            <div class="service-card">
                <div class="image-box">
                    <img src="images/best_quality.png" alt="Best quality">
                </div>
                <h3>Best Quality</h3>
                <p>We always maintain premium quality ingredients.</p>
            </div>

        </div>

    </div>
</section>




<!-- ================= MENU ================= -->
<section id="menu-item">
<div class=" p-top">

    <div class="text-center">
        <h5>Our Menu</h5>
        <h2>Popular Items</h2>
    </div>

    <div class="card-list flex mt-4 gap-2">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        while ($row = mysqli_fetch_assoc($result)):
        ?>
        <div class="order-card">
            <div class="card-image">
                <img src="<?= BASE_URL . 'admin/' . $row['image']; ?>"
                     alt="<?= htmlspecialchars($row['name']); ?>">
            </div>

            <h4><?= htmlspecialchars($row['name']); ?></h4>
            <h4 class="price">₹<?= $row['price']; ?></h4>

            <form method="post" action="<?= BASE_URL ?>add_to_cart.php">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <input type="hidden" name="name" value="<?= $row['name']; ?>">
                <input type="hidden" name="price" value="<?= $row['price']; ?>">
                <input type="hidden" name="image" value="<?= $row['image']; ?>">
                <button type="submit" class="btn">Add to Cart</button>
            </form>
        </div>
        <?php endwhile; ?>
    </div>

</div>
        </section>

<section class="review-section">
    <h2 class="review-title">What Our Customers Say</h2>

    <div class="review-wrapper">
        <div class="review-track" id="reviewTrack">

            <!-- Review Card -->
            <div class="review-card">
                <img src="./images/boy1.png">
                <h3>Rahul</h3>
                <p>⭐⭐⭐⭐⭐</p>
                <p>Amazing food and fast delivery. Totally loved it!</p>
            </div>

            <div class="review-card">
                <img src="./images/boy2.png">
                <h3>Sneha</h3>
                <p>⭐⭐⭐⭐⭐</p>
                <p>Very clean packaging and delicious taste.</p>
            </div>

            <div class="review-card">
                <img src="./images/boy3.png">
                <h3>Amit</h3>
                <p>⭐⭐⭐⭐</p>
                <p>Affordable price with great quality food.</p>
            </div>

            <div class="review-card">
                <img src="./images/girl1.png">
                <h3>Pooja</h3>
                <p>⭐⭐⭐⭐⭐</p>
                <p>Best online food service in my area.</p>
            </div>

            <div class="review-card">
                <img src="https://i.pravatar.cc/100?img=5">
                <h3>Kiran</h3>
                <p>⭐⭐⭐⭐⭐</p>
                <p>Quick support and very tasty meals!</p>
            </div>

        </div>
    </div>
</section>





<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="footer-container">

        <!-- Column 1 -->
        <div class="footer-col">
            <h2 class="logo">FoodieHub</h2>
            <p>
                Delicious food delivered fast at your doorstep.
                Fresh ingredients, best taste and quick service.
            </p>

            <div class="socials">
                <a href="#">🌐</a>
                <a href="#">📘</a>
                <a href="#">📸</a>
                <a href="#">🐦</a>
            </div>
        </div>

        <!-- Column 2 -->
        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#menu-item">Statur</a></li>
                <li><a href="./menu_section/menu.php">Meal</a></li>
                <li><a href="#">Offers</a></li>
                <li><a href="feedback.php">Submit Reviews</a></li>
            </ul>
        </div>

        <!-- Column 3 -->
        <div class="footer-col">
            <h3>Services</h3>
            <ul>
                <li><a href="./Footer_package/faq.php">FAQ'S</a></li>
                <li><a href="./Footer_package/Why_foodi.php">Why FoodiHub</a></li>
                <li><a href="#">24/7 Support</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>

        <!-- Column 4 -->
        <div class="footer-col">
            <h3>Newsletter</h3>
            <p>Subscribe to get latest offers and updates.</p>

            <form class="subscribe-box">
                <input type="email" placeholder="Enter your email">
                <button type="submit">Subscribe</button>
            </form>

            <p class="contact">
                📍 Berhampur, Odisha <br>
                📞 +91 7978228079
            </p>
        </div>

    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
        © 2025 FoodieHub. Are You know about owner <a href="https://sibasankar-creator.github.io/my_portfolio/">Sibasnakr</a>.
    </div>
</footer>


<!-- ================= USER DROPDOWN JS ================= -->
<script>
const track = document.getElementById("reviewTrack");
const wrapper = document.querySelector(".review-wrapper");

track.innerHTML += track.innerHTML; // duplicate once

let speed = 1.5;
let isPaused = false;

function autoScroll(){
    if(!isPaused){
        wrapper.scrollLeft += speed;

        if(wrapper.scrollLeft >= track.scrollWidth/2){
            wrapper.scrollLeft = 0;
        }
    }
    requestAnimationFrame(autoScroll); // smoother than setInterval
}

autoScroll();

wrapper.addEventListener("mouseenter", () => isPaused = true);
wrapper.addEventListener("mouseleave", () => isPaused = false);


/* ===== USER DROPDOWN TOGGLE ===== */
const userToggle = document.getElementById("userToggle");
const userDropdown = document.getElementById("userDropdown");

if(userToggle && userDropdown){

    userToggle.addEventListener("click", function(e){
        e.stopPropagation();
        userDropdown.classList.toggle("show");
    });

    /* close when clicking outside */
    document.addEventListener("click", function(){
        userDropdown.classList.remove("show");
    });
}



// mobile view
document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menuToggle');
    const navlist = document.getElementById('navlist');

    if (menuToggle && navlist) {
        menuToggle.addEventListener('click', () => {
            // Toggles the 'active' class which controls the display:flex/none
            navlist.classList.toggle('active');
            
            // Optional: Change the bar icon to an 'X' icon when open
            const icon = menuToggle.querySelector('i');
            if (navlist.classList.contains('active')) {
                icon.classList.replace('fa-bars', 'fa-xmark');
            } else {
                icon.classList.replace('fa-xmark', 'fa-bars');
            }
        });
    }
});


</script>
<!-- <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script> -->
<script src="main1.js" defer></script>
</body>
</html>
