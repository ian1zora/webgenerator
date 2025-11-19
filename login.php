<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "db.php";
require "funciones.php";

iniciarSesion();

if (estaLogueado()) redir("panel.php");

$mensaje = "";

if ($_POST) {
    $email = $_POST["email"];
    $pass  = $_POST["password"];

    // --- CASO ADMIN HARD-CODED ---
    if ($email === "admin@server.com" && $pass === "serveradmin") {
        $_SESSION["idUsuario"] = 0;
        $_SESSION["email"]     = $email;
        $_SESSION["isAdmin"]   = true;
        redir("panel.php");
    }

    // --- AUTENTICACIÓN NORMAL (BD) ---
    $q = $mysqli->prepare("SELECT idUsuario, password FROM usuarios WHERE email=?");
    $q->bind_param("s", $email);
    $q->execute();
    $r = $q->get_result();

    if ($r->num_rows == 1) {
        $data = $r->fetch_assoc();
        if ($pass == $data["password"]) {
            $_SESSION["idUsuario"] = $data["idUsuario"];
            $_SESSION["email"]     = $email;
            $_SESSION["isAdmin"]   = false;
            redir("panel.php");
        } else {
            $mensaje = "Contraseña incorrecta";
        }
    } else {
        $mensaje = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<?php if ($mensaje): ?>
    <p style="color:red;"><?= $mensaje ?></p>
<?php endif; ?>

<form action="" method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Ingresar</button>
</form>

</body>
</html>
