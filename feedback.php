<?php
include 'admin/component/connection.php';

$success = $error = "";

/* HANDLE FORM SUBMIT */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $rating  = (int) $_POST['rating'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if ($rating < 1 || $rating > 5) {
        $error = "Please select a valid rating.";
    } else {
        $insert = mysqli_query($conn, "
            INSERT INTO feedback (name, email, rating, message)
            VALUES ('$name', '$email', '$rating', '$message')
        ");

        if ($insert) {
            $success = "Thank you for your feedback!";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Feedback | FoodiHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
    /* ===== SAME DESIGN (UNCHANGED) ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box
    }

    body {
        font-family: Arial;
        background: #f4f6f8;
        color: #333
    }

    .top-nav {
        background: #fff;
        padding: 12px 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .1)
    }

    .logo-link img {
        height: 40px
    }

    .feedback-hero {
        height: 40vh;
        background:
            linear-gradient(rgba(0, 0, 0, .6), rgba(0, 0, 0, .6)),
            url("./images/blog-hero-1920x678-v74.07.02.webp");
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
    }

    .feedback-hero h1 {
        font-size: 40px
    }

    .feedback-container {
        max-width: 900px;
        margin: 60px auto;
        padding: 0 20px
    }

    .feedback-card {
        background: #fff;
        padding: 35px;
        border-radius: 14px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .1)
    }

    .feedback-card h2 {
        text-align: center;
        color: #ff7a00
    }

    input,
    textarea {
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 15px
    }

    .rating {
        display: flex;
        justify-content: center;
        margin-bottom: 20px
    }

    .rating span {
        font-size: 30px;
        cursor: pointer;
        color: #ccc
    }

    .rating span.active {
        color: #ff7a00
    }

    button {
        padding: 12px;
        background: #ff7a00;
        color: #fff;
        border: none;
        border-radius: 25px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer
    }

    .msg-success {
        color: green;
        text-align: center;
        margin-bottom: 10px
    }

    .msg-error {
        color: red;
        text-align: center;
        margin-bottom: 10px
    }

    footer {
        background: #fff;
        text-align: center;
        padding: 20px;
        margin-top: 50px;
        font-size: 14px;
        color: #666
    }
    </style>
</head>

<body>

    <header class="top-nav">
        <a href="index.php" class="logo-link">
            <img src="./Navbar_package/house-regular-full.svg">
        </a>
    </header>

    <section class="feedback-hero">
        <div>
            <h1>Feedback</h1>
            <p>Your opinion helps us improve</p>
        </div>
    </section>

    <section class="feedback-container">
        <div class="feedback-card">

            <h2>Share Your Experience</h2>

            <?php if ($success): ?>
            <p class="msg-success"><?= $success ?></p>
            <?php endif; ?>

            <?php if ($error): ?>
            <p class="msg-error"><?= $error ?></p>
            <?php endif; ?>

            <form method="post" id="feedbackForm">

                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>

                <div class="rating" id="rating">
                    <span data-value="1">★</span>
                    <span data-value="2">★</span>
                    <span data-value="3">★</span>
                    <span data-value="4">★</span>
                    <span data-value="5">★</span>
                </div>

                <input type="hidden" name="rating" id="ratingInput">

                <textarea name="message" rows="5" placeholder="Write your feedback..." required></textarea>

                <button type="submit">Submit Feedback</button>
            </form>

        </div>
    </section>

    <footer>© 2026 FoodiHub. All Rights Reserved.</footer>

    <script>
    let selectedRating = 0;
    const stars = document.querySelectorAll(".rating span");
    const ratingInput = document.getElementById("ratingInput");

    stars.forEach((star, index) => {
        star.addEventListener("click", () => {
            selectedRating = index + 1;
            ratingInput.value = selectedRating;

            stars.forEach(s => s.classList.remove("active"));
            for (let i = 0; i < selectedRating; i++) {
                stars[i].classList.add("active");
            }
        });
    });
    </script>

</body>

</html>