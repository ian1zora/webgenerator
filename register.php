<?php
require "db.php";
require "funciones.php";

iniciarSesion();
if (estaLogueado()) redir("panel.php");

$mensaje = "";

if ($_POST) {
    $email = $_POST["email"];
    $p1 = $_POST["password"];
    $p2 = $_POST["password2"];

    if ($p1 !== $p2) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {

        $q = $mysqli->prepare("SELECT idUsuario FROM usuarios WHERE email=?");
        $q->bind_param("s", $email);
        $q->execute();
        $r = $q->get_result();

        if ($r->num_rows > 0) {
            $mensaje = "El email ya está registrado.";
        } else {

            $ins = $mysqli->prepare("INSERT INTO usuarios(email,password) VALUES (?,?)");
            $ins->bind_param("ss", $email, $p1);
            $ins->execute();

            $mensaje = "Registro exitoso.";
            redir("login.php");
        }
    }
}
?>
<h1>Registrarte es simple.</h1>
<form method="POST">
    Email: <input type="email" name="email" required><br>
    Contraseña: <input type="password" name="password" required><br>
    Repetir contraseña: <input type="password" name="password2" required><br>
    <button type="submit">Registrarme</button>
</form>

<p><?= $mensaje ?></p>
