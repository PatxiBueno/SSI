<?php
    function generarToken(){
        $credenciales = require(__DIR__ . "/../config/credentials.php");
        if(!$credenciales){
            die("No se pudo acceder al archivo de configuracion");
        }

        $url = "https://id.twitch.tv/oauth2/token";
    
        $data = [
            'client_id' => $credenciales['client_id'],
            'client_secret' => $credenciales['client_secret'],
            'grant_type' => 'client_credentials'
        ];
        
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        
        $response = curl_exec($ch);
        
        if ($response === false) {
            die('Error en la solicitud cURL: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        $response_data = json_decode($response, true);
        
        return $response_data['access_token'] ?? null;
    }
