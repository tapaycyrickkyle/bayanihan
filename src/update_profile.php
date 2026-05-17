<?php
session_start();
include 'database_connection.php';

if ($conn->connect_error) {
    $_SESSION['error'] = 'Database connection failed.';
    header('Location: signUp_page.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signUp_page.php');
    exit;
}

// --- Get user input ---
$firstname = trim($_POST['firstname'] ?? '');
$middlename = trim($_POST['middlename'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$middle_initial = strtoupper(substr($middlename, 0, 1)) . '.';
$userName = $firstname . ' ' . $middle_initial . ' ' . $lastname;
$municipality = trim($_POST['municipality'] ?? '');
$barangay = trim($_POST['barangay'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$profileName = $_FILES['profile']['name'] ?? '';
$profileTmp = $_FILES['profile']['tmp_name'] ?? '';
$uploadDir = "uploads/";

// --- Validate input ---
if (empty($firstname) || empty($middlename) || empty($lastname) || empty($barangay) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
    $_SESSION['error'] = 'Please fill in all fields correctly.';
    header('Location: signUp_page.php');
    exit;
}

// --- Handle profile upload ---
$profileNewName = "";
if (!empty($profileName)) {
    $fileExtension = pathinfo($profileName, PATHINFO_EXTENSION);
    $randomString = bin2hex(random_bytes(2)); // 4-character random string
    $newFilename = time() . '_' . $randomString . '.' . $fileExtension;

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    move_uploaded_file($profileTmp, $uploadDir . $newFilename);
    $profileNewName = $newFilename;
}

// --- Build update query dynamically ---
if (!empty($profileNewName)) {
    // Update profile along with other fields
    $sql = "UPDATE users SET profile = ?, firstname = ?, middlename = ?, lastname = ?, municipality = ?, barangay = ?, password = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $profileNewName, $firstname, $middlename, $lastname, $municipality, $barangay, $password, $email);
} else {
    // Update only other fields, keep profile unchanged
    $sql = "UPDATE users SET firstname = ?, middlename = ?, lastname = ?, municipality = ?, barangay = ?, password = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $firstname, $middlename, $lastname, $municipality, $barangay, $password, $email);
}

// --- Execute update ---
if ($stmt->execute()) {

    // --- Update messages table ---
    $sql2 = "UPDATE messages SET username = ? WHERE user_id = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("ss", $userName, $_SESSION['user_id']);
    $stmt2->execute();
    $stmt2->close();

    // --- Update flag_issue table ---
    $sql3 = "UPDATE flag_issue SET username = ? WHERE user_id = ?";
    $stmt3 = $conn->prepare($sql3);
    $stmt3->bind_param("ss", $userName, $_SESSION['user_id']);
    $stmt3->execute();
    $stmt3->close();

    header("Location: profile.php?profile_flag=updated");
    exit;
} else {
    header("Location: profile.php?profile_flag=error");
    exit;
}

$stmt->close();
$conn->close();
?>
