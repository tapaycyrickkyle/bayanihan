<?php
session_start();
// Connect to database
include 'database_connection.php';
if ($conn->connect_error) {
    $_SESSION['error'] = 'Database connection failed.';
    header('Location: signUp_page.php');
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signUp_page.php');
    exit;
}

// Get user input
$firstname = trim($_POST['firstname'] ?? '');
$middlename = trim($_POST['middlename'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$municipality = trim($_POST['municipality'] ?? '');
$barangay = trim($_POST['barangay'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$profileName = $_FILES['profile']['name'] ?? '';
$profileTmp = $_FILES['profile']['tmp_name'] ?? '';
$uploadDir = "uploads/";

// Validate input
if (empty($firstname) || empty($middlename) || empty($lastname) || empty($barangay) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
    $_SESSION['error'] = 'Please fill in all fields correctly.';
    header('Location: signUp_page.php');
    exit;
}

// Check if user (email) already exists
$checkStmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {

    $_SESSION['old_input'] = [
        'profile' => $tempProfile,
        'firstname' => $firstname,
        'middlename' => $middlename,
        'lastname' => $lastname,
        'barangay' => $barangay,      
        'municipality' => $municipality,      
    ];
    
    $_SESSION['user_exists'] = true;
    $checkStmt->close();
    header('Location: signUp_page.php');
    exit;
}
$checkStmt->close();


// Handle profile upload
if (!empty($profileName)) {
            $fileExtension = pathinfo($profileName, PATHINFO_EXTENSION);
            $randomString = bin2hex(random_bytes(2)); // 4 character random string
            $newFilename = time() . '_' . $randomString . '.' . $fileExtension;
            
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            move_uploaded_file($profileTmp, $uploadDir . $newFilename);
            $profileNewName = $newFilename;
} else {
            $profileNewName = "";
}

// Generate unique user_id
function generateUserId($conn) {
    do {
        $random = rand(10000, 99999);
        $user_id = 'user_' . $random;

        $stmt = $conn->prepare("SELECT 1 FROM users WHERE user_id = ?");
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;
        $stmt->close();
    } while ($exists);

    return $user_id;
}

$user_id = generateUserId($conn);

// Skip hashing, store plain password
$plain_password = $password;

// Insert into users table
$stmt = $conn->prepare("INSERT INTO users (user_id, profile, firstname, middlename, lastname, municipality, barangay, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssss", $user_id, $profileNewName, $firstname, $middlename,  $lastname, $municipality, $barangay, $email, $plain_password);

if ($stmt->execute()) {
    $_SESSION['register_success'] = true;
    header('Location: signUp_page.php');
    exit;
} else {
    $_SESSION['error'] = 'Registration failed. Try again.';
    header('Location: signUp_page.php');
    exit;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
