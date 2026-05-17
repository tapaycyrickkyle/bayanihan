<?php
include 'database_connection.php';

if (isset($_POST['status']) && isset($_POST['issue_id'])) {

    $status = $_POST['status'];  
    $issue_id = $_POST['issue_id'];

    // UPDATE query
    $sql = "UPDATE flag_issue SET status = ? WHERE issue_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $status, $issue_id);

    if ($stmt->execute()) {
        if($status == "approved") {
            header("Location: admin_reviewPost.php?status=approved");
        }
        else {
            header("Location: admin_reviewPost.php?status=rejected");
        }
    } else {
       header("Location: admin_reviewPost.php?status=error");
    }

    $stmt->close();
}
$conn->close();
?>
