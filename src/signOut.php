<?php
session_start();

// Sign Out User
unset($_SESSION['user_id']);

// Redirect to login page
header("Location: signIn_page.php");
exit();
?>