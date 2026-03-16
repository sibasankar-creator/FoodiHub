<?php
include '../component/connection.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin | Orders</title>
    <style>
    /* ================= VARIABLES ================= */
    :root {
        --primary: #ff7a00;
        --primary-soft: #fff7ed;
        --bg-main: #f8fafc;
        --white: #ffffff;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border: #f1f5f9;
        --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        --radius: 12px;
    }



    h2 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 25px;
        letter-spacing: -0.5px;
    }

    /* ================= FILTER SECTION ================= */
    form {
        background: var(--white);
        padding: 15px 25px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        border: 1px solid var(--border);
        display: inline-flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    form label {
        font-size: 14px;
        color: var(--text-muted);
    }

    select {
        padding: 10px 15px;
        border-radius: 8px;
        border: 1.5px solid var(--border);
        background: #fcfcfc;
        font-weight: 600;
        color: var(--text-dark);
        cursor: pointer;
        outline: none;
        transition: 0.3s;
    }

    select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-soft);
    }

    /* ================= ORDERS TABLE ================= */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        border: 1px solid var(--border);
    }

    th {
        background: #fafbfc;
        /* Removed the yellow background for a cleaner look */
        color: var(--text-muted);
        padding: 18px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: left;
        border-bottom: 2px solid var(--border);
    }

    /* Center specific columns */
    th:nth-child(1),
    td:nth-child(1),
    th:nth-child(5),
    td:nth-child(5),
    th:nth-child(7),
    td:nth-child(7) {
        text-align: center;
    }

    td {
        padding: 16px 18px;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
        color: #4b5563;
        font-weight: 500;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background-color: #fdfdfd;
    }

    /* ================= STATUS BADGES ================= */
    /* This automatically styles the status text based on its content */
    td:nth-child(6) {
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
    }

    /* We can't easily target text content with CSS alone, 
   but we can style the container */
    .status-pill {
        padding: 6px 12px;
        border-radius: 20px;
        display: inline-block;
    }

    /* ================= BUTTONS ================= */
    a.btn {
        padding: 8px 16px;
        background: #eff6ff;
        /* Soft Blue */
        color: #2563eb;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        transition: all 0.2s;
        display: inline-block;
    }

    a.btn:hover {
        background: #2563eb;
        color: #fff;
        transform: translateY(-1px);
    }

    /* Delete Button */
    a.btn[style*="red"] {
        background: #fef2f2 !important;
        color: #ef4444 !important;
    }

    a.btn[style*="red"]:hover {
        background: #ef4444 !important;
        color: #fff !important;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 900px) {
        body {
            padding: 15px;
        }

        table {
            font-size: 13px;
        }

        th,
        td {
            padding: 12px 10px;
        }
    }
    </style>
</head>

<body>

    <?php include '../include/heder.php'; ?>

    <h2>All Orders</h2>

    <!-- FILTER -->
    <form method="GET" style="margin-bottom:15px;">
        <label><strong>Filter by Status:</strong></label>
        <select name="status" onchange="this.form.submit()" style="padding:6px;">
            <option value="">All</option>
            <option value="Pending" <?= (isset($_GET['status']) && $_GET['status']=='Pending')?'selected':''; ?>>Pending
            </option>
            <option value="Processing" <?= (isset($_GET['status']) && $_GET['status']=='Processing')?'selected':''; ?>>
                Processing</option>
            <option value="Delivered" <?= (isset($_GET['status']) && $_GET['status']=='Delivered')?'selected':''; ?>>
                Delivered</option>
        </select>
    </form>

    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Payment</th>
            <th>Total</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
$sn = 1;
$where = "";

if (isset($_GET['status']) && $_GET['status'] != "") {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where = "WHERE status='$status'";
}

$result = mysqli_query($conn, "SELECT * FROM orders $where ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result)):
?>
        <tr>
            <td><?= $sn++; ?></td>
            <td><?= htmlspecialchars($row['full_name']); ?></td>
            <td><?= $row['phone']; ?></td>
            <td><?= $row['payment_method']; ?></td>
            <td>₹<?= $row['total_amount']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a class="btn" href="order_detail.php?id=<?= $row['id']; ?>">View</a>
                <a class="btn" style="background:red;margin-left:5px;" href="delete_order.php?id=<?= $row['id']; ?>"
                    onclick="return confirm('Are you sure you want to delete this order?');">
                    Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</body>

</html>