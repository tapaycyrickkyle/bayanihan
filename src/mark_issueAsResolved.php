<?php
include 'database_connection.php';

if (isset($_POST['issue_id']) && isset($_POST['status'])) {
    $issue_id = $_POST['issue_id'];
    $status = $_POST['status']; // "resolved"

    $sql = "UPDATE flag_issue SET status = ? WHERE issue_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $status, $issue_id);

    if ($stmt->execute()) {
        header("Location: profile.php?status=resolved");
        exit();
    } else {
        header("Location: profile.php?status=error");
        exit();
    }
}
?>
