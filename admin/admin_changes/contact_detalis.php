<?php
include '../component/connection.php';

/* ================= DELETE MESSAGE ================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id = $id");
    exit;
}

/* ================= FETCH MESSAGES ================= */
$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<?php include '../include/heder.php'; ?>

<h2>Contact Messages</h2>

<table class="admin-table">
    <tr>
        <th>#</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    <?php
$i = 1;
if (mysqli_num_rows($result) > 0):
while ($row = mysqli_fetch_assoc($result)):
?>
    <tr>
        <td><?= $i++; ?></td>
        <td><?= htmlspecialchars($row['full_name']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= htmlspecialchars($row['phone']); ?></td>
        <td><?= htmlspecialchars($row['subject']); ?></td>
        <td style="max-width:250px;">
            <?= nl2br(htmlspecialchars($row['message'])); ?>
        </td>
        <td><?= date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
        <td>
            <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Delete this message?')"
                style="color:red;">Delete</a>
        </td>
    </tr>
    <?php endwhile; else: ?>
    <tr>
        <td colspan="8" style="text-align:center;">No messages found</td>
    </tr>
    <?php endif; ?>
</table>