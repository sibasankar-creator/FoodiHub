<?php
session_start();
include '../admin/component/connection.php';
define('BASE_URL', 'http://localhost/FoodiHub/');

$products = mysqli_query($conn, "SELECT * FROM product_meal");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Menu | FoodiHub</title>

<style>
/* =========================
   ROOT COLORS
========================= */
:root {
    --primary: #ff7a00;
    --primary-light: #fff4ec;
    --dark: #0f172a;
    --gray: #64748b;
    --light-bg: #f8fafc;
    --card-shadow: 0 10px 25px rgba(0,0,0,0.06);
    --hover-shadow: 0 25px 45px rgba(0,0,0,0.12);
    --transition: all 0.35s ease;
}

/* =========================
   GLOBAL
========================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--light-bg);
    color: var(--dark);
    line-height:1.6;
}

/* =========================
   PREMIUM TOP-BAR DESIGN
========================= */
.top-bar {
    position: sticky;
    top: 20px;
    z-index: 1000;

    width: 95%;
    max-width: 1200px;
    margin: 20px auto;

    /* Glassmorphism Effect */
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.4);

    padding: 12px 40px;
    border-radius: 50px; /* Pill shape */

    display: flex;
    justify-content: space-between;
    align-items: center;

    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    transition: var(--transition);
}

.top-bar:hover {
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

/* Logo in Top Bar */
.top-bar h2 {
    font-weight: 800;
    font-size: 1.5rem;
    color: var(--primary);
    letter-spacing: -1px;
}

/* Center Navigation Links */
.navlist {
    display: flex;
    list-style: none;
    gap: 30px;
    align-items: center;
}

.navlist li a {
    text-decoration: none;
    color: var(--dark);
    font-weight: 600;
    font-size: 0.95rem;
    transition: var(--transition);
    position: relative;
}

.navlist li a:hover {
    color: var(--primary);
}

/* Hover underline effect */
.navlist li a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: -4px;
    left: 0;
    background-color: var(--primary);
    transition: var(--transition);
}

.navlist li a:hover::after {
    width: 100%;
}

/* Right Side: Cart Icon */
.cart-icon {
    text-decoration: none;
    background: var(--dark);
    color: white !important;
    padding: 10px 18px;
    border-radius: 30px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 1rem;
    transition: var(--transition);
}

.cart-icon:hover {
    background: var(--primary);
    transform: scale(1.05);
}

#cartCount {
    background: white;
    color: var(--dark);
    font-size: 0.75rem;
    font-weight: 800;
    min-width: 20px;
    height: 20px;
    padding: 0 4px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* RESPONSIVE TOP-BAR */
@media (max-width: 900px) {
    .navlist {
        display: none; /* Hide links on tablet/mobile for a clean look */
    }
    .top-bar {
        padding: 12px 25px;
    }
}
/* =========================
   HEADER
========================= */
.menu-header{
    text-align:center;
    padding:60px 20px 30px;
}

.menu-header h1{
    font-size:3rem;
    font-weight:800;
}

.menu-header span{
    color:var(--primary);
}

.menu-header p{
    color:var(--gray);
    margin-top:8px;
}

/* =========================
   CONTAINER
========================= */
.container{
    max-width:1200px;
    margin:auto;
    padding:20px;
}

/* =========================
   GRID
========================= */
.menu-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:30px;
}

/* =========================
   CARD
========================= */
.menu-card{
    background:white;
    border-radius:22px;
    overflow:hidden;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
}

.menu-card:hover{
    transform: translateY(-8px);
    box-shadow: var(--hover-shadow);
}

/* =========================
   IMAGE SECTION (FIXED PERFECT)
========================= */
.card-img{
    height:230px;

    /* soft food background */
    background: linear-gradient(135deg,#fff7ed,#ffedd5);

    display:flex;
    align-items:center;
    justify-content:center;

    padding:15px;
    position:relative;
}

/* ⭐ PERFECT IMAGE STYLE */
.card-img img{
    width:100%;
    height:100%;
    object-fit:contain; /* shows full food clearly */
    transition:0.4s;
}

.menu-card:hover .card-img img{
    transform: scale(1.05);
}

/* =========================
   CATEGORY TAG
========================= */
.tag{
    position:absolute;
    top:12px;
    right:12px;

    font-size:12px;
    font-weight:700;

    padding:6px 10px;
    border-radius:8px;
    color:white;
}

/* Veg/Non-veg colors */
.veg-tag{
    background:#22c55e;
}

.non-veg-tag{
    background:#ef4444;
}

/* =========================
   CARD INFO
========================= */
.card-info{
    padding:20px;
}

.card-info h3{
    font-size:1.2rem;
    margin-bottom:15px;
    text-transform:capitalize;
}

/* footer */
.card-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* price */
.price{
    font-size:1.4rem;
    font-weight:800;
    color:var(--dark);
}

/* =========================
   ADD BUTTON
========================= */
.add-btn{
    background: var(--primary);
    color:white;
    border:none;

    padding:10px 18px;
    border-radius:12px;

    font-weight:700;
    cursor:pointer;

    transition: var(--transition);
}

.add-btn:hover{
    background: var(--dark);
    transform: scale(1.06);
}


/* =========================
   FILTER BUTTONS
========================= */

.filter-buttons{
    margin-top:25px;
    display:flex;
    justify-content:center;
    gap:15px;
    flex-wrap:wrap;
}

.filter-btn{
    padding:10px 22px;
    border-radius:30px;
    border:2px solid #e2e8f0;
    background:white;
    cursor:pointer;
    font-weight:700;
    transition:0.3s;
}

/* hover */
.filter-btn:hover{
    transform:translateY(-2px);
}

/* active */
.filter-btn.active{
    background:#0f172a;
    color:white;
}

/* veg color */
.filter-btn.veg.active{
    background:#22c55e;
}

/* non-veg color */
.filter-btn.nonveg.active{
    background:#ef4444;
}


/* =========================
   RESPONSIVE
========================= */
@media(max-width:768px){

    .menu-header h1{
        font-size:2.2rem;
    }

    .menu-grid{
        grid-template-columns:1fr;
    }

    .top-bar{
        padding:12px 20px;
    }
}

</style>

</head>
<body>




<div class="top-bar">
    <h2>FoodiHub</h2>
        <ul class="navlist flex gap-3">
        <li><a href="<?= BASE_URL ?>index.php" class="nav-1">Home</a></li>
        <li><a href="<?= BASE_URL ?>index.php#menu-item" class="nav-1">Statur Menu</a></li>
        <li><a href="<?= BASE_URL ?>Navbar_package/service.php" class="nav-1">Services</a></li>
        <li><a href="<?= BASE_URL ?>Navbar_package/about.php" class="nav-1">About</a></li>
        <li><a href="#" class="nav-1">Contact</a></li>
    </ul>
    <a href="meal_cart.php" class="cart-icon">
        🛒
        <span id="cartCount">
            <?= isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'],'qty')) : 0 ?>
        </span>
    </a>
</div>

<header class="menu-header">
    <h1>Our Delicious <span>Menu</span></h1>
    <p>Freshly prepared meals delivered straight to your door.</p>

    <!-- ⭐ FILTER BUTTONS -->
    <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn veg" data-filter="veg">Veg</button>
        <button class="filter-btn nonveg" data-filter="non-veg">Non-Veg</button>
    </div>
</header>


<section class="menu-section">
    <div class="container">
        <div class="menu-grid">
            <?php while($row=mysqli_fetch_assoc($products)): ?>
            <div class="menu-card" data-category="<?= $row['category']; ?>">
                <div class="card-img">
                    <img src="<?= BASE_URL.'admin/'.$row['image']; ?>">
                    <span class="tag <?= $row['category'] == 'veg' ? 'veg-tag' : 'non-veg-tag' ?>">
                        <?= ucfirst($row['category']); ?>
                    </span>
                </div>

                <div class="card-info">
                    <h3><?= htmlspecialchars($row['name']); ?></h3>
                    <div class="card-footer">
                        <span class="price">₹<?= $row['price']; ?></span>
                        <form action="meal_add_to_cart.php" method="post">
                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                            <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']); ?>">
                            <input type="hidden" name="price" value="<?= $row['price']; ?>">
                            <input type="hidden" name="image" value="<?= $row['image']; ?>">
                            <button type="submit" class="add-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>


<script>
  
const buttons = document.querySelectorAll(".filter-btn");
const cards = document.querySelectorAll(".menu-card");

buttons.forEach(btn => {
    btn.addEventListener("click", () => {

        /* active button */
        buttons.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        const filter = btn.dataset.filter;

        cards.forEach(card => {
            const category = card.dataset.category;

            if(filter === "all" || category === filter){
                card.style.display = "block";
            }else{
                card.style.display = "none";
            }
        });
    });
});
</script>


</body>
</html>
