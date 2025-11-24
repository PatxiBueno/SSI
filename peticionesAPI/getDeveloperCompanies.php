<?php
function getDeveloperCompanies($involvedCompanies): ?array
{
    if (empty($involvedCompanies)) {
        echo "Array de involvedCompanies vacio, no se realizara consulta <br>";
        return [];
    }
    require_once(__DIR__ . "/token.php");
    $credenciales = require(__DIR__ . "/../config/credentials.php");
    $url = 'https://api.igdb.com/v4/involved_companies';

    $dataQuery = "fields company; where id = ($involvedCompanies) & developer = true;";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $dataQuery);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Client-ID: ' . $credenciales['client_id'],
        'Authorization: Bearer ' . generarToken(),
        'Content-Type: application/json',
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        echo 'Error en la solicitud cURL: ' . curl_error($ch);
    } else {

        $data = json_decode($response, true);
        if (empty($data)) {
            echo "No se recibieron datos de la API.";
        } else {
            curl_close($ch);
            $developerCompanies = array_column($data, 'company');
            return $developerCompanies;
        }
    }
    curl_close($ch);
    return null;
}