<?php
    require_once("./conexionBD.php");
    
    $conn = conectarBD();

    $sql_file = 'creaTablas.sql';
    $sql = file_get_contents($sql_file);

    if ($sql === false) {
        die("Error al leer el archivo SQL.");
    }

    if ($conn->multi_query($sql)) {
        echo "El script SQL se ejecutó correctamente.";
    } else {
        echo "Error al ejecutar el script SQL: " . $conn->error;
    }

    $conn->close();
?>