<?php
// Tejasvi Kathrani 2086 FA1
require_once __DIR__ . '/../config/database.php';

class MenuModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Fetch today's menu
    public function getTodayMenu() {
        $sql = "SELECT meal_type, item_name, description 
                FROM menu 
                WHERE day = CURDATE()";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create new menu item
    public function createMenu($day, $meal_type, $item_name, $description) {
        $sql = "INSERT INTO menu (day, meal_type, item_name, description)
                VALUES (:day, :meal_type, :item_name, :description)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':day'         => $day,
            ':meal_type'   => $meal_type,
            ':item_name'   => $item_name,
            ':description' => $description
        ]);
    }

    // Get all menus
    public function getMenus(): array {
        $query = "SELECT * FROM menu ORDER BY day DESC, meal_type ASC";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update menu
    public function updateMenu($id, $item_name, $description) {
        $sql = "UPDATE menu 
                SET item_name = :item_name, description = :description 
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':item_name' => $item_name,
            ':description' => $description,
            ':id' => $id
        ]);
    }

    // Delete menu
    public function deleteMenu($id) {
        $sql = "DELETE FROM menu WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Correct duplicate validation (PDO only)
    // Used for both create and update
    public function existsMenu($day, $meal_type, $excludeId = null) {
        $sql = "SELECT COUNT(*) 
                FROM menu 
                WHERE day = :day AND meal_type = :meal_type";

        $params = [
            ':day' => $day,
            ':meal_type' => $meal_type
        ];

        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params[':id'] = $excludeId;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }
} 
?>
