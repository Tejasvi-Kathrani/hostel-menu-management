<?php
// Tejasvi Kathrani 2086 FA1
class Database {
    private static $instance = null;
    private $connection;

    private $host = 'localhost';
    private $db_name = 'hostel_feedback_db';
    private $username = 'root';
    private $password = '';

    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // echo "✅ Database Connected Successfully<br>";
        } catch (PDOException $e) {
            echo "❌ Connection failed: " . $e->getMessage();
        }
    }

    // Singleton instance getter
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Get PDO connection
    public function getConnection() {
        return $this->connection;
    }
}
?>
