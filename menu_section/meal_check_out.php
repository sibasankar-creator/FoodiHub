<?php
session_start();
include '../admin/component/connection.php';

/* ================= CART CHECK ================= */
if (empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit;
}

/* ================= FETCH USER DATA ================= */
$userData = null;

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $res = mysqli_query($conn,"SELECT * FROM users WHERE id=$uid");

    if ($res && mysqli_num_rows($res)==1) {
        $userData = mysqli_fetch_assoc($res);
    }
}

/* ================= CALCULATE TOTAL ================= */
$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

/* ================= PLACE ORDER ================= */

if(isset($_POST['place_order'])){

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$payment=$_POST['payment'];

$payment_id="";

if(isset($_POST['razorpay_payment_id'])){
$payment_id=$_POST['razorpay_payment_id'];
}

mysqli_query($conn,"
INSERT INTO orders
(full_name,email,phone,address,payment_method,payment_id,total_amount,status)
VALUES
('$name','$email','$phone','$address','$payment','$payment_id','$total','Pending')
");

$order_id=mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $item){

$pname=$item['name'];
$price=$item['price'];
$qty=$item['qty'];

mysqli_query($conn,"
INSERT INTO order_items
(order_id,product_name,price,quantity)
VALUES
('$order_id','$pname','$price','$qty')
");

}

unset($_SESSION['cart']);

header("Location: order_success.php");
exit;

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Checkout | FoodiHub</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<style>

body{
font-family:'Segoe UI',sans-serif;
background:#f4f6f9;
padding:40px;
}

/* MAIN CONTAINER */

.checkout-container{
max-width:1050px;
margin:auto;
background:#fff;
padding:35px;
border-radius:12px;
display:flex;
gap:35px;
box-shadow:0 6px 25px rgba(0,0,0,0.08);
}

/* LEFT */

.checkout-left{
flex:1.6;
}

/* RIGHT SUMMARY */

.checkout-right{
flex:1;
background:#fafafa;
padding:25px;
border-radius:10px;
border:1px solid #eee;
height:fit-content;
}

/* HEADINGS */

h2{
margin-bottom:18px;
}

h3{
margin-top:25px;
margin-bottom:12px;
}

/* INPUTS */

.form-group input,
.form-group textarea{
width:100%;
padding:12px 14px;
border:1px solid #ddd;
border-radius:6px;
font-size:14px;
margin-bottom:14px;
box-sizing:border-box;
}

textarea{
height:85px;
resize:none;
}

input:focus,
textarea:focus{
border-color:#f2bd12;
outline:none;
}

/* PAYMENT BOX */

.payment-option{
display:flex;
align-items:center;
gap:10px;
border:1px solid #ddd;
padding:14px;
border-radius:8px;
margin-bottom:12px;
cursor:pointer;
}

.payment-option input{
width:auto;
}

/* BUTTONS */

.actions{
margin-top:15px;
}

.btn-order{
width:100%;
padding:15px;
background:#f2bd12;
border:none;
border-radius:30px;
font-weight:bold;
font-size:16px;
cursor:pointer;
margin-bottom:10px;
}

.btn-order:hover{
background:#e0a800;
}

.btn-back{
display:inline-block;
font-size:14px;
text-decoration:none;
color:#555;
}

/* ORDER ITEMS */

.order-item{
display:flex;
justify-content:space-between;
padding:8px 0;
border-bottom:1px dashed #ddd;
}

.order-total{
display:flex;
justify-content:space-between;
margin-top:15px;
padding-top:12px;
border-top:2px solid #ddd;
font-weight:bold;
font-size:18px;
}

/* MOBILE */

@media(max-width:768px){

.checkout-container{
flex-direction:column;
}

}

</style>

</head>

<body>

<div class="checkout-container">

<!-- LEFT SECTION -->

<form method="post" id="checkoutForm" class="checkout-left">

<h2>Billing Details</h2>

<div class="form-group">
<input type="text" name="name" required
value="<?= htmlspecialchars($userData['full_name'] ?? '') ?>"
placeholder="Full Name">
</div>

<div class="form-group">
<input type="email" name="email" required
value="<?= htmlspecialchars($userData['email'] ?? '') ?>"
placeholder="Email">
</div>

<div class="form-group">
<input type="text" name="phone" required
maxlength="10"
pattern="[0-9]{10}"
value="<?= htmlspecialchars($userData['mobile'] ?? '') ?>"
placeholder="Mobile Number">
</div>

<div class="form-group">
<textarea name="address" required
placeholder="Delivery Address"><?= htmlspecialchars($userData['address'] ?? '') ?></textarea>
</div>

<h2>Payment Method</h2>

<label class="payment-option">
<input type="radio" name="payment" value="Cash on Delivery" checked>
<span>Cash on Delivery</span>
</label>

<label class="payment-option">
<input type="radio" name="payment" value="Online">
<span>Online Payment (UPI / Card)</span>
</label>

<div class="actions">

<button type="button" onclick="processPayment()" class="btn btn-order">
Place Order
</button>

<a href="meal_cart.php" class="btn btn-back">
← Back to Cart
</a>

</div>

</form>


<!-- RIGHT SECTION -->

<div class="checkout-right">

<h2>Order Summary</h2>

<?php foreach($_SESSION['cart'] as $item): ?>

<div class="order-item">

<span><?= htmlspecialchars($item['name']) ?> × <?= $item['qty'] ?></span>

<strong>₹<?= $item['price'] * $item['qty'] ?></strong>

</div>

<?php endforeach; ?>

<div class="order-total">

<span>Total</span>

<span>₹<?= $total ?></span>

</div>

</div>

</div>


<script>

function processPayment(){

let payment=document.querySelector('input[name="payment"]:checked').value;

if(payment==="Cash on Delivery"){

submitOrder("");

return;

}

startRazorpay();

}

function startRazorpay(){

var options = {

"key":"rzp_test_SOgOqFKJNCRv41",

"amount":"<?= $total*100 ?>",

"currency":"INR",

"name":"FoodiHub",

"description":"Food Order Payment",

"handler":function(response){

submitOrder(response.razorpay_payment_id);

}

};

var rzp1=new Razorpay(options);

rzp1.open();

}

function submitOrder(payment_id){

let form=document.getElementById("checkoutForm");

let place=document.createElement("input");

place.type="hidden";
place.name="place_order";
place.value="1";

form.appendChild(place);

if(payment_id!=""){

let pay=document.createElement("input");

pay.type="hidden";
pay.name="razorpay_payment_id";
pay.value=payment_id;

form.appendChild(pay);

}

form.submit();

}

</script>

</body>
</html>