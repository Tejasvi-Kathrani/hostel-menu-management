<?php
// Tejasvi Kathrani 2086 FA1
require_once __DIR__ . '/../config/database.php';

class FeedbackModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Tejasvi Kathrani 2086 FA1
    // Add new feedback
    public function addFeedback($user_id, $menu_id, $rating, $comment) {
        $sql = "INSERT INTO feedback (user_id, menu_id, rating, comment)
                VALUES (:user_id, :menu_id, :rating, :comment)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':menu_id', $menu_id, PDO::PARAM_INT);
        $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
        $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);
        
        return $stmt->execute();
    }

    // Tejasvi Kathrani 2086 FA1
    // Fetch feedback by user
    public function getFeedbackByUser($user_id) {
        $query = "SELECT f.rating, f.comment, f.submitted_at, 
                         m.meal_type, m.item_name
                  FROM feedback f
                  JOIN menu m ON f.menu_id = m.id
                  WHERE f.user_id = :user_id
                  ORDER BY f.submitted_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tejasvi Kathrani 2086 FA1
    // Fetch all feedback (with username + item name)
    public function getAllFeedback() {
        $sql = "SELECT 
                    f.id,
                    u.name AS username,
                    m.item_name AS menu_name,
                    f.rating,
                    f.comment
                FROM feedback f
                JOIN users u ON f.user_id = u.id
                JOIN menu m ON f.menu_id = m.id
                ORDER BY f.id DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tejasvi Kathrani 2086 FA1
    // Delete feedback
    public function deleteFeedback($id) {
        $sql = "DELETE FROM feedback WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Tejasvi Kathrani 2086 FA1
    // Count total feedback
    public function countFeedback() {
        $stmt = $this->conn->query("SELECT COUNT(*) AS total FROM feedback");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['total'] : 0;
    }

public function getFeedbackByMenuId($menu_id) {
    $stmt = $this->conn->prepare("SELECT feedback.*, users.name AS student_name 
                                  FROM feedback 
                                  JOIN users ON feedback.user_id = users.id 
                                  WHERE feedback.menu_id = ?");
    $stmt->execute([$menu_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
?>
