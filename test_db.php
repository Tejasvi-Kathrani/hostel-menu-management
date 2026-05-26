<?php
// Tejasvi Kathrani 2086 FA1
require_once __DIR__ . '/config/database.php';

// Get PDO connection
$conn = (new Database())->getConnection();

try {
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<h3>✅ Database Connected & Working</h3>";
    echo "<b>Tables:</b><br>";
    foreach ($tables as $table) {
        echo "• $table<br>";
    }
} catch (PDOException $e) {
    echo "❌ Query failed: " . $e->getMessage();
}
?>
