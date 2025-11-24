<?php
require_once (__DIR__ . "/conexionBD.php");

if (!isset($_POST['userId'])) {
    http_response_code(400);
    exit('User ID not provided.');
}

$userId = $_POST['userId'];
if (!is_numeric($userId)) {
    http_response_code(400);
    exit('Invalid User ID.');
}
$conn = conectarBD();
$query = "DELETE FROM final_users WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
if (!$stmt->execute()) {
    http_response_code(500);
    echo "Error deleting user: " . $stmt->error;
}
$stmt->close();
$conn->close();