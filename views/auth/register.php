<?php include_once __DIR__ . '/../../public/layouts/header.php';?>
<div class="register-form">
<h2>Register</h2>
<?php if (isset($error)) echo "<div class='custom-alert custom-alert-danger'>$error</div>"; ?>
<form method="POST"action="/hostel_feedback/public/register" >
    <div class="custom-form-group">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <label>confirm password:</label>
        <input type="password" name="confirm_password" required><br><br>

   <button type="submit"> Register</button><br><br>
</form>
<a href="/hostel_feedback/views/auth/login.php">Login</a>
</div>
<?php include_once __DIR__ . '/../../public/layouts/footer.php'; ?>