<?php
session_start();

// Sign Out Admin
unset($_SESSION['admin_id']);

// Redirect to login page
header("Location: signIn_page.php");
exit();
?>