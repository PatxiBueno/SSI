<?php
header("Access-Control-Allow-Origin: https://webalumnos.tlm.unavarra.es:10820");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once(__DIR__ . "/conexionBD.php");

$genreName = $_GET['genreName'] ?? '';

$genres = getGenresFromDB($genreName);

$response = [];

if ($genres) {
    foreach ($genres as $genre) {
        $genreName = $genre['genre_name'] ?? "Nombre no especificado";
        $genreId = $genre['genre_id'] ?? null;

        $games = getGamesByGenre($genreId);

        $gamesList = [];
        if ($games) {
            foreach ($games as $game) {
                $gamesList[] = $game['game_name'] ?? "Nombre no especificado";
            }
        }

        $response[] = [
            'genre_name' => $genreName,
            'games' => $gamesList
        ];
    }
} else {
    http_response_code(404);
    $response = ['error' => 'No se encontraron géneros.'];
}


echo json_encode($response);

function getGamesByGenre(int $genreId): array {
    $conn = conectarBD();
    if (!$conn) {
        http_response_code(500);
        echo json_encode(["error" => "Error al conectar con la base de datos"]);
        exit;
    }

    $sql = "SELECT final_games.game_name FROM final_games 
            JOIN final_games_genres ON final_games.game_id = final_games_genres.game_id 
            WHERE final_games_genres.genre_id = ?";

    if (!$stmt = $conn->prepare($sql)) {
        http_response_code(500);
        echo json_encode(["error" => "Error al preparar la consulta: " . $conn->error]);
        exit;
    }
    $stmt->bind_param("i", $genreId);
    $stmt->execute();
    $result = $stmt->get_result();
    $games = [];
    while ($row = $result->fetch_assoc()) {
        $games[] = $row;
    }
    $stmt->close();
    $conn->close();
    return $games;
}

function getGenresFromDB($genreName = '') {
    $conn = conectarBD();
    $query = "SELECT * FROM final_genres WHERE 1=1";
    $params = [];
    $types = "";

    if ($genreName) {
        $query .= " AND genre_name LIKE ?";
        $params[] = "%".$genreName."%";
        $types .= "s";
    }

    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(["error" => "Error al preparar la consulta: " . $conn->error]);
        exit;
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $genres = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();
    $conn->close();
    return $genres;
}
