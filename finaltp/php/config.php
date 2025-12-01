<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'cfp');

$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($link === false) {
    die("ERROR: No se pudo conectar a la base de datos. " . mysqli_connect_error());
}

function obtenerTrayectos($link) {
    $sql = "SELECT id, titulo, descripcion, imagen FROM trayectos ORDER BY id ASC";
    $result = mysqli_query($link, $sql);
    $trayectos = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $trayectos[] = $row;
        }
    }
    return $trayectos;
}

?>