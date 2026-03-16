<?php
session_start();
include 'admin/component/connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: choose-login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$msg = $err = "";

/* FETCH USER */
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id")
);

$email = $user['email'];

/* ORDER COUNTS */
$totalOrders = mysqli_fetch_row(mysqli_query(
    $conn,"SELECT COUNT(*) FROM orders WHERE email='$email'"
))[0];

$delivered = mysqli_fetch_row(mysqli_query(
    $conn,"SELECT COUNT(*) FROM orders WHERE email='$email' AND status='Delivered'"
))[0];

$cancelled = mysqli_fetch_row(mysqli_query(
    $conn,"SELECT COUNT(*) FROM orders WHERE email='$email' AND status='Cancelled'"
))[0];

$pending = $totalOrders - ($delivered + $cancelled);

/* UPDATE PROFILE */
if (isset($_POST['update_profile'])) {

    $name    = mysqli_real_escape_string($conn,$_POST['full_name']);
    $email_n = mysqli_real_escape_string($conn,$_POST['email']);
    $mobile  = mysqli_real_escape_string($conn,$_POST['mobile']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $pincode = mysqli_real_escape_string($conn,$_POST['pincode']);

    mysqli_query($conn,"
        UPDATE users SET 
        full_name='$name',
        email='$email_n',
        mobile='$mobile',
        address='$address',
        pincode='$pincode'
        WHERE id=$user_id
    ");

    $msg = "✅ Profile updated successfully";

    // Refresh user data after update
    $user = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id")
    );
}


/* UPDATE PASSWORD */
if (isset($_POST['update_password'])) {
    if (password_verify($_POST['old_password'], $user['password'])) {
        $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        mysqli_query($conn,"UPDATE users SET password='$hash' WHERE id=$user_id");
        $msg = "🔐 Password updated successfully";
    } else {
        $err = "❌ Old password is incorrect";
    }
}

/* FETCH ORDERS */
$orders = mysqli_query($conn,
    "SELECT * FROM orders WHERE email='$email' ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html>

<head>
    <title>My Dashboard | FoodiHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
    /* ================= VARIABLES ================= */
    :root {
        --primary: #ff7a00;
        --primary-light: #fff7ed;
        --sidebar-bg: #111827;
        --bg-body: #f1f5f9;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --white: #ffffff;
        --radius: 20px;
        --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    /* ================= RESET & BASE ================= */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    body {
        background-color: var(--bg-body);
        color: var(--text-main);
    }

    .dashboard {
        display: flex;
        min-height: 100vh;
    }

    /* ================= SIDEBAR (Desktop) ================= */
    .sidebar {
        width: 280px;
        background: var(--sidebar-bg);
        color: var(--white);
        padding: 40px 24px;
        position: sticky;
        top: 0;
        height: 100vh;
        flex-shrink: 0;
        z-index: 100;
    }

    .sidebar h2 {
        font-size: 1.2rem;
        margin-bottom: 40px;
        padding-left: 15px;
        border-left: 4px solid var(--primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        padding: 14px 18px;
        color: #9ca3af;
        text-decoration: none;
        border-radius: 12px;
        margin-bottom: 8px;
        font-weight: 500;
        transition: 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: var(--primary);
        color: var(--white);
        box-shadow: 0 10px 15px -3px rgba(255, 122, 0, 0.2);
    }

    .sidebar .logout {
        margin-top: 40px;
        border: 1px solid rgba(248, 113, 113, 0.2);
        color: #f87171;
    }



    /* ================= MAIN CONTENT ================= */
    .main {
        flex: 1;
        padding: 40px;
        max-width: 1100px;
        margin: 0 auto;
    }

    /* CARDS */
    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .card {
        background: var(--white);
        padding: 24px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        transition: transform 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card h1 {
        font-size: 2rem;
        color: var(--primary);
        font-weight: 800;
    }

    .card span {
        color: var(--text-muted);
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* SECTIONS */
    .section {
        background: var(--white);
        padding: 30px;
        border-radius: var(--radius);
        margin-bottom: 30px;
        box-shadow: var(--shadow);
    }

    .section h3 {
        margin-bottom: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    input,
    textarea {
        width: 100%;
        padding: 14px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        margin-bottom: 16px;
        outline: none;
    }

    input:focus {
        border-color: var(--primary);
        background: #fff;
    }

    .btn {
        background: var(--primary);
        color: #fff;
        padding: 14px 28px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
    }

    /* TABLE STYLES */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        padding: 15px;
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
    }

    .status {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .Delivered {
        background: #dcfce7;
        color: #166534;
    }

    .Pending {
        background: #fef9c3;
        color: #854d0e;
    }

    .Cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .cancel-btn {
        color: #ef4444;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
    }

    /* ================= MOBILE OPTIMIZATION (THE FIX) ================= */
    @media (max-width: 768px) {
        .dashboard {
            flex-direction: column;
        }

        /* Modern Top Navigation for Mobile */
        .sidebar {
            width: 100%;
            height: auto;
            padding: 15px;
            position: sticky;
            top: 0;
            display: flex;
            overflow-x: auto;
            /* Allow horizontal scroll for menu items */
            gap: 8px;
            border-radius: 0 0 20px 20px;
            scrollbar-width: none;
            /* Hide scrollbar */
        }

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .sidebar h2,
        .sidebar .logout {
            display: none;
        }

        .sidebar a {
            padding: 8px 16px;
            margin-bottom: 0;
            white-space: nowrap;
            font-size: 13px;
            background: rgba(255, 255, 255, 0.05);
        }

        .main {
            padding: 20px 15px;
        }

        /* Grid for Stats */
        .cards {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .card {
            padding: 15px;
            text-align: center;
        }

        .card h1 {
            font-size: 1.4rem;
        }

        /* Form Spacing */
        .section {
            padding: 20px;
        }

        /* Table to Card View */
        thead,
        th {
            display: none;
        }

        tr {
            display: block;
            background: #fff;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }

        td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border: none;
            font-size: 14px;
        }

        td:not(:last-child) {
            border-bottom: 1px dashed #f1f5f9;
        }

        /* Labels for Mobile Cards */
        td::before {
            content: attr(data-label);
            font-weight: 700;
            color: var(--text-muted);
            font-size: 12px;
            text-transform: uppercase;
        }
    }
    </style>
</head>

<body>

    <div class="dashboard">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <h2><?= htmlspecialchars($user['full_name']); ?></h2>
            <a class="active">Dashboard</a>
            <a href="#profile">Update Profile</a>
            <a href="#password">Change Password</a>
            <a href="#orders">Order History</a>
            <a href="index.php">Back To Home</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <!-- MAIN -->
        <div class="main">

            <?php if($msg): ?><p class="msg"><?= $msg ?></p><?php endif; ?>
            <?php if($err): ?><p class="err"><?= $err ?></p><?php endif; ?>

            <!-- SUMMARY -->
            <div class="cards">
                <div class="card">
                    <h1><?= $totalOrders ?></h1><span>Total Orders</span>
                </div>
                <div class="card">
                    <h1><?= $delivered ?></h1><span>Delivered</span>
                </div>
                <div class="card">
                    <h1><?= $pending ?></h1><span>Pending</span>
                </div>
                <div class="card">
                    <h1><?= $cancelled ?></h1><span>Cancelled</span>
                </div>
            </div>

            <!-- UPDATE PROFILE -->
            <div class="section" id="profile">
                <form method="post">
                    <input type="text" name="full_name" value="<?= $user['full_name'] ?>" required>

                    <input type="email" name="email" value="<?= $user['email'] ?>" required>

                    <input type="text" name="mobile" value="<?= $user['mobile'] ?>" pattern="[0-9]{10}"
                        placeholder="Mobile Number" required>

                    <textarea name="address"><?= $user['address'] ?></textarea>

                    <input type="text" name="pincode" value="<?= $user['pincode'] ?>" pattern="[0-9]{6}"
                        placeholder="Pincode">

                    <button name="update_profile" class="btn">Save Profile</button>
                </form>
            </div>

            <!-- CHANGE PASSWORD -->
            <div class="section" id="password">
                <h3>Change Password</h3>
                <form method="post">
                    <input type="password" name="old_password" placeholder="Old Password" required>
                    <input type="password" name="new_password" placeholder="New Password" required>
                    <button name="update_password" class="btn">Update Password</button>
                </form>
            </div>

            <!-- ORDER HISTORY -->
            <div class="section" id="orders">
                <h3>Order History</h3>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            $sn=1;
                            while($o=mysqli_fetch_assoc($orders)): ?>
                            <tr>
                                
                                <td data-label="Order"><?php echo $sn++; ?></td>

                                <td data-label="Date">
                                    <?= date('d M Y',strtotime($o['created_at'])) ?>
                                </td>

                                <td data-label="Status">
                                    <span class="status <?= $o['status'] ?>">
                                        <?= $o['status'] ?>
                                    </span>
                                </td>

                                <td data-label="Total">
                                    ₹<?= $o['total_amount'] ?>
                                </td>

                                <td data-label="Action">
                                    <?php if($o['status'] == 'Pending'): ?>
                                    <a href="why_cancle.php?id=<?= $o['id']; ?>" class="cancel-btn">
                                        Cancel
                                    </a>
                                    <?php else: ?>
                                    -
                                    <?php endif; ?>
                                </td>

                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</body>

</html>