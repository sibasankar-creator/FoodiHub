<?php
include '../component/connection.php';

/* ADD PRODUCT */
if (isset($_POST['add_product'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];

    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];
    $path = "../images/products/" . $image_name;
    
    move_uploaded_file($tmp_name, $path);

    mysqli_query($conn,
        "INSERT INTO products (name, price, image)
         VALUES ('$name', '$price', 'images/products/$image_name')"
    );

    header("Location: product_manage.php");
    exit;
}
?>

<?php include '../include/heder.php'; ?>

<h2>Add Product</h2>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="price" placeholder="Price" step="0.01" required>
    <input type="file" name="image" required>
    <button type="submit" name="add_product">Add Product</button>
</form>

<hr>

<h2>Manage Products</h2>

<table class="admin-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php
$sn=1;
$result = mysqli_query($conn, "SELECT * FROM products");
while ($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?= $sn++; ?></td>
        <td><?= $row['name']; ?></td>
        <td>₹<?= $row['price']; ?></td>
        <td><img src="../<?= $row['image']; ?>" width="60"></td>
        <td>
            <a href="product_edit.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="product_delete.php?id=<?= $row['id']; ?>"
                onclick="return confirm('Delete this product?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>