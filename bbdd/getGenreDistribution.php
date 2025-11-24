<?php
header('Content-Type: application/json');
require_once(__DIR__ . "/conexionBD.php");

$conn = conectarBD();

$sql = "SELECT g.genre_name, COUNT(fgc.game_id) AS game_count
        FROM final_genres g
        JOIN final_games_genres fgc ON g.genre_id = fgc.genre_id
        GROUP BY g.genre_name
        HAVING game_count > 0";

$result = $conn->query($sql);

$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'genre' => $row['genre_name'],
            'count' => (int)$row['game_count']
        ];
    }
} else {
    http_response_code(500);
    echo json_encode([
        'error' => "Error fetching genre distribution: " . $conn->error
    ]);
    $conn->close();
    exit;
}
$conn->close();
echo json_encode($data);
?>
