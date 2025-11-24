<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    header('Content-Type: application/json');
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        http_response_code(403);
        exit('Not authorized.');
    }
    require_once (__DIR__ . "/conexionBD.php");

    $userId = $_POST['userId'] ?? null;
    if (!$userId) {
        http_response_code(403);
        exit('User ID not found in session.');
    }
    $newUsername = $_POST['username'] ?? null;
    $newPassword = $_POST['password'] ?? null;

    if (!$newUsername && !$newPassword) {
        http_response_code(400);
        exit('No parameters given for update.');
    }

    $updates = [];
    $params = [];

    if ($newUsername) {
        $updates[] = "username = ?";
        $params[] = $newUsername;
    }
    if ($newPassword) {
        $updates[] = "password = ?";
        $params[] = $newPassword;
    }

    $params[] = $userId;

    $conn = conectarBD();

    $query = "UPDATE final_users SET " . implode(", ", $updates) . " WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $types = str_repeat('s', count($params) - 1) . 'i';
    $stmt->bind_param($types, ...$params);
    if ($stmt->execute()) {
        echo json_encode(["Success" => "User updated successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["Error" => "Updating user: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    $_SESSION['username'] = $newUsername ?? $_SESSION['username'];


