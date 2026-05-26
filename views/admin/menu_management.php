<?php 
// Show success / error messages (if set)
if (!empty($message)) {
    echo "<p style='color:green; font-weight:bold;'>$message</p>";
}
if (!empty($error)) {
    echo "<p style='color:red; font-weight:bold;'>$error</p>";
}
?>

<h3>Add New Menu Item</h3>
<form method="POST">
    <input type="hidden" name="create" value="1">

    <label>Day:
        <input type="date" name="day" required>
    </label>

    <label>Meal Type:
        <select name="meal_type" required>
            <option value="lunch">Lunch</option>
            <option value="dinner">Dinner</option>
        </select>
    </label>

    <label>Item Name:
        <input type="text" name="item_name" required>
    </label>

    <label>Description:
        <input type="text" name="description">
    </label>

    <button type="submit">Add</button>
</form>

<hr>

<h3>Existing Menus</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>Day</th>
            <th>Meal</th>
            <th>Item</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($menus)): ?>
            <?php foreach ($menus as $menu): ?>
                <tr>
                    <form method="POST">
                        <td>
                            <input type="date" 
                                   name="day" 
                                   value="<?= htmlspecialchars($menu['day']) ?>" 
                                   readonly>
                        </td>

                        <td><?= htmlspecialchars($menu['meal_type']) ?></td>

                        <td>
                            <input type="text" 
                                   name="item_name" 
                                   value="<?= htmlspecialchars($menu['item_name']) ?>">
                        </td>

                        <td>
                            <input type="text" 
                                   name="description" 
                                   value="<?= htmlspecialchars($menu['description']) ?>">
                        </td>

                        <td>
                            <input type="hidden" name="id" value="<?= $menu['id']; ?>">

                            <button type="submit" name="update">Update</button>

                            <button type="submit" 
                                    name="delete" 
                                    onclick="return confirm('Delete this item?')">
                                Delete
                            </button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">No menus found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<br>
<a href="/hostel_feedback/views/admin/dashboard.php">Back to Dashboard</a>
