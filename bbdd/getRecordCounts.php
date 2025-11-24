<?php
    header('Content-Type: application/json');
    require_once (__DIR__ . "/conexionBD.php");
    $conn = conectarBD();

    $tablas = [
        'final_users',
        'final_games',
        'final_companies',
        'final_genres',
        'final_games_companies',
        'final_games_genres'
    ];
    $registros = [];

    foreach ($tablas as $tabla) {
        $query = "SELECT COUNT(*) as count FROM $tabla";
        $result = $conn->query($query);
        if ($result) {
            $row = $result->fetch_assoc();
            $registros[$tabla] = $row['count'];
        } else {
            http_response_code(500); // opcional: decirle al navegador que hubo error 500
            echo json_encode([
                'error' => "Error al contar registros en la tabla $tabla: " . $conn->error
            ]);
            $conn->close();
            exit;
        }
    }
    echo json_encode($registros);
    $conn->close();