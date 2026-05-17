<?php
session_start();
require_once 'database_connection.php';

/* 1. session check --------------------------------------------------- */
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'reason' => 'not admin']);
    exit;
}

/* 2. receive message_id ---------------------------------------------- */
$mid = isset($_POST['message_id']) ? (int)$_POST['message_id'] : 0;
if (!$mid) {
    echo json_encode(['success' => false, 'reason' => 'no message_id']);
    exit;
}

/* 3. delete row ------------------------------------------------------ */
$stmt = $conn->prepare("DELETE FROM messages WHERE message_id = ?");
$stmt->bind_param('i', $mid);
$stmt->execute();

$ok = $stmt->affected_rows === 1;
echo json_encode(['success' => $ok, 'mid' => $mid]);
?>