<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | FoodieFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        :root {
            --primary: #ff7a00;
            --primary-soft: rgba(255, 122, 0, 0.1);
            --dark: #0f172a;
            --text-muted: #64748b;
            --bg: #f8fafc;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ===== MODERN NAV ===== */
        .top-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .logo-link img { height: 32px; transition: 0.3s; }

        /* ===== ELEGANT HEADER ===== */
        .service-header {
            padding: 100px 20px 140px;
            background: radial-gradient(circle at top right, #fff5ec, var(--bg));
            text-align: center;
            position: relative;
        }

        .service-header h1 {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
            background: linear-gradient(to right, var(--dark), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .service-header p {
            color: var(--text-muted);
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== FLOATING GRID ===== */
        .services-container {
            max-width: 1200px;
            margin: -60px auto 80px;
            padding: 0 20px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        /* ===== INTERACTIVE CARDS ===== */
        .service-card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(0,0,0,0.03);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            align-items: flex-start; /* Modern left-align look */
            text-align: left;
        }

        .service-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border-color: var(--primary-soft);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 24px;
            transition: 0.3s;
        }

        .service-card:hover .service-icon {
            background: var(--primary);
            color: var(--white);
            transform: rotate(-5deg);
        }

        .service-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .service-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* ===== MODERN CTA ===== */
        .service-cta {
            background: var(--dark);
            color: var(--white);
            margin: 100px auto;
            padding: 80px 40px;
            text-align: center;
            border-radius: 40px;
            max-width: 1000px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circle for CTA */
        .service-cta::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: var(--primary);
            opacity: 0.1;
            border-radius: 50%;
        }

        .service-cta h2 { font-size: 2.2rem; margin-bottom: 1rem; }
        
        .service-cta .btn-order {
            display: inline-block;
            margin-top: 20px;
            padding: 16px 40px;
            background: var(--primary);
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            border-radius: 50px;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(255, 122, 0, 0.3);
        }

        .service-cta .btn-order:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(255, 122, 0, 0.4);
        }

        /* ===== ANCHOR TAG STYLING ===== */
        a {
            position: relative;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        /* Standard link hover effect */
        a:not(.logo-link):not(.btn-order):hover {
            color: darken(var(--primary), 10%);
        }

        /* Logo link styling */
        .logo-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--dark);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logo-link:hover {
            color: var(--primary);
            transform: translateX(-4px);
        }

        .logo-link:hover img {
            transform: scale(1.1) rotate(-5deg);
        }

        /* Underline animation for text links */
        a.text-link {
            position: relative;
            padding-bottom: 2px;
        }

        a.text-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: linear-gradient(to right, var(--primary), var(--primary));
            bottom: 0;
            left: 0;
            transition: width 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        a.text-link:hover::after {
            width: 100%;
        }

        /* Focus state for accessibility */
        a:focus {
            outline: 2px solid var(--primary);
            outline-offset: 4px;
            border-radius: 3px;
        }

        /* Active state */
        a:active {
            transform: scale(0.95);
        }

        /* CTA button link special styling */
        .btn-order {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }

        .btn-order::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-order:hover::before {
            width: 300px;
            height: 300px;
        }

        /* Icon link styling */
        a i {
            transition: transform 0.3s ease, color 0.3s ease;
        }

        a:hover i {
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .service-header { padding: 60px 20px 100px; }
            .services-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header class="top-nav">
    <a href="../index.php" class="logo-link">
        <img src="https://img.icons8.com/fluency/48/restaurant.png" alt="Logo">
        <span>Go to home page</span>
    </a>
    
</header>

<section class="service-header">
    <h1>Our Services</h1>
    <p>We’ve reinvented food delivery to fit your modern lifestyle.</p>
</section>

<section class="services-container">
    <div class="services-grid">
        <div class="service-card">
            <div class="service-icon"><i class="fa-solid fa-bolt-lightning"></i></div>
            <h3>Express Delivery</h3>
            <p>Our "A-to-B" logic ensures your food arrives within 30 minutes, keeping the temperature perfect.</p>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="fa-solid fa-crown"></i></div>
            <h3>VIP Dine-In</h3>
            <p>Priority table booking and exclusive menu items when you visit our partner restaurants in person.</p>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="fa-solid fa-champagne-glasses"></i></div>
            <h3>Curated Catering</h3>
            <p>Professional food setups for corporate events or home parties, managed by our elite chef network.</p>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="fa-solid fa-leaf"></i></div>
            <h3>Wellness Plans</h3>
            <p>Subscription-based healthy meals designed by nutritionists to help you reach your fitness goals.</p>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="fa-solid fa-shop"></i></div>
            <h3>Local Marketplace</h3>
            <p>Not just meals—buy fresh produce and artisan ingredients directly from local small businesses.</p>
        </div>

        <div class="service-card">
            <div class="service-icon"><i class="fa-solid fa-robot"></i></div>
            <h3>AI Support</h3>
            <p>Our smart assistant is available 24/7 to resolve any issue instantly without the wait times.</p>
        </div>
    </div>
</section>

<section class="service-cta">
    <h2>Hungry yet?</h2>
    <p>Join over 50,000 users enjoying premium food delivery every day.</p>
    <a href="../index.html" class="btn-order">Order Now</a>
</section>

</body>
</html>