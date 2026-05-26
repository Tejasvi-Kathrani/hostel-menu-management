<?php
echo "<h2>All Menus</h2>";

if (!empty($menus)) {

    require_once __DIR__ . '/../../models/FeedbackModel.php';
    $feedbackModel = new FeedbackModel();

    echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 90%; margin-top: 10px;'>
            <thead style='background-color: #f2f2f2;'>
                <tr>
                    <th>Date</th>
                    <th>Meal Type</th>
                    <th>Item Name</th>
                    <th>Description</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>";

    foreach ($menus as $menu) {

        $formattedDate = date("d-M-Y", strtotime($menu['day']));

        // Get feedback for this menu
        $feedbackList = $feedbackModel->getFeedbackByMenuId($menu['id']);

        echo "<tr>
                <td>{$formattedDate}</td>
                <td>{$menu['meal_type']}</td>
                <td>{$menu['item_name']}</td>
                <td>{$menu['description']}</td>
                <td>";

        if (!empty($feedbackList)) {
            foreach ($feedbackList as $fb) {

                // Now we know the correct column is 'comment'
                $feedbackText = $fb['comment'];

                echo "<strong>User {$fb['user_id']}:</strong> {$feedbackText}<br>";
            }
        } else {
            echo "<em>No feedback yet</em>";
        }

        echo "</td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<p>No menu found.</p>";
}
?>

<a href="/hostel_feedback/public/student/dashboard" class="custom-btn">Back to Dashboard</a>
