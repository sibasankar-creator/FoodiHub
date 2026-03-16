<?php
include '../component/connection.php';

/* ================= ADD PRODUCT ================= */
if (isset($_POST['add_product'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $price    = (float) $_POST['price'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);

    /* IMAGE UPLOAD */
    $imageName = time() . '_' . $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];
    $uploadDir = "../images/products/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    move_uploaded_file($tmpName, $uploadDir . $imageName);

    /* ✅ STORE RELATIVE PATH (NO admin/) */
    $imagePath = "images/products/" . $imageName;

    mysqli_query($conn, "
        INSERT INTO product_meal (name, price, image, category)
        VALUES ('$name', '$price', '$imagePath', '$category')
    ");

    header("Location: meal.php");
    exit;
}
?>

<?php include '../include/heder.php'; ?>

<h2>Add Product</h2>

<form method="post" enctype="multipart/form-data" class="admin-form">

    <input type="text" name="name" placeholder="Product Name" required>

    <input type="number" name="price" placeholder="Price" step="0.01" required>

    <!-- CATEGORY -->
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
        <option value="">Select Category</option>
        <option value="veg">Veg</option>
        <option value="non-veg">Non-Veg</option>
    </select>

    <input type="file" name="image" accept="image/*" required>

    <button type="submit" name="add_product">Add Product</button>
</form>

<hr>

<h2>Manage Products</h2>

<table class="admin-table">
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php
$i = 1;
$result = mysqli_query($conn, "SELECT * FROM product_meal ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?= $i++; ?></td>
        <td><?= htmlspecialchars($row['name']); ?></td>
        <td><?= ucfirst($row['category']); ?></td>
        <td>₹<?= number_format($row['price'], 2); ?></td>
        <td>
            <img src="../<?= $row['image']; ?>" width="60" style="border-radius:8px;">
        </td>
        <td>
            <a href="meal_edit.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="meal_delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>