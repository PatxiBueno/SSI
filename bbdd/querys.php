<?php
    
    function insertarJuego($conexion, $id, $nombre, $resumen, $fecha_lanzamiento, $valoracion, $numero_resenas)
    {
        $fechaEdicion = date("Y-m-d H:i:s");
        $query = "INSERT INTO 
                final_games (game_id, game_name, game_summary, game_release, game_rating, game_rating_count, fecha_ultima_edicion) 
                VALUES ($id, '$nombre', '$resumen', '$fecha_lanzamiento', $valoracion, $numero_resenas, '$fechaEdicion');";

        if ($conexion->query($query) === TRUE){
            //echo "Nuevo juego '$nombre' con ID: $id insertado con exito <br>";
        } else{
            //echo "Error al insertar el juego '$nombre' con ID: '$id'" . $conexion->error . "<br>";
        }
    }

    function insertarCompania($conexion, $id, $nombre, $idPadre)
    {
        if ($idPadre === null)
            $query = "INSERT INTO final_companies (company_id, company_name, parent_id) VALUES ($id, '$nombre', NULL);";
        else
            $query = "INSERT INTO final_companies (company_id, company_name, parent_id) VALUES ($id, '$nombre', $idPadre);";
        if ($conexion->query($query) === TRUE){
            //echo "Nueva compania '$nombre' con ID: $id insertada con exito <br>";
        } else{
            //echo "Error al insertar la compania '$nombre' con ID: '$id'" . $conexion->error;
        }
    }

    function insertarGenero($conexion, $id, $nombre)
    {
        $query = "INSERT INTO final_genres (genre_id, genre_name) VALUES ($id, '$nombre');";
        if ($conexion->query($query) === TRUE){
            //echo "Nuevo genero '$nombre' con ID: '$id' insertado con exito <br>";
        } else{
            //echo "Error al insertar el genero '$nombre' con ID: '$id'" . $conexion->error . "<br>";
        }
    }

    function insertarJuegoGenero($conexion, $idJuego, $idGenero)
    {
        $query = "INSERT IGNORE INTO final_games_genres (game_id, genre_id) VALUES ($idJuego, $idGenero);";
        if ($conexion->query($query) === TRUE){
            //echo "Insertada relacion juegoId: $idJuego -> generoId: $idGenero <br>";
        } else{
            //echo "Error al insertar relacion juegoId: $idJuego -> generoId: $idGenero".$conexion->error."<br>";
        }
    }

function insertarJuegoCompania($conexion, $idJuego, $idCompania)
{
    $query = "INSERT IGNORE INTO final_games_companies (game_id, company_id) VALUES ($idJuego, $idCompania);";
    if ($conexion->query($query) === TRUE){
        //echo "Insertada relacion juegoId: $idJuego -> companiaId: $idCompania <br>";
    } else{
        //echo "Error al insertar relacion juegoId: $idJuego -> companiaId: $idCompania".$conexion->error."<br>";
    }
}

function verificarSiLaCompaniaExisteEnLaBaseDeDatos(?mysqli $conn, int $developerCompanyId)
{
    $result = $conn->query("SELECT COUNT(*) as count FROM final_companies WHERE company_id = $developerCompanyId");
    $row = $result->fetch_assoc();
    return $row['count'];
}

function borrarDatosTodasLasTablas($conn)
{
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");

    $conn->query("DELETE FROM final_games_genres");
    $conn->query("DELETE FROM final_games_companies");
    $conn->query("DELETE FROM final_genres");
    $conn->query("DELETE FROM final_companies");
    $conn->query("DELETE FROM final_games");

    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
}