<?php
    require_once (__DIR__ . "/../peticionesAPI/getGenres.php");
    require_once (__DIR__ . "/../peticionesAPI/getGames.php");
    require_once (__DIR__ . "/../peticionesAPI/getIGDBData.php");
    require_once (__DIR__ . "/../peticionesAPI/getDeveloperCompanies.php");
    require_once (__DIR__ . "/querys.php");
    require_once (__DIR__ . "/conexionBD.php");

    $numJuegos = isset($_GET["games"]) ? (int) $_GET["games"] : 10;
    $conn = conectarBD();
    borrarDatosTodasLasTablas($conn);
    $generos = getAllGenres();

    poblarTablaGeneros($generos, $conn);

    $juegos = getGames($numJuegos);

foreach ($juegos as $juego) {
        $gameId = $juego["id"];
        $gameName = $conn->real_escape_string($juego["name"]);
        $gameSummary = $conn->real_escape_string($juego["summary"]) ?? "Descripcion del juego no disponible";
        $gameReleaseDate = isset($juego['first_release_date']) ? date('Y-m-d', $juego['first_release_date']) : null;
        $gameRating = isset($juego["total_rating"]) ? min(100.0000, round($juego["total_rating"], 4)) : 0.0000;
        $gameRatingCount = $juego["total_rating_count"];

        insertarJuego($conn, $gameId, $gameName, $gameSummary, $gameReleaseDate, $gameRating, $gameRatingCount);

        $gameGenres = $juego["genres"];
        foreach ($gameGenres as $gameGenreId) {
            insertarJuegoGenero($conn, $gameId, $gameGenreId);
        }

        $involvedCompanies = implode(',', (array) $juego["involved_companies"]);
        $developerCompanies = getDeveloperCompanies($involvedCompanies);
        foreach ($developerCompanies as $developerCompanyId) {

            $exists = verificarSiLaCompaniaExisteEnLaBaseDeDatos($conn, $developerCompanyId);
            if(!$exists) {
                //echo "No existe la compañia con ID: $developerCompanyId en la BBDD <br>";
                $company = getIGDBData("companies", "fields name, parent;", "where id = $developerCompanyId;", 1);
                $companiaPadre = $company["parent"] ?? null;
                insercionRecursivaCompanias($conn, $company, $companiaPadre);
            }else{
                //echo "La compañia con ID -> $developerCompanyId ya existe en la base de datos <br>";
            }
            insertarJuegoCompania($conn, $gameId, $developerCompanyId);
            usleep(250000);
        }
    }
function poblarTablaGeneros(array $generos, ?mysqli $conn): void
{
    foreach ($generos as $genero) {
        $idGenero = $genero["id"];
        $nombreGenero = $conn->real_escape_string($genero["name"]); // Hay que sanear el texto por si acaso
        insertarGenero($conn, $idGenero, $nombreGenero);
        //echo "Genero: " . $nombreGenero . " insertado con ID: " . $idGenero. "<br>";
    }
    //echo "Tabla generos poblada <br>";
}
function insercionRecursivaCompanias(?mysqli $conn, $companiaHijo, $companiaPadreId = null)
{
    if ($companiaPadreId && !verificarSiLaCompaniaExisteEnLaBaseDeDatos($conn, $companiaPadreId)) {
        $companiaPadreData = getIGDBData("companies", "fields name, parent;", "where id = $companiaPadreId;", 1);
        $companiaAbuelaId = $companiaPadreData["parent"] ?? null;
        insercionRecursivaCompanias($conn, $companiaPadreData, $companiaAbuelaId);
    }
    if (!verificarSiLaCompaniaExisteEnLaBaseDeDatos($conn, $companiaHijo['id'])) {
        $companyName = $conn->real_escape_string($companiaHijo['name']) ?? "Desconocida";
        insertarCompania($conn, $companiaHijo['id'], $companyName, $companiaPadreId);
    }
}