<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once (__DIR__ . "/conexionBD.php");

$username = $_POST['username'];
if (empty($username)) {
    die("Error: El nombre de usuario no puede estar vacío.");
}
$password = $_POST['password'];
if (empty($password)) {
    die("Error: La contrasena no puede estar vacía.");
}

$conn = conectarBD();
$query = "SELECT user_id, username, password, admin FROM final_users WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($userId, $usernameDb, $passwordDb, $isAdmin);
$stmt->fetch();

if ($passwordDb === $password) {
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['admin'] = $isAdmin;
    $_SESSION['userId'] = $userId;
    echo json_encode([
        "success" => true,
        "message" => "Login succesful!"
    ]);
} else {
    http_response_code(401);
    echo json_encode([
        'error' => 'Invalid username or password.'
    ]);
}

$stmt->close();
$conn->close();