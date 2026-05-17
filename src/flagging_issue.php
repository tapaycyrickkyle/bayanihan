<?php
session_start(); // Start session to access user_id
include 'database_connection.php';

if (isset($_POST['submit'])) {

    // --- 1. Get logged-in user's ID ---
    if (!isset($_SESSION['user_id'])) {
        // Redirect if not logged in
        header("Location: signIn_page.php");
        exit();
    }
    $user_id = $_SESSION['user_id'];

    // --- 2. Get form input ---
    $issue = $_POST['issue'];
    $username = $_POST['userName'];
    $municipality = $_POST['municipality'];
    $barangay = $_POST['barangay'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $photoName = $_FILES['photo']['name'] ?? '';
    $photoTmp = $_FILES['photo']['tmp_name'] ?? '';
    $uploadDir = "uploads/";

    $status = "pending";
    $location = $barangay . ', ' . $municipality;

    date_default_timezone_set('Asia/Manila');
    $date_time = date("F j, Y \a\\t g:i A");

    // --- 3. Generate unique issue_id ---
    function generateIssueId($conn) {
        do {
            $random = rand(10000, 99999);
            $issue_id = 'issue_' . $random;
            $stmt = $conn->prepare("SELECT 1 FROM flag_issue WHERE issue_id = ?");
            $stmt->bind_param("s", $issue_id);
            $stmt->execute();
            $stmt->store_result();
            $exists = $stmt->num_rows > 0;
            $stmt->close();
        } while ($exists);

        return $issue_id;
    }

    $issue_id = generateIssueId($conn);

    // --- 4. Validate required fields
    if (!empty($issue) && !empty($location) && !empty($category) && !empty($description)) {

        // --- 5. Handle photo upload ---
       if (!empty($photoName)) {
            $fileExtension = pathinfo($photoName, PATHINFO_EXTENSION);
            $randomString = bin2hex(random_bytes(2)); // 4 character random string
            $newFilename = time() . '_' . $randomString . '.' . $fileExtension;
            
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            move_uploaded_file($photoTmp, $uploadDir . $newFilename);
            $photoNewName = $newFilename;
        } else {
            $photoNewName = "";
        }

        // --- 6. Insert into database including user_id and issue_id ---
        $sql = "INSERT INTO flag_issue (user_id, username, issue_id, issue, location, category, description, photo, date_time, status, upvotes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $user_id, $username, $issue_id, $issue, $location, $category, $description, $photoNewName, $date_time, $status);

        if ($stmt->execute()) {
            header("Location: bayanihan.php?flag=success");
            exit();
        } else {
            header("Location: bayanihan.php?flag=error");
            exit();
        }
    } else {
        header("Location: bayanihan.php?flag=empty");
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
