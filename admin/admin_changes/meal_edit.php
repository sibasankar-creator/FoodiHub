<?php
include '../component/connection.php';

/* ================= FETCH PRODUCT ================= */
if (!isset($_GET['id'])) {
    header("Location: meal.php");
    exit;
}

$id = (int)$_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM product_meal WHERE id = $id");
if (mysqli_num_rows($res) !== 1) {
    header("Location: meal.php");
    exit;
}

$product = mysqli_fetch_assoc($res);

/* ================= UPDATE PRODUCT ================= */
if (isset($_POST['update_product'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $price    = (float) $_POST['price'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    /* IMAGE UPDATE (OPTIONAL) */
    if (!empty($_FILES['image']['name'])) {

        // delete old image
        if (file_exists("../" . $product['image'])) {
            unlink("../" . $product['image']);
        }

        $newImage = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../images/products/" . $newImage
        );

        $imagePath = "images/products/" . $newImage;

        mysqli_query($conn, "
            UPDATE product_meal
            SET name='$name', price='$price', category='$category', image='$imagePath'
            WHERE id=$id
        ");

    } else {

        mysqli_query($conn, "
            UPDATE product_meal
            SET name='$name', price='$price', category='$category'
            WHERE id=$id
        ");
    }

    header("Location: meal.php");
    exit;
}
?>

<?php include '../include/heder.php'; ?>

<h2>Edit Product</h2>

<form method="post" enctype="multipart/form-data" class="admin-form">

    <input type="text" name="name" required value="<?= htmlspecialchars($product['name']); ?>">

    <input type="number" name="price" step="0.01" required value="<?= $product['price']; ?>">

    <select name="category" required style="
            width:100%;
            padding:10px 12px;
            margin-bottom:15px;
            font-size:14px;
            border:1px solid #d1d5db;
            border-radius:6px;
            background:#fafafa;
            color:#111827;
            cursor:pointer;
        ">
        <option value="veg">Veg</option>
        <option value="non-veg">Non-Veg</option>
    </select>

    <p>Current Image:</p>
    <img src="../<?= $product['image']; ?>" width="80" style="border-radius:8px;"><br><br>

    <input type="file" name="image" accept="image/*">

    <button type="submit" name="update_product">Update Product</button>
</form>

<?php include '../include/footer.php'; ?>