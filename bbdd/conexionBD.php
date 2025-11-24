<?php
    function conectarBD(){
        $servidor = "dbserver";
        $usuario = "grupo20";
        $pswd = "uob7au6Poo";
        $dbname = "db_grupo20";

        $conexion = new mysqli($servidor, $usuario, $pswd, $dbname);

        if ($conexion->connect_error){
            die("La conexión falló: " . $conexion->connect_error);
        }
        return $conexion;
    }
