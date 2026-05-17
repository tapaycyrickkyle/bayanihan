<?php
session_start();
include 'database_connection.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: signIn_page.php');
    exit();
}

$admin_id = $_SESSION['admin_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate input
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields correctly.';
        header('Location: admin_UpdateProfile.php');
        exit();
    }

    // Prepare update query
    $sql = "UPDATE admin SET email = ?, password = ? WHERE admin_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $email, $password, $admin_id);

    if ($stmt->execute()) {
        header("Location: admin_profile.php?adminProfile_flag=updated");
        exit();
    } else {
        header("Location: admin_profile.php?adminProfile_flag=error");
        exit();
    }

    $stmt->close();
}
$conn->close();
?>
