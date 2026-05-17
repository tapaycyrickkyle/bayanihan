<?php
session_start();
include 'database_connection.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'error' => 'Admin not logged in']);
    exit;
}

$admin_id = $_SESSION['admin_id'];
$issue_id = $_POST['issue_id'] ?? '';
$message = trim($_POST['message'] ?? '');

if (empty($issue_id) || empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Missing data']);
    exit;
}

// Prepare insert statement
$stmt = $conn->prepare("INSERT INTO messages (issue_id, user_id, message, time_sent) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("sss", $issue_id, $admin_id, $message);
$stmt->execute();

// Success response
echo json_encode([
    'success' => true,
    'message' => htmlspecialchars($message),
    'username' => 'Admin',
    'profile' => 'uploads/defaultProfile.png',
    'time' => date("h:i A")
]);

$stmt->close();
$conn->close();
?>
