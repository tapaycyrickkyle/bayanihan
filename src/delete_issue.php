<?php
session_start();
include 'database_connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if (!isset($_POST['issue_id']) || empty($_POST['issue_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing issue_id']);
    exit();
}

$user_id = $_SESSION['user_id'];
$issue_id = $_POST['issue_id'];

try {
    // 1. Delete all comments for this issue
    $sql_comments = "DELETE FROM messages WHERE issue_id = ?";
    $stmt = $conn->prepare($sql_comments);
    $stmt->bind_param("s", $issue_id);
    $stmt->execute();
    $stmt->close();

    // 2. Delete the issue itself (only if the user owns it)
    $sql_post = "DELETE FROM flag_issue WHERE issue_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql_post);
    $stmt->bind_param("ss", $issue_id, $user_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete failed or unauthorized']);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
