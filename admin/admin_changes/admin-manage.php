<?php
include '../component/connection.php';

/* ADD ADMIN */
if (isset($_POST['add_admin'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,
        "INSERT INTO admin (username, password)
         VALUES ('$username', '$password')"
    );

    header("Location: admin-manage.php");
    exit;
}
?>

<?php include '../include/heder.php'; ?>

<h2>Add Admin</h2>

<form method="post" class="admin-form">
    <input type="text" name="username" placeholder="Admin Username" required>
    <input type="password" name="password" placeholder="Admin Password" required>
    <button type="submit" name="add_admin">Add Admin</button>
</form>

<hr>

<h2>Manage Admin</h2>

<table class="admin-table">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Action</th>
    </tr>

<?php
$sn=1;
$result = mysqli_query($conn, "SELECT * FROM admin");
while ($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?= $sn++; ?></td>
        <td><?= $row['username']; ?></td>
        <td>
            <a href="edit-admin.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="delete-admin.php?id=<?= $row['id']; ?>"
               onclick="return confirm('Are you sure to delete this admin?')">
               Delete
            </a>
        </td>
    </tr>
<?php } ?>
</table>


