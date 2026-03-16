<?php
include '../component/connection.php';

if (!isset($_GET['id'])) {
    header("Location: product_manage.php");
    exit;
}

$id = (int) $_GET['id'];

$product = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id=$id")
);

if (isset($_POST['update_product'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $tmp_name   = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp_name, "../images/products/$image_name");

        mysqli_query($conn,
            "UPDATE products 
             SET name='$name', price='$price', image='images/products/$image_name'
             WHERE id=$id"
        );
    } else {
        mysqli_query($conn,
            "UPDATE products 
             SET name='$name', price='$price'
             WHERE id=$id"
        );
    }

    header("Location: product_manage.php");
    exit;
}
?>

<?php include '../include/heder.php'; ?>

<h2>Edit Product</h2>

<form method="post" enctype="multipart/form-data" class="admin-form">
    <input type="text" name="name" value="<?= $product['name']; ?>" required>
    <input type="number" name="price" value="<?= $product['price']; ?>" step="0.01" required>
    <input type="file" name="image">
    <button type="submit" name="update_product">Update Product</button>
</form>

<?php include '../include/footer.php'; ?>
