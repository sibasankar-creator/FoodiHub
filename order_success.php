<?php
session_start();

/* Safety: if user comes directly without order */
if (!empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Successful | FoodiHub</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
:root{
    --primary:#ff7a00;
    --primary-gradient:linear-gradient(135deg,#ff7a00,#ff9500);
    --dark:#0f172a;
    --gray:#64748b;
    --bg:#f8fafc;
}

*{margin:0;padding:0;box-sizing:border-box;font-family:'Plus Jakarta Sans',Arial,sans-serif}

body{
    background:var(--bg);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* SUCCESS CARD */
.success-card{
    background:#fff;
    padding:60px 50px;
    border-radius:30px;
    text-align:center;
    box-shadow:0 25px 60px rgba(0,0,0,.08);
    max-width:480px;
    width:100%;
}

/* CHECK ICON */
.check-icon{
    width:90px;
    height:90px;
    background:var(--primary-gradient);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 25px;
    color:#fff;
    font-size:40px;
    box-shadow:0 15px 30px rgba(255,122,0,.4);
}

/* TEXT */
.success-card h2{
    font-size:32px;
    font-weight:800;
    margin-bottom:10px;
    color:var(--dark);
}

.success-card p{
    color:var(--gray);
    font-size:16px;
    margin-bottom:35px;
}

/* BUTTONS */
.success-actions{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.btn{
    padding:14px 30px;
    border-radius:30px;
    font-weight:700;
    text-decoration:none;
    transition:.3s;
}

.btn-primary{
    background:var(--primary-gradient);
    color:#fff;
    box-shadow:0 10px 20px rgba(255,122,0,.3);
}

.btn-primary:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(255,122,0,.45);
}

.btn-secondary{
    background:#e5e7eb;
    color:var(--dark);
}

.btn-secondary:hover{
    background:#d1d5db;
}

/* MOBILE */
@media(max-width:480px){
    .success-card{padding:45px 25px}
}
</style>
</head>

<body>

<div class="success-card">

    <div class="check-icon">✓</div>

    <h2>Order Placed!</h2>
    <p>
        Thank you for ordering from <strong>FoodiHub</strong> 🍽️<br>
        Your delicious food is being prepared and will reach you soon.
    </p>

    <div class="success-actions">
        <a href="index.php#menu-item" class="btn btn-primary">
            Order More Food
        </a>

        <a href="index.php" class="btn btn-secondary">
            Go to Home
        </a>
    </div>

</div>

</body>
</html>
