<?php include_once __DIR__ . '/../../public/layouts/header.php'; ?>

<h1>Student Dashboard</h1>
<!-- Tejasvi Kathrani 2086 FA1 -->
<h2>Today's Menu</h2>
<?php if (!empty($todayMenu)): ?>
    <ul>
        <?php foreach ($todayMenu as $menu): ?>
            <li><?php echo htmlspecialchars($menu['meal_type']) . ': ' . htmlspecialchars($menu['item_name']); ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No menu available for today.</p>
<?php endif; ?>



<h2>Your Feedbacks</h2>
<ul class="custom-list-group">
    <?php if (!empty($feedbackHistory)): ?>
        <?php foreach ($feedbackHistory as $fb): ?>
            <li class="custom-list-group-item">
                <?php echo $fb['meal_type'] . ': ' . $fb['item_name'] . ' — Rating: ' . $fb['rating'] . '/5 — "' . $fb['comment'] . '"'; ?>
            </li>
        <?php endforeach; ?>
    <?php else: ?>
        <li class="custom-list-group-item">You haven’t given any feedback yet.</li>
    <?php endif; ?>
</ul>



<a href="/hostel_feedback/public/student/menu">View Menu</a>
<a href="/hostel_feedback/public/student/feedback">Give Feedback</a>
<!-- <a href="/hostel_feedback/public/student/feedback_history" class="custom-btn">Feedback History</a> -->

<?php include_once __DIR__ . '/../../public/layouts/footer.php'; ?>