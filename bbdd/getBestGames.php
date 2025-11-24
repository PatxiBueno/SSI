<?php
header("Content-Type: application/json");
require_once(__DIR__ . "/conexionBD.php");
function obtenerMejorJuegoPorAnio() {
    $conn = conectarBD();
    $query = "
        SELECT 
            YEAR(game_release) AS year,
            game_name,
            game_rating
        FROM final_games
        ORDER BY year, game_rating DESC
    ";

    $result = $conn->query($query);
    $mejoresJuegosPorAnio = [];
    $lastYear = null;
    while ($row = $result->fetch_assoc()) {
        if ($lastYear !== $row['year']) {
            $mejoresJuegosPorAnio[] = $row; // Guardamos el primer juego de cada año
            $lastYear = $row['year'];
        }
    }
    $conn->close();
    return $mejoresJuegosPorAnio;
}

$juegosPorAnio = obtenerMejorJuegoPorAnio();
echo json_encode($juegosPorAnio);
?>

