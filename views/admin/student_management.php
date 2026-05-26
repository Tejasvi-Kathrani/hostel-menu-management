<h2>Student Management</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($users) && count($users) > 0): ?>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            <button type="submit" name="update">Update</button>
                        </form>

                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            <button type="submit" name="delete">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No students found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- ✅ PUT UPDATE FORM HERE -->
<?php if (isset($editUser)): ?>
<hr>
<h3>Update Student</h3>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $editUser['id']; ?>">

    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $editUser['name']; ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $editUser['email']; ?>" required><br><br>

    <label>Role:</label>
    <select name="role">
        <option value="student" <?php if ($editUser['role']=='student') echo 'selected'; ?>>Student</option>
        <option value="admin" <?php if ($editUser['role']=='admin') echo 'selected'; ?>>Admin</option>
    </select><br><br>

    <button type="submit" name="save_update">Save Changes</button>
</form>
<?php endif; ?>
<!-- END UPDATE FORM -->

<br>
<a href="/hostel_feedback/views/admin/dashboard.php">Back to Dashboard</a>
