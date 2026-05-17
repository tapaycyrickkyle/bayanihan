<?php
session_start();
include 'database_connection.php';

$issue_id = $_POST['issue_id'] ?? null;
$user_id = $_SESSION['user_id'] ?? 'guest';

if ($issue_id) {
    // Check if already upvoted
    $stmt = $conn->prepare("SELECT * FROM upvotes WHERE issue_id=? AND user_id=?");
    $stmt->bind_param("ss", $issue_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Remove upvote
        $stmtDel = $conn->prepare("DELETE FROM upvotes WHERE issue_id=? AND user_id=?");
        $stmtDel->bind_param("ss", $issue_id, $user_id);
        $stmtDel->execute();
        $stmtDel->close();
    } else {
        // Add upvote
        $stmtIns = $conn->prepare("INSERT INTO upvotes (issue_id, user_id) VALUES (?, ?)");
        $stmtIns->bind_param("ss", $issue_id, $user_id);
        $stmtIns->execute();
        $stmtIns->close();
    }

    // Get new total
    $stmtTotal = $conn->prepare("SELECT COUNT(*) as total FROM upvotes WHERE issue_id=?");
    $stmtTotal->bind_param("s", $issue_id);
    $stmtTotal->execute();
    $total = $stmtTotal->get_result()->fetch_assoc()['total'];
    $stmtTotal->close();

    echo json_encode([
        'success' => true,
        'total_upvotes' => (int)$total,
        'userHasUpvoted' => $result->num_rows === 0
    ]);
}
?>
