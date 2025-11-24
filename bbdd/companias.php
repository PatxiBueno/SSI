<?php
header("Access-Control-Allow-Origin: https://webalumnos.tlm.unavarra.es:10820");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once(__DIR__ . "/conexionBD.php");

$companyName = $_GET['companyName'] ?? '';

$companies = getCompaniesFromDB($companyName);

$response = [];

if ($companies) {
    foreach ($companies as $company) {
        $companyName = $company['company_name'] ?? "Nombre no especificado";
        $companyId = $company['company_id'] ?? '';

        $developedGames = getDevelopedGames($companyId);

        $gamesList = [];
        if ($developedGames) {
            foreach ($developedGames as $game) {
                $gamesList[] = $game['game_name'] ?? "Nombre no especificado";
            }
        }

        $response[] = [
            'company_name' => $companyName,
            'parent_company' => $company['parent_company'] ?? null,
            'developed_games' => $gamesList
        ];
    }
}
else {
    http_response_code(404);
    $response = ['error' => 'No se encontraron compañías.'];
}
echo json_encode($response);

function getCompaniesFromDB($companyName = '')
{
    $conn = conectarBD();
    $query = "
        SELECT c.company_id, 
               c.company_name, 
               pc.company_name AS parent_company
        FROM final_companies c
        LEFT JOIN final_companies pc ON c.parent_id = pc.company_id
        WHERE 1=1
    ";
    $params = [];
    $types = "";

    if ($companyName) {
        $query .= " AND company_name LIKE ?";
        $params[] = "%".$companyName."%";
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
    $companies = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();
    $conn->close();
    return $companies;
}

function getDevelopedGames($companyId)
{
    $conn = conectarBD();
    $query = "SELECT * FROM final_games WHERE game_id IN (SELECT game_id FROM final_games_companies WHERE company_id = ?)";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(["error" => "Error al preparar la consulta: " . $conn->error]);
        exit;
    }
    $stmt->bind_param("i", $companyId);
    $stmt->execute();
    $result = $stmt->get_result();
    $games = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $games;
}
