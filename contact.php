<?php
include './admin/component/connection.php';

$success = false;

/* ================= HANDLE FORM SUBMIT ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "
        INSERT INTO contact_messages 
        (full_name, email, phone, subject, message)
        VALUES 
        ('$name','$email','$phone','$subject','$message')
    ");

    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact Us | FoodiHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    :root {
        --brand-main: #ff7a00;
        --brand-grad: linear-gradient(135deg, #ff7a00 0%, #ff5100 100%);
        --bg-soft: #fff9f5;
        --text-dark: #1a1a1a;
        --white: #ffffff;
        --gray: #64748b;
        --card-shadow: 0 30px 60px rgba(255, 122, 0, 0.12);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    body {
        background: var(--bg-soft);
        color: var(--text-dark);
        overflow-x: hidden;
    }

    /* Background Glow */
    body::before {
        content: '';
        position: fixed;
        top: -10%;
        right: -5%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255, 122, 0, 0.15) 0%, transparent 70%);
        z-index: -1;
    }

    /* ===== NAVIGATION ===== */
    .top-nav {
        padding: 20px 8%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(15px);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 2px solid #ffefe5;
    }

    .logo {
        font-size: 1.8rem;
        font-weight: 900;
        text-decoration: none;
        color: var(--text-dark);
    }

    .logo span {
        color: var(--brand-main);
        padding: 2px 8px;
        background: #fff0e6;
        border-radius: 8px;
    }

    .back-home {
        color: var(--text-dark);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        transition: 0.3s;
    }

    .back-home:hover {
        color: var(--brand-main);
    }

    /* ===== HERO SECTION ===== */
    .contact-hero {
        padding: 100px 5% 160px;
        text-align: center;
        background: url('https://www.transparenttextures.com/patterns/cubes.png'), var(--brand-grad);
        color: white;
        clip-path: ellipse(150% 100% at 50% 0%);
    }

    .contact-hero h1 {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        margin-bottom: 15px;
    }

    .contact-hero p {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }

    /* ===== MAIN WRAPPER ===== */
    .contact-wrapper {
        max-width: 1200px;
        margin: -100px auto 80px;
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 40px;
        padding: 0 20px;
    }

    /* FORM CARD */
    .form-card {
        background: var(--white);
        padding: 50px;
        border-radius: 40px;
        box-shadow: var(--card-shadow);
        border: 1px solid #ffe8d9;
    }

    .form-card h2 {
        font-size: 2rem;
        margin-bottom: 35px;
        color: var(--text-dark);
    }

    .success-alert {
        background: #ecfdf5;
        color: #065f46;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 30px;
        font-weight: 600;
        border-left: 5px solid #10b981;
    }

    .input-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .field {
        margin-bottom: 25px;
    }

    .field label {
        font-weight: 700;
        color: var(--brand-main);
        font-size: 0.85rem;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
    }

    input,
    textarea {
        width: 100%;
        padding: 18px;
        border-radius: 15px;
        border: 2px solid #f3f3f3;
        background: #fafafa;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    input:focus,
    textarea:focus {
        outline: none;
        border-color: var(--brand-main);
        background: #fff;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255, 122, 0, 0.05);
    }

    .submit-btn {
        width: 100%;
        padding: 20px;
        border-radius: 18px;
        border: none;
        background: var(--brand-grad);
        color: white;
        font-weight: 800;
        font-size: 1.1rem;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(255, 81, 0, 0.2);
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(255, 81, 0, 0.4);
    }

    /* INFO SIDEBAR */
    .info-card {
        display: flex;
        flex-direction: column;
        gap: 30px;
        padding-top: 80px;
    }

    .info-box {
        background: #fff;
        padding: 40px;
        border-radius: 35px;
        box-shadow: var(--card-shadow);
        border: 1px solid #ffe8d9;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .icon-circle {
        width: 60px;
        height: 60px;
        background: #fff0e6;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--brand-main);
        font-size: 1.4rem;
        transition: 0.4s;
    }

    .info-box:hover .icon-circle {
        background: var(--brand-main);
        color: #fff;
        transform: rotate(10deg);
    }

    .info-text h4 {
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 2px;
    }

    .info-text p {
        color: var(--gray);
        font-size: 0.95rem;
    }

    .social-links {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .social-btn {
        width: 50px;
        height: 50px;
        background: var(--text-dark);
        color: #fff;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: 0.3s;
    }

    .social-btn:hover {
        background: var(--brand-main);
        transform: translateY(-5px) rotate(-5deg);
    }

    footer {
        text-align: center;
        padding: 40px;
        color: var(--gray);
        font-size: 0.9rem;
        font-weight: 600;
    }

    @media (max-width: 992px) {
        .contact-wrapper {
            grid-template-columns: 1fr;
            margin-top: -60px;
        }

        .input-group {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 30px;
        }
    }
    </style>
</head>

<body>

    <header class="top-nav">
        <a href="index.php" class="logo">foodi<span>hub</span></a>
        <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </header>

    <section class="contact-hero">
        <h1>Get in <span>Touch</span></h1>
        <p>We’re hungry for your feedback! Whether it's a question or a partnership, our team is ready to serve you.</p>
    </section>

    <div class="contact-wrapper">
        <div class="form-card">
            <h2>Send us a message</h2>

            <?php if ($success): ?>
            <div class="success-alert">
                <i class="fas fa-check-circle"></i> Thank you! Your message has been sent successfully.
            </div>
            <?php endif; ?>

            <form method="post">
                <div class="input-group">
                    <div class="field">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="John Doe" required>
                    </div>
                    <div class="field">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="john@example.com" required>
                    </div>
                </div>

                <div class="input-group">
                    <div class="field">
                        <label>Phone Number</label>
                        <input type="text" name="phone" maxlength="10" placeholder="9876543210" required>
                    </div>
                    <div class="field">
                        <label>Subject</label>
                        <input type="text" name="subject" placeholder="Order Issue" required>
                    </div>
                </div>

                <div class="field">
                    <label>Message</label>
                    <textarea name="message" rows="5" placeholder="How can we help you today?" required></textarea>
                </div>

                <button type="submit" class="submit-btn">Send Message <i class="fas fa-paper-plane"
                        style="margin-left:8px;"></i></button>
            </form>
        </div>

        <div class="info-card">
            <div class="info-box">
                <div class="info-item">
                    <div class="icon-circle"><i class="fas fa-envelope"></i></div>
                    <div class="info-text">
                        <h4>Email Us</h4>
                        <p>support@foodihub.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-circle"><i class="fas fa-phone"></i></div>
                    <div class="info-text">
                        <h4>Call Us</h4>
                        <p>+91 98765 43210</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-circle"><i class="fas fa-location-dot"></i></div>
                    <div class="info-text">
                        <h4>Visit Us</h4>
                        <p>123 Foodie Street, Digital City, 110001</p>
                    </div>
                </div>
            </div>

            <div class="info-box" style="background: var(--text-dark); color: white; border: none;">
                <h4 style="margin-bottom: 10px; font-size: 1.2rem;">Follow Our Journey</h4>
                <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 20px;">Join 10k+ foodies on social media for
                    daily updates.</p>
                <div class="social-links">
                    <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2026 FoodiHub Delivery. Built with ❤️ for food lovers.</p>
    </footer>

</body>

</html>