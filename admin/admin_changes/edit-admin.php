<?php
include '../component/connection.php';

/* CHECK ID */
if (!isset($_GET['id'])) {
    header("Location: manage_admin.php");
    exit;
}

$id = (int) $_GET['id'];

/* FETCH ADMIN DATA */
$result = mysqli_query($conn, "SELECT * FROM admin WHERE id = $id");
$admin = mysqli_fetch_assoc($result);

if (!$admin) {
    header("Location: admin-manage.php");
    exit;
}

/* UPDATE ADMIN */
if (isset($_POST['update'])) {
    $username = $_POST['username'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query(
            $conn,
            "UPDATE admin 
             SET username='$username', password='$password'
             WHERE id=$id"
        );
    } else {
        mysqli_query(
            $conn,
            "UPDATE admin 
             SET username='$username'
             WHERE id=$id"
        );
    }

    header("Location: admin-manage.php");
    exit;
}
?>

<?php include '../include/heder.php'; ?>

<h2>Edit Admin</h2>

<form method="post" class="admin-form">
    <label>Username</label>
    <input type="text" name="username" value="<?= htmlspecialchars($admin['username']); ?>" required>

    <label>New Password (optional)</label>
    <input type="password" name="password">

    <button type="submit" name="update">Update Admin</button>
</form>

<?php include '../include/footer.php'; ?>