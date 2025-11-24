<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $route = $_GET['route'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method == 'POST') {
        if ($route == 'register') {
            include 'bbdd/register.php';
        } elseif ($route == 'login') {
            include 'bbdd/login.php';
        } elseif ($route == 'logout') {
            include 'bbdd/logout.php';
        } elseif ($route == 'editUser') {
            include 'bbdd/editUser.php';
        } elseif ($route == 'deleteUser') {
            include 'bbdd/deleteUser.php';
        }
    }
    if ($method == 'GET') {
        if ($route == 'juegos') {
            include 'bbdd/juegos.php';
        } elseif ($route == 'companias') {
            include 'bbdd/companias.php';
        } elseif ($route == 'actualizarFecha') {
            include 'bbdd/actualizarFecha.php';
        } elseif ($route == 'generos') {
            include 'bbdd/generos.php';
        } elseif ($route == "getUsers") {
            include 'bbdd/getUsers.php';
        } elseif ($route == "getRecordCounts") {
            include 'bbdd/getRecordCounts.php';
        } elseif ($route == "poblarTablas") {
            include 'bbdd/poblarTablas.php';
        } elseif ($route == "getBestGames"){
            include 'bbdd/getBestGames.php';
        } elseif ($route == "getGamesByCompany") {
            include 'bbdd/getGamesByCompany.php';
        } elseif ($route == "getGenreDistribution") {
            include 'bbdd/getGenreDistribution.php';
        } else {
            if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
                include 'menu.php';
            } elseif (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) {
                include 'backOffice.php';
            } else {
                include 'menu.php';
            }
        }
    }