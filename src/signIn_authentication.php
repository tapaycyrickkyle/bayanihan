<?php
session_start();
// USER
// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signIn_page.php');
    exit;
}

// Get user input
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate input
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
    $_SESSION['error'] = 'Please enter a valid email and password.';
    header('Location: signIn_page.php');
    exit;
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "bayanihan");
if ($conn->connect_error) {
    $_SESSION['error'] = 'Database connection failed.';
    header('Location: signIn_page.php');
    exit;
}

// Admin
// Check for admin credentials
$adminQuery = $conn->prepare("SELECT admin_id, password FROM admin WHERE email = ? LIMIT 1");
$adminQuery->bind_param("s", $email);
$adminQuery->execute();
$adminQuery->store_result();

if ($adminQuery->num_rows === 1) {
    $adminQuery->bind_result($admin_id, $admin_password);
    $adminQuery->fetch();

    // Match password 
    if ($password === $admin_password) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin_id;
        $_SESSION['login_admin'] = true;
        header("Location: signIn_page.php");
        exit;
    }
}
$adminQuery->close();


// Prepare and execute statement
$stmt = $conn->prepare("SELECT user_id, password FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

// Check if user exists
if ($stmt->num_rows === 1) {
    $stmt->bind_result($user_id, $db_password);
    $stmt->fetch();

    // Compare passwords directly
    if ($password === $db_password) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user_id;
        $_SESSION['logged_in'] = true;
        $_SESSION['login_success'] = true;

        header('Location: signIn_page.php');
        exit;
    } else {
        $_SESSION['error'] = 'Invalid email or password.';
        header('Location: signIn_page.php');
        exit;
    }
} else {
    $_SESSION['error'] = 'Invalid email or password.';
    header('Location: signIn_page.php');
    exit;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
