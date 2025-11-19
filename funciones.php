<?php
function iniciarSesion() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function estaLogueado() {
    iniciarSesion();
    return isset($_SESSION['idUsuario']);
}

function redir($url) {
    header("Location: $url");
    exit;
}
?>
