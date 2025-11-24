<?php
header("Content-Type: application/json");
require_once(__DIR__ . "/conexionBD.php");

$conn = conectarBD();

$query = "SELECT c.company_name, COUNT(gc.game_id) AS game_count
          FROM final_companies c
          LEFT JOIN final_games_companies gc ON c.company_id = gc.company_id
          GROUP BY c.company_name";
$result = $conn->query($query);

if ($result) {
    $companies = [];
    while ($row = $result->fetch_assoc()) {
        $companies[] = [
            "company_name" => $row["company_name"],
            "game_count" => $row["game_count"]
        ];
    }
    echo json_encode($companies);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al ejecutar la consulta."]);
}

$conn->close();
?>