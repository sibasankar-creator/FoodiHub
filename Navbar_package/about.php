<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | FoodieFlow</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #ff6b35; /* Modern Coral/Orange */
            --secondary: #2d3436;
            --accent: #00b894;
            --bg: #f8fafc;
            --glass: rgba(255, 255, 255, 0.8);
        }

        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--secondary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ===== NAV ===== */
        .top-nav {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--glass);
            backdrop-filter: blur(10px);
            padding: 15px 5%;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .logo-link img {
            height: 35px;
            transition: transform 0.3s ease;
        }

        .logo-link img:hover {
            transform: scale(1.1);
        }

        /* ===== HERO SECTION ===== */
        .about-hero {
            position: relative;
            height: 60vh;
            background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%), 
                        url("https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&q=80");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 20px;
        }

        .hero-content h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        .hero-content p {
            font-size: 1.1rem;
            max-width: 600px;
            margin: auto;
            opacity: 0.9;
        }

        /* ===== CONTENT SECTION ===== */
        .about-container {
            max-width: 1100px;
            margin: -60px auto 60px; /* Pulls content up into hero */
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .main-card {
            background: #ffffff;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        @media (max-width: 768px) {
            .main-card { grid-template-columns: 1fr; padding: 30px; }
            .about-hero { height: 40vh; }
        }

        .main-card h2 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .main-card p {
            color: #636e72;
            margin-bottom: 20px;
            font-size: 1.05rem;
        }

        /* ===== GRID VALUES ===== */
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .value-card {
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            text-align: left;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .value-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 15px 30px rgba(255, 107, 53, 0.1);
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: rgba(255, 107, 53, 0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .value-card h3 {
            margin-bottom: 12px;
            font-weight: 600;
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 40px;
            background: #fff;
            border-top: 1px solid #eee;
            color: #b2bec3;
        }

        /* Subtle Fade In Animation */
        .fade-in {
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<header class="top-nav">
    <a href="../index.php" class="logo-link">
        <img src="https://img.icons8.com/fluency/48/restaurant.png" alt="Logo">
    </a>
</header>

<section class="about-hero">
    <div class="hero-content fade-in">
        <h1>Flavor Delivered.</h1>
        <p>We’re more than just a delivery service. We’re your connection to the best local kitchens in the city.</p>
    </div>
</section>

<main class="about-container">
    <div class="main-card fade-in">
        <div class="text-side">
            <h2>Our Story</h2>
            <p>Founded in 2024, our mission was simple: bridge the gap between hungry foodies and the hidden culinary gems of our neighborhood.</p>
            <p>We believe that high-quality food should be accessible, sustainable, and consistently delicious. That’s why we partner with chefs who care as much about the ingredients as we do about the speed of delivery.</p>
        </div>
        <div class="image-side">
            <img src="https://images.unsplash.com/photo-1526367790999-0150786486a9?auto=format&fit=crop&w=500&q=80" alt="Delivery" style="width:100%; border-radius: 15px;">
        </div>
    </div>

    <div class="values-grid">
        <div class="value-card">
            <div class="icon-circle">🌿</div>
            <h3>Farm to Door</h3>
            <p>We prioritize partnerships with local farmers and sustainable suppliers to ensure maximum freshness.</p>
        </div>

        <div class="value-card">
            <div class="icon-circle">⚡</div>
            <h3>Hyper-Fast</h3>
            <p>Our smart routing technology ensures your meal spends less time in a bag and more time on your plate.</p>
        </div>

        <div class="value-card">
            <div class="icon-circle">❤️</div>
            <h3>Community First</h3>
            <p>A portion of every delivery fee goes toward local food banks to help fight hunger in our city.</p>
        </div>
    </div>
</main>

<footer>
    <p>© 2026 FoodieFlow. Crafted with passion for great taste.</p>
</footer>

</body>
</html>