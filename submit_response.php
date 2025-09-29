<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $section = $_POST['section'];
    $post_data = $_POST;
    unset($post_data['user_id'], $post_data['section']);
    $data = json_encode($post_data);
    $status = 'Completed';

    // Use prepared statement to update response with timestamp
    $stmt = $conn->prepare("UPDATE responses SET data=?, status=?, timestamp=NOW() WHERE user_id=? AND section=?");
    $stmt->bind_param("ssis", $data, $status, $user_id, $section);
    if ($stmt->execute()) {
        echo "<p class='success'>Submitted! <a href='user_dashboard.php?user_id=$user_id' class='button'>Back</a> | <a href='dashboard.php' class='button'>Dashboard</a></p>";
    } else {
        echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>