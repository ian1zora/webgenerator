<?php
require "funciones.php";

iniciarSesion();
session_destroy();
redir("login.php");
?>
