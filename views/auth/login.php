<?php include_once __DIR__ . '/../../public/layouts/header.php';?>
<div class="login-form">
<h2>Login</h2>

<?php if (isset($success)) echo "<div style='background-color:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:15px;font-weight:bold;'>$success</div>"; ?>
<?php if (isset($error)) echo "<div style='background-color:#f8d7da;color:#721c24;padding:10px;border-radius:5px;margin-bottom:15px;font-weight:bold;'>$error</div>"; ?>
<form method="POST" action="/hostel_feedback/public/login">
    <label>Email</label>
    <input type="email" name="email" required><br><br>

    <label>Password</label>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>
<br>
<a href="/hostel_feedback/public/register">Register</a>
</div>
<?php include_once __DIR__ . '/../../public/layouts/footer.php'; ?>