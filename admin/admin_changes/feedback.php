<?php
include '../component/connection.php';

$feedbacks = mysqli_query($conn, "SELECT * FROM feedback ORDER BY created_at DESC");
?>



<?php include '../include/heder.php';?>



<h2 class="page-title">⭐ User Feedback</h2>

<div class="feedback-box">

    <?php if(mysqli_num_rows($feedbacks) > 0): ?>
    <?php while($f = mysqli_fetch_assoc($feedbacks)): ?>

    <div class="feedback-card">
        <strong><?= htmlspecialchars($f['name']) ?></strong>

        <div class="feedback-meta">
            <?= htmlspecialchars($f['email']) ?> |
            <?= date('d M Y, h:i A', strtotime($f['created_at'])) ?>
        </div>

        <div class="stars">
            <?php for($i=1;$i<=5;$i++): ?>
            <?= $i <= $f['rating'] ? '★' : '☆' ?>
            <?php endfor; ?>
        </div>

        <p><?= nl2br(htmlspecialchars($f['message'])) ?></p>
    </div>

    <?php endwhile; ?>
    <?php else: ?>
    <p class="no-feedback">No feedback submitted yet.</p>
    <?php endif; ?>

</div>