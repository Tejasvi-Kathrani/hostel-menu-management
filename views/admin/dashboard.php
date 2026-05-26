<?php
require_once __DIR__ . '/../../config/database.php';
include_once __DIR__ . '/../../public/layouts/header.php';
try {
$database = Database::getInstance();
$conn = $database->getConnection();


    // ✅ Count total users
    $stmtUsers = $conn->query("SELECT COUNT(*) AS total FROM users");
    $totalUsers = $stmtUsers->fetch(PDO::FETCH_ASSOC)['total'];

    // ✅ Count total feedback
    $stmtFeedback = $conn->query("SELECT COUNT(*) AS total FROM feedback");
    $totalFeedback = $stmtFeedback->fetch(PDO::FETCH_ASSOC)['total'];

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<h2>Admin Dashboard</h2>

<p>Total Users: <?= htmlspecialchars($totalUsers) ?></p>
<p>Total Feedback: <?= htmlspecialchars($totalFeedback) ?></p>

<a href="/hostel_feedback/public/admin/menu_management">Manage Menus</a> |
<a href="/hostel_feedback/public/admin/feedback_management">Manage Feedback</a> |
<a href="/hostel_feedback/public/admin/student_management">Manage Students</a>

<?php include_once __DIR__ . '/../../public/layouts/footer.php'; ?>