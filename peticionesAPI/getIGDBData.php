<?php
function getIGDBData($endpoint, $fields, $filters = "", $limit = 10) {
    require_once(__DIR__ . "/token.php");
    $credenciales = require(__DIR__ . "/../config/credentials.php");

    $url = "https://api.igdb.com/v4/$endpoint";

    $headers = [
        "Client-ID: " . $credenciales['client_id'],
        'Authorization: Bearer ' . generarToken(),
        "Content-Type: application/json"
    ];

    $body = "$fields $filters limit $limit;";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);

    $response = curl_exec($ch);
    curl_close($ch);
    if ($response === false)
        die("Error en la peticion: " . curl_error($ch));
    if ($limit == 1)
        return json_decode($response, true)[0];
    return json_decode($response, true);
}