<!DOCTYPE html>
<html>
<head>
    <title>Give Feedback</title>
    <link rel="stylesheet" href="/hostel_feedback/assets/styles.css">
</head>
<body>
    <h2>Give Feedback</h2>

    <form method="POST" action="">
        <label>Select Menu Item:</label>
        <select name="menu_id" required>
            <?php foreach ($menus as $menu): ?>
                <option value="<?= htmlspecialchars($menu['id']) ?>">
                    <?= htmlspecialchars($menu['meal_type']) ?> - <?= htmlspecialchars($menu['item_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Rating (1–5):</label>
        <input type="number" name="rating" min="1" max="5" required><br><br>

        <label>Comment:</label><br>
        <textarea name="comment" rows="4" cols="40" required></textarea><br><br>

        <button type="submit">Submit Feedback</button>
    </form>

    <br>
    <a href="/hostel_feedback/public/student/dashboard">Back to Dashboard</a>
</body>
</html>
