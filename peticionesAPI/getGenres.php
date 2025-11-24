<?php

    function getAllGenres()
    {
        require_once(__DIR__ . "/token.php");
        $credenciales = require(__DIR__ . "/../config/credentials.php");
        $url = 'https://api.igdb.com/v4/genres';

        $data = "fields name; limit 50;";

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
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
            if (empty($data) || !isset($data[0]['name'])) {
                echo "No se recibieron datos de la API.";
            } else {
                curl_close($ch);
                return $data;
            }
        }
        curl_close($ch);
        return null;
    }
