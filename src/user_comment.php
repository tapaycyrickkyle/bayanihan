<?php
session_start();
include 'database_connection.php';
date_default_timezone_set('Asia/Manila'); // Set timezone
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];
$issue_id = $_POST['issue_id'];
$message = $_POST['message'];

// Fetch user info
$stmtUser = $conn->prepare("SELECT firstname, middlename, lastname, profile FROM users WHERE user_id=?");
$stmtUser->bind_param("s", $user_id);
$stmtUser->execute();
$resultUser = $stmtUser->get_result();
$user = $resultUser->fetch_assoc();

// Build username
$firstname = $user['firstname'];
$middlename = $user['middlename'];
$lastname = $user['lastname'];
$username = $firstname . ' ' . strtoupper(substr($middlename, 0, 1)) . '. ' . $lastname;

// Profile image
$profile = !empty($user['profile']) 
    ? 'uploads/'.$user['profile'] 
    : 'uploads/defaultProfile.png';

// Insert comment with NOW()
$stmt = $conn->prepare("INSERT INTO messages (issue_id, user_id, message, username, time_sent) 
                        VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("ssss", $issue_id, $user_id, $message, $username);

if ($stmt->execute()) {
    // Use the same NOW() time for JSON response
    $time_sent = date("h:i A"); // Manila time
    
    echo json_encode([
        'success' => true,
        'message' => htmlspecialchars($message),
        'username' => $username,
        'profile' => $profile,
        'time' => $time_sent
    ]);
} else {
    echo json_encode(['success' => false]);
}
?>
