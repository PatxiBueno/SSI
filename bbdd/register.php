<?php
    require_once(__DIR__ . "/conexionBD.php");

    $username = $_POST['username'];
    if (empty($username)) {
        die("Error: El nombre de usuario no puede estar vacío.");
    }
    $password = $_POST['password'];
    if (empty($password)) {
        die("Error: La contraseña no puede estar vacía.");
    }

    $conn = conectarBD();
    $query = "INSERT INTO final_users (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        echo "Usuario registrado con éxito.";
    } else {
        http_response_code(500);
        echo "Error al registrar el usuario: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
