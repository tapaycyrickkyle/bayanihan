<?php
session_start();
include 'database_connection.php';

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: signIn_page.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['submit'])) {

    // --- 1. Get form input ---
    $issue_id = $_POST['issue_id'];
    $issue = trim($_POST['issue']);
    $municipality = trim($_POST['municipality']);
    $barangay = trim($_POST['barangay']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);

    $photoName = $_FILES['photo']['name'] ?? '';
    $photoTmp = $_FILES['photo']['tmp_name'] ?? '';
    $uploadDir = "uploads/";

    $location = $barangay . ', ' . $municipality;

    // --- 2. Validate required fields ---
    if (empty($issue) || empty($location) || empty($category) || empty($description)) {
        header("Location: bayanihan.php?flag=empty");
        exit();
    }

    // --- 3. Handle photo upload if new photo provided ---
    $photoNewName = "";
    if (!empty($photoName)) {
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $fileExtension = strtolower(pathinfo($photoName, PATHINFO_EXTENSION));

        if (in_array($fileExtension, $allowedTypes)) {
            $randomString = bin2hex(random_bytes(2));
            $newFilename = time() . '_' . $randomString . '.' . $fileExtension;

            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            if (move_uploaded_file($photoTmp, $uploadDir . $newFilename)) {
                $photoNewName = $newFilename;
            } else {
                header("Location: bayanihan.php?flag=upload_error");
                exit();
            }
        } else {
            header("Location: bayanihan.php?flag=invalid_file");
            exit();
        }
    }

    // --- 4. Update issue in database ---
    if (!empty($photoNewName)) {
        // Update with new photo
        $sql = "UPDATE flag_issue 
                SET issue=?, location=?, category=?, description=?, photo=?
                WHERE issue_id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $issue, $location, $category, $description, $photoNewName, $issue_id, $user_id);
    } else {
        // Update without changing photo
        $sql = "UPDATE flag_issue 
                SET issue=?, location=?, category=?, description=?
                WHERE issue_id=? AND user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $issue, $location, $category, $description, $issue_id, $user_id);
    }

    if ($stmt->execute()) {
        header("Location: profile.php?post_flag=updated");
        exit();
    } else {
        header("Location: profile.php?post_flag=error");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
