<?php
require_once (__DIR__ . "/conexionBD.php");

$userName = $_GET['userName'] ?? '';

$conn = conectarBD();

if (!empty($userName)) {
    $query = "SELECT * FROM final_users WHERE username LIKE ?";
    $stmt = $conn->prepare($query);
    $busqueda = '%' . $userName . '%';
    $stmt->bind_param("s", $busqueda);
} else {
    $query = "SELECT * FROM final_users";
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
header('Content-Type: application/json');
echo json_encode($users);
