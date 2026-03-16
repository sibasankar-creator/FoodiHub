<?php
include '../component/connection.php';

$id = (int)$_GET['id'];

/* Fetch order */
$order = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM orders WHERE id=$id")
);

/* Fetch items */
$items = mysqli_query($conn,
    "SELECT * FROM order_items WHERE order_id=$id"
);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Order Details</title>
    <style>
    /* ===== RESET ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #f4f6f9;
        padding: 30px;
        color: #333;
    }

    /* ===== PAGE TITLE ===== */
    h2 {
        font-size: 26px;
        margin-bottom: 15px;
        color: #222;
    }

    h3 {
        margin-top: 35px;
        margin-bottom: 10px;
        font-size: 22px;
        color: #222;
    }

    /* ===== ORDER INFO BOX ===== */
    .box {
        background: #ffffff;
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        max-width: 700px;
    }

    .box p {
        font-size: 15px;
        margin-bottom: 10px;
        line-height: 1.5;
    }

    .box strong {
        color: #000;
    }

    /* ===== STATUS FORM ===== */
    .box form {
        margin-top: 20px;
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .box select {
        padding: 8px 14px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        cursor: pointer;
    }

    .box button {
        padding: 9px 20px;
        background: #ff7a00;
        border: none;
        border-radius: 25px;
        color: #fff;
        font-weight: bold;
        cursor: pointer;
    }

    .box button:hover {
        background: #e96b00;
    }

    /* ===== TABLE ===== */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    th {
        background: #ff7a00;
        color: #fff;
        padding: 12px;
        font-size: 15px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        text-align: center;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: #f9f9f9;
    }

    /* ===== TOTAL COLUMN ===== */
    td:last-child {
        font-weight: bold;
        color: #000;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {

        body {
            padding: 15px;
        }

        .box {
            max-width: 100%;
        }

        table {
            font-size: 13px;
        }

        th,
        td {
            padding: 8px;
        }

        .box form {
            flex-direction: column;
            align-items: flex-start;
        }

        .box button {
            width: 100%;
        }
    }
    </style>
</head>

<body>

    <h2>Order #<?= $order['id']; ?></h2>

    <div class="box">
        <p><strong>Name:</strong> <?= $order['full_name']; ?></p>
        <p><strong>Email:</strong> <?= $order['email']; ?></p>
        <p><strong>Phone:</strong> <?= $order['phone']; ?></p>
        <p><strong>Address:</strong> <?= $order['address']; ?></p>
        <p><strong>Payment:</strong> <?= $order['payment_method']; ?></p>
        <p><strong>Total:</strong> ₹<?= $order['total_amount']; ?></p>

        <form method="post" action="update_order_status.php">
            <input type="hidden" name="id" value="<?= $order['id']; ?>">

            <select name="status">
                <option <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option <?= $order['status']=='Processing'?'selected':'' ?>>Processing</option>
                <option <?= $order['status']=='Delivered'?'selected':'' ?>>Delivered</option>
            </select>

            <button type="submit">Update Status</button>
        </form>
    </div>

    <h3>Ordered Items</h3>

    <table>
        <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>

        <?php while($item=mysqli_fetch_assoc($items)): ?>
        <tr>
            <td><?= $item['product_name']; ?></td>
            <td>₹<?= $item['price']; ?></td>
            <td><?= $item['quantity']; ?></td>
            <td>₹<?= $item['price']*$item['quantity']; ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</body>

</html>