<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require "db.php";
require "funciones.php";

iniciarSesion();

if (!estaLogueado()) redir("login.php");

$isAdmin = isset($_SESSION["isAdmin"]) && $_SESSION["isAdmin"] === true;
$idUsuario = $_SESSION["idUsuario"];


// ===========================================================================
//  PROCESAR DESCARGA ZIP
// ===========================================================================
if (isset($_GET["zip"])) {

    $dom = $_GET["zip"];
    $carpeta = "webs/$dom";

    if (!is_dir($carpeta)) {
        die("No existe la web.");
    }

    $zipFile = "$dom.zip";
    $zip = new ZipArchive;
    $zip->open($zipFile, ZipArchive::CREATE);

    $dir = new RecursiveDirectoryIterator($carpeta, RecursiveDirectoryIterator::SKIP_DOTS);
    $files = new RecursiveIteratorIterator($dir);

    foreach ($files as $file) {
        $path = $file->getRealPath();
        $rel = substr($path, strlen($carpeta) + 1);
        $zip->addFile($path, $rel);
    }

    $zip->close();

    header("Content-Type: application/zip");
    header("Content-Disposition: attachment; filename=$zipFile");
    readfile($zipFile);

    unlink($zipFile);
    exit;
}


// ===========================================================================
//  PROCESAR ELIMINACIÓN 
// ===========================================================================
if (isset($_GET["del"])) {

    $dom = $_GET["del"];
    $carpeta = "webs/$dom";

    // borrar BD
    $del = $mysqli->prepare("DELETE FROM webs WHERE dominio=? AND idUsuario=?");
    $del->bind_param("si", $dom, $idUsuario);
    $del->execute();

    // borrar carpeta
    function borrarDir($dir) {
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = "$dir/$file";
            if (is_dir($path)) borrarDir($path);
            else unlink($path);
        }
        rmdir($dir);
    }

    if (is_dir($carpeta)) borrarDir($carpeta);

    redir("panel.php");
}

if ($isAdmin) {
    echo "<h1>Panel del Administrador</h1>";
    echo "<p>Usuario: ".$_SESSION["email"]."</p>";
    echo '<p><a href="logout.php">Cerrar sesión</a></p>';

    echo "<h2>Listado de TODAS las webs:</h2>";

    $q = $mysqli->query("SELECT * FROM webs ORDER BY idUsuario");

    if ($q->num_rows > 0) {
        echo "<ul>";
        while ($row = $q->fetch_assoc()) {
            echo "<li><strong>ID Usuario:</strong> ".$row['idUsuario']." — <strong>Web:</strong> ".$row['dominio']."</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No hay webs registradas.</p>";
    }
    exit;
}

echo "<h1>Bienvenido a tu panel</h1>";
echo "<p>Usuario: ".$_SESSION["email"]."</p>";
echo '<p><a href="logout.php">Cerrar sesión de '.$idUsuario.'</a></p>';


// ===========================================================================
// CREAR WEB
// ===========================================================================
if ($_POST && isset($_POST["nombreWeb"])) {

    $nombreWeb = trim($_POST["nombreWeb"]);
    $dominio = $nombreWeb . $idUsuario;

    // verificar si ya existe
    $check = $mysqli->prepare("SELECT * FROM webs WHERE dominio=?");
    $check->bind_param("s", $dominio);
    $check->execute();
    $exists = $check->get_result();

    if ($exists->num_rows == 0) {
        // Insertar BD
        $insert = $mysqli->prepare("INSERT INTO webs (idUsuario, dominio, fechaCreacion) VALUES (?, ?, NOW())");
        $insert->bind_param("is", $idUsuario, $dominio);
        $insert->execute();

        // Ejecutar script bash
        shell_exec("bash wix.sh $dominio");

        echo "<p style='color:green'>Web <strong>$dominio</strong> creada correctamente.</p>";
    } else {
        echo "<p style='color:red'>Ese dominio ya existe.</p>";
    }
}


// ===========================================================================
//  Form de creación
// ===========================================================================
?>
<h2>Generar Web de:</h2>
<form method="post">
    <input type="text" name="nombreWeb" placeholder="Nombre base">
    <button type="submit">Crear web</button>
</form>

<hr>

<?php
// ===========================================================================
// Listado de webs del usuario
// ===========================================================================
$q = $mysqli->prepare("SELECT dominio FROM webs WHERE idUsuario=?");
$q->bind_param("i", $idUsuario);
$q->execute();
$r = $q->get_result();

echo "<h2>Tus webs:</h2>";

if ($r->num_rows > 0) {
    echo "<ul>";
    while ($web = $r->fetch_assoc()) {

        $dom = $web["dominio"];
        $rutaWeb = "webs/$dom";

        echo "<li>";

        // Ir a la web
        echo "<a href='$rutaWeb/index.php' target='_blank'>$dom</a> ";

        // Descargar ZIP (procesado aquí arriba)
        echo " — <a href='panel.php?zip=$dom'>Descargar ZIP</a>";

        // Eliminar web
        echo " — <a href='panel.php?del=$dom' style='color:red'>Eliminar</a>";

        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No tienes webs creadas todavía.</p>";
}

?>
