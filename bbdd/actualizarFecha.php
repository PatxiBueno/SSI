<?php
    header("Access-Control-Allow-Origin: https://webalumnos.tlm.unavarra.es:10820");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");

    require_once(__DIR__ . "/conexionBD.php");
    $conn = conectarBD();
    $query = "SELECT MAX(fecha_ultima_edicion) AS ultima_actualizacion FROM final_games;";
    $result = $conn->query($query);

    if ($result) {
        $row = $result->fetch_assoc();
        $fechaUltimaActualizacion = $row['ultima_actualizacion'];
        echo "<h3 class='last-update'>Last data update from IGDB: " . $fechaUltimaActualizacion . "</h3>";
    } else {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $conn->close();
