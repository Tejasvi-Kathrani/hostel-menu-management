
<?php include_once __DIR__ . '/../../public/layouts/header.php';?>
<h2>Feedback Management</h2>

<table border="1" cellpadding="6">
    <tr>
        <th>User name</th>
        <th>Item name</th>
        <th>Rating</th>
        <th>Comment</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($feedbacks)): ?>
        <?php foreach ($feedbacks as $fb): ?>
            <tr>
                <td><?= htmlspecialchars($fb['username']) ?></td>
                <td><?= htmlspecialchars($fb['menu_name']) ?></td>
                <td><?= htmlspecialchars($fb['rating']) ?></td>
                <td><?= htmlspecialchars($fb['comment']) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= $fb['id'] ?>">
                        <button type="submit" name="delete">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="5">No feedback found.</td></tr>
    <?php endif; ?>
</table>

<p><a href="/hostel_feedback/views/admin/dashboard.php">Back to Dashboard</a></p>
<?php include_once __DIR__ . '/../../public/layouts/footer.php'; ?>