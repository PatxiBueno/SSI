<?php
    header("Access-Control-Allow-Origin: https://webalumnos.tlm.unavarra.es:10820");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");
    header("Content-Type: application/json");

    require_once(__DIR__ . "/conexionBD.php");

    $gameName = $_GET['gameName'] ?? '';
    $gameReleaseDate = $_GET['gameReleaseDate'] ?? '';
    $gameRating = isset($_GET['gameRating']) ? (float)$_GET['gameRating'] : 0.0;

    $games = getGamesFromDB($gameName, $gameReleaseDate, $gameRating);

    if ($games) {
        echo json_encode($games);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'No se encontraron juegos.']);
    }
    function getGamesFromDB($gameName, $gameReleaseDate, $gameRating) {
        $conn = conectarBD();

        $query = "SELECT * FROM final_games WHERE 1=1";

        $params = [];
        $types = "";

        if (!empty($gameName)) {
            $query .= " AND game_name LIKE ?";
            $params[] = "%".$gameName."%";
            $types .= "s";
        }

        if (!empty($gameReleaseDate)) {
            $query .= " AND game_release >= ?";
            $params[] = $gameReleaseDate;
            $types .= "s";
        }

        if ($gameRating !== null && $gameRating !== '') {
            $query .= " AND game_rating >= ?";
            $params[] = (float) $gameRating; // Convertir a float por seguridad
            $types .= "d";
        }

        $stmt = $conn->prepare($query);
        if ($stmt === false) {
            die("Error al preparar la consulta: " . $conn->error);
        }

        // Solo hacer bind_param si hay parámetros
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        //echo "Número de juegos encontrados: " . $result->num_rows . "<br>";

        $games = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();
        $conn->close();

        return $games;
    }
