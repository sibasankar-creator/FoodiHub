<?php
include '../component/connection.php';


/* DELETE USER */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: dashboard.php");
    exit;
}

/* SEARCH */
$search = '';
$where  = '';

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where  = "WHERE full_name LIKE '%$search%' 
               OR username LIKE '%$search%' 
               OR email LIKE '%$search%'";
}

/* TOTAL USERS */
$userCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users")
)['total'];

/* FETCH USERS */
$users = mysqli_query($conn, "SELECT * FROM users $where ORDER BY id DESC");
$sn=1;
?>


<?php include '../include/heder.php';?>

<div class="header">
    <h style="font-size:44px;">👤 User Management</h>
</div>

<!-- STATS -->
<div class="stats">
    <div class="stat-box">
        <h2><?= $userCount ?></h2>
        <p>Total Registered Users</p>
    </div>
</div>

<!-- SEARCH -->
<div class="search-box">
    <form method="get">
        <input type="text" name="search" placeholder="Search by name, username or email"
            value="<?= htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<!-- TABLE -->
<div class="table-box">
    <h2>User List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Address</th>
            <th>Pincode</th>
            <th>Action</th>
        </tr>

        <?php if (mysqli_num_rows($users) > 0): ?>
        <?php while ($u = mysqli_fetch_assoc($users)): ?>
        <tr>
            <td><?= $sn++; ?></td>
            <td><?= htmlspecialchars($u['full_name']); ?></td>
            <td><?= htmlspecialchars($u['username']); ?></td>
            <td><?= htmlspecialchars($u['email']); ?></td>
            <td><?= htmlspecialchars($u['mobile']); ?></td>
            <td><?= htmlspecialchars($u['address']); ?></td>
            <td><?= htmlspecialchars($u['pincode']); ?></td>

            <td>
                <a class="btn-del" onclick="return confirm('Delete this user?')"
                    href="dashboard.php?delete=<?= $u['id']; ?>">
                    Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php else: ?>
        <tr>
            <td colspan="7">No users found</td>
        </tr>
        <?php endif; ?>
    </table>
</div>