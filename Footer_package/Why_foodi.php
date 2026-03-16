<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Why Choose FoodiHub | Premium Experience</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #ff7a00;
            --primary-light: #fff7ed;
            --dark: #0f172a;
            --gray: #64748b;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #fafafa;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* ===== NAVIGATION ===== */
        .top-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 15px 5%;
            position: fixed;
            width: 100%;
            z-index: 1000;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .home-icon {
            color: var(--dark);
            font-size: 1.2rem;
            text-decoration: none;
            transition: var(--transition);
        }

        .home-icon:hover { color: var(--primary); }

        /* ===== HERO SECTION ===== */
        .why-hero {
            height: 60vh;
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), 
                        url("./images/funny-food-delivery-man.webp");
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Parallax Effect */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 20px;
        }

        .why-hero-content h1 {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 15px;
        }

        .why-hero-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: auto;
        }

        /* ===== STATS BAR ===== */
        .stats-bar {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
            flex-wrap: wrap;
        }

        .stat-item {
            background: var(--white);
            padding: 20px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            text-align: center;
        }

        .stat-item h4 { font-size: 1.8rem; color: var(--primary); font-weight: 800; }
        .stat-item span { font-size: 0.9rem; color: var(--gray); font-weight: 600; }

        /* ===== FEATURES SECTION ===== */
        .why-container {
            max-width: 1200px;
            margin: 100px auto;
            padding: 0 25px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .section-header h2 span { color: var(--primary); }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .why-card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid #f1f5f9;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .why-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            border-color: var(--primary);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 1.5rem;
            margin-bottom: 25px;
            transition: var(--transition);
        }

        .why-card:hover .icon-box {
            background: var(--primary);
            color: white;
            transform: rotateY(360deg);
        }

        .why-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .why-card p {
            color: var(--gray);
            line-height: 1.7;
            font-size: 1rem;
        }

        /* ===== CTA ===== */
        .cta-section {
            margin: 100px 5%;
            background: var(--dark);
            border-radius: 40px;
            padding: 80px 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-section h2 { font-size: 2.5rem; margin-bottom: 20px; font-weight: 800; }
        
        .cta-btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 18px 45px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: var(--transition);
            box-shadow: 0 10px 20px rgba(255, 122, 0, 0.3);
        }

        .cta-btn:hover {
            transform: scale(1.05);
            background: #ff8c21;
        }

        /* ===== FOOTER ===== */
        footer {
            padding: 40px;
            text-align: center;
            color: var(--gray);
            border-top: 1px solid #eee;
        }

        @media (max-width: 768px) {
            .stats-bar { gap: 15px; padding: 0 20px; }
            .stat-item { padding: 15px 25px; flex: 1; min-width: 140px; }
            .why-hero { height: 50vh; }
        }
    </style>
</head>
<body>

    <nav class="top-nav">
        <a href="../index.php" class="home-icon">
            <i class="fa-solid fa-house"></i>
        </a>
    </nav>

    <section class="why-hero">
        <div class="why-hero-content">
            <h1>Beyond <span>Delivery</span></h1>
            <p>Experience a new standard of food ordering where quality meets lightning speed.</p>
        </div>
    </section>

    <div class="stats-bar">
        <div class="stat-item"><h4>500+</h4><span>Partners</span></div>
        <div class="stat-item"><h4>30min</h4><span>Avg. Time</span></div>
        <div class="stat-item"><h4>24/7</h4><span>Support</span></div>
    </div>

    <section class="why-container">
        <div class="section-header">
            <h2>What Makes Us <span>Different</span></h2>
            <p>We don't just deliver food; we deliver happiness in a box.</p>
        </div>

        <div class="why-grid">
            <div class="why-card">
                <div class="icon-box"><i class="fa-solid fa-leaf"></i></div>
                <h3>Fresh & Hygiene First</h3>
                <p>We audit our partner kitchens regularly. Only those who pass our strict "Safety & Freshness" check stay on FoodiHub.</p>
            </div>

            <div class="why-card">
                <div class="icon-box"><i class="fa-solid fa-bolt"></i></div>
                <h3>Flash Delivery</h3>
                <p>Our intelligent routing system finds the fastest path to your door, ensuring your meal arrives piping hot every time.</p>
            </div>

            <div class="why-card">
                <div class="icon-box"><i class="fa-solid fa-wallet"></i></div>
                <h3>Pocket Friendly</h3>
                <p>Premium service shouldn't mean premium prices. Enjoy exclusive discounts and zero hidden delivery fees.</p>
            </div>

            <div class="why-card">
                <div class="icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                <h3>Secure Checkout</h3>
                <p>Your security is our priority. Encrypted payments and 100% refund policy for any order discrepancies.</p>
            </div>

            <div class="why-card">
                <div class="icon-box"><i class="fa-solid fa-utensils"></i></div>
                <h3>Diverse Cuisines</h3>
                <p>From local street food to fine dining, our curated menu offers over 50+ cuisines to satisfy every craving.</p>
            </div>

            <div class="why-card">
                <div class="icon-box"><i class="fa-solid fa-headset"></i></div>
                <h3>Concierge Support</h3>
                <p>No bots. Talk to real humans who love food as much as you do whenever you need help with an order.</p>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <h2>Your Favorite Meal is Just a Click Away</h2>
        <p style="margin-bottom: 30px; opacity: 0.8;">Join thousands of happy foodies today.</p>
        <a href="index.html" class="cta-btn">Order Now</a>
    </section>

    <footer>
        <p>© 2026 FoodiHub Delivery. Built for Food Lovers.</p>
    </footer>

</body>
</html>