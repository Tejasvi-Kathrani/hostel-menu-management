<!-- Tejasvi Kathrani 2086 FA1
<h2>All Feedback</h2>

<?php if (!empty($feedbackHistory)): ?>
    <table border="1" cellpadding="6" cellspacing="0" style="border-collapse: collapse;">
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Menu ID</th>
            <th>Rating</th>
            <th>Comment</th>
        </tr>
        <?php foreach ($feedbackHistory as $fb): ?>
            <tr>
                <td><?php echo htmlspecialchars($fb['id']); ?></td>
                <td><?php echo htmlspecialchars($fb['user_id']); ?></td>
                <td><?php echo htmlspecialchars($fb['menu_id']); ?></td>
                <td><?php echo htmlspecialchars($fb['rating']); ?>/5</td>
                <td><?php echo htmlspecialchars($fb['comment']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>No feedback history found.</p>
<?php endif; ?>

<br>
<a href="/hostel_feedback/public/student/dashboard" class="custom-btn">Back to Dashboard</a> -->
