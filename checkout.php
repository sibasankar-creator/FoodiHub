<?php
session_start();
include 'admin/component/connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: choose-login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

$uid = $_SESSION['user_id'];

$res = mysqli_query($conn,"SELECT * FROM users WHERE id='$uid'");
$userData = mysqli_fetch_assoc($res);

$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

if(isset($_POST['place_order'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$payment=$_POST['payment'];

$payment_id="";
$razorpay_order_id="";

if($payment=="Razorpay"){

$payment_id=$_POST['razorpay_payment_id'];
$razorpay_order_id=$_POST['razorpay_order_id'];

}

mysqli_query($conn,"INSERT INTO orders
(full_name,email,phone,address,payment_method,payment_id,razorpay_order_id,total_amount,status)
VALUES
('$name','$email','$phone','$address','$payment','$payment_id','$razorpay_order_id','$total','Pending')");

$order_id=mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $item){

$pname=$item['name'];
$price=$item['price'];
$qty=$item['qty'];

mysqli_query($conn,"INSERT INTO order_items
(order_id,product_name,price,quantity)
VALUES
('$order_id','$pname','$price','$qty')");
}

unset($_SESSION['cart']);

header("Location:order_success.php");

}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Checkout | FoodiHub</title>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
    <style>body {
        font-family: 'Segoe UI', sans-serif;
        background: #f4f6f9;
        padding: 40px;
    }

    /* MAIN CONTAINER */

    .checkout-container {
        max-width: 1050px;
        margin: auto;
        background: #fff;
        padding: 35px;
        border-radius: 12px;
        display: flex;
        gap: 35px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    /* FORM SECTION */

    .form-section {
        flex: 1.6;
    }

    /* SUMMARY */

    .summary-section {
        flex: 1;
        background: #fafafa;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #eee;
        height: fit-content;
    }

    /* HEADINGS */

    h2 {
        margin-bottom: 18px;
    }

    h3 {
        margin-top: 25px;
        margin-bottom: 12px;
    }

    /* INPUTS */

    input,
    textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        margin-bottom: 14px;
        box-sizing: border-box;
    }

    /* TEXTAREA */

    textarea {
        height: 85px;
        resize: none;
    }

    /* FOCUS */

    input:focus,
    textarea:focus {
        border-color: #f2bd12;
        outline: none;
    }

    /* PAYMENT BOX */

    .payment-box {
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #ddd;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 12px;
        cursor: pointer;
    }

    .payment-box input {
        width: auto;
        margin: 0;
    }

    /* ORDER BUTTON */

    .btn-order {
        width: 100%;
        padding: 15px;
        background: #f2bd12;
        border: none;
        border-radius: 30px;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        margin-top: 12px;
    }

    .btn-order:hover {
        background: #e0a800;
    }

    /* BACK LINK */

    .back {
        display: inline-block;
        margin-top: 12px;
        font-size: 14px;
        text-decoration: none;
        color: #555;
    }

    /* ORDER SUMMARY */

    .item-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px dashed #ddd;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
        padding-top: 12px;
        border-top: 2px solid #ddd;
        font-weight: bold;
        font-size: 18px;
    }

    /* MOBILE */

    @media(max-width:768px) {

        .checkout-container {
            flex-direction: column;
        }

    }
    </style>
    </style>
</head>

<body>

    <div class="checkout-container">

        <!-- FORM -->

        <form method="post" id="checkoutForm" class="form-section">

            <h2>Shipping Information</h2>

            <input type="text" name="name" value="<?= $userData['full_name']?>" required>

            <input type="email" name="email" value="<?= $userData['email']?>" required>

            <input type="text" name="phone" value="<?= $userData['mobile']?>" required>

            <textarea name="address" required><?= $userData['address']?></textarea>

            <h3>Payment Method</h3>
            <label class="payment-box">
                <input type="radio" name="payment" value="Cash on Delivery" checked>
                <span>Cash on Delivery</span>
            </label>

            <label class="payment-box">
                <input type="radio" name="payment" value="Razorpay">
                <span>Pay Online (UPI / Card)</span>
            </label>

            <button type="button" class="btn-order" onclick="processOrder()">
                PLACE ORDER
            </button>
            <a href="cart.php" class="back">← Back to cart</a>

        </form>

        <!-- ORDER SUMMARY -->

        <div class="summary-section">

            <h3>Order Summary</h3>

            <?php foreach($_SESSION['cart'] as $item): ?>

            <div class="item-row">

                <span><?= $item['name']?> × <?= $item['qty']?></span>

                <span>₹<?= $item['price'] * $item['qty']?></span>

            </div>

            <?php endforeach; ?>

            <div class="total-row">

                <span>Total</span>

                <span>₹<?= $total ?></span>

            </div>

        </div>

    </div>

    <script>
    async function processOrder() {

        let payment = document.querySelector('input[name="payment"]:checked').value;

        if (payment == "Cash on Delivery") {

            submitFinalForm("", "");

        } else {

            let amount = <?= $total*100 ?>;

            let response = await fetch('admin/component/create_razorpay_order.php', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    amount: amount
                })

            });

            let order = await response.json();

            startRazorpay(order.id, amount);

        }

    }

    function startRazorpay(orderId, amount) {

        var options = {

            "key": "rzp_test_SOgOqFKJNCRv41",

            "amount": amount,

            "currency": "INR",

            "name": "FoodiHub",

            "description": "Food Order",

            "order_id": orderId,

            "handler": function(response) {

                verifyPayment(response.razorpay_payment_id,
                    response.razorpay_order_id,
                    response.razorpay_signature);

            }

        };

        var rzp1 = new Razorpay(options);

        rzp1.open();

    }

    async function verifyPayment(paymentId, orderId, signature) {

        let response = await fetch('admin/component/verify_payment.php', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },

            body: `payment_id=${paymentId}&order_id=${orderId}&signature=${signature}`

        });

        let data = await response.json();

        if (data.success) {

            submitFinalForm(paymentId, orderId);

        } else {

            alert("Payment verification failed");

        }

    }

    function submitFinalForm(paymentId, orderId) {

        let form = document.getElementById("checkoutForm");

        let place = document.createElement("input");
        place.type = "hidden";
        place.name = "place_order";
        place.value = "1";
        form.appendChild(place);

        if (paymentId) {

            let pay = document.createElement("input");
            pay.type = "hidden";
            pay.name = "razorpay_payment_id";
            pay.value = paymentId;
            form.appendChild(pay);

        }

        if (orderId) {

            let ord = document.createElement("input");
            ord.type = "hidden";
            ord.name = "razorpay_order_id";
            ord.value = orderId;
            form.appendChild(ord);

        }

        form.submit();

    }
    </script>

</body>

</html>