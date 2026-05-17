<?php
session_start();
include 'database_connection.php';

header('Content-Type: application/json');

if (!isset($_POST['user_id']) || empty($_POST['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing user_id']);
    exit();
}

$user_id = $_POST['user_id'];

try {
    // Delete user by ID
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();

    // Delete related upvotes for the same user
    $sql2 = "DELETE FROM upvotes WHERE user_id = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("s", $user_id);
    $stmt2->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found or delete failed']);
    }

    // Sign Out User
    unset($_SESSION['user_id']);

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

$conn->close();
?>
