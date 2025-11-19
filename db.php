<?php
$mysqli = new mysqli(
    "localhost",
    "adm_webgenerator",
    "webgenerator2024",
    "webgenerator"
);

if ($mysqli->connect_errno) {
    die("Error de conexión MySQL: " . $mysqli->connect_error);
}
?>
