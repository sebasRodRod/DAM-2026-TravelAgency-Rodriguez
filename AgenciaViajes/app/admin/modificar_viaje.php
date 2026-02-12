<?php
session_start();

// Check if the user is logged in, if not then redirect him to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
?>

<?php
$id = $_GET['id'] ?? '';

try {
    include '../clases/dbConnection.php';
    $stmt = $pdo->prepare("SELECT * FROM viajes WHERE id=:id");
    $stmt->execute([':id' => $id]);
    $viaje = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $ex) {
    die("Hubo algún error en la conexión");
}
?>

<html>
    <head>
        <title>Modificar viaje</title>
        <link rel="stylesheet" href="../assets/style.css">
        <style>
            body{
                align-content: center;
                justify-items: center;
            }
        </style>
    </head>
    <body>
        <form action="../assets/procesado_modificar.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="campoModificar">
                <label>Titulo:</label>
                <input type="text" name="title" value="<?= $viaje['title'] ?>" required>
            </div>
            <div class="campoModificar">
                <label>Descripción:</label>
                <input type="text" name="description" value="<?= $viaje['description'] ?>" required>
            </div>
            <div class="campoModificar">
                <label>Precio:</label>
                <input type="number" name="price" value="<?= $viaje['price'] ?>" required>
            </div>
            <div class="campoModificar">
                <label>fecha inicio:</label>
                <input type="date" name="start" value="<?= $viaje['start'] ?>" required>
            </div>
            <div class="campoModificar">
                <label>fecha fin:</label>
                <input type="date" name="end" value="<?= $viaje['end'] ?>" required>
            </div>
            <div class="campoModificar">
                <input type="radio" id="featured" name="featured" value= 1 required>
                <label for="featured">destacado</label><br>
                <input type="radio" id="nonfeatured" name="featured" value= 0 required>
                <label for="nonfeatured">No destacado</label><br>
            </div>
            <div class="campoModificar">
                <label>Tipo:</label>
                <input type="text" name="type" value="<?= $viaje['type'] ?>" required>
            </div>
            <div class="campoModificar">
                <label>Plazas:</label>
                <input type="number" name="places" value="<?= $viaje['AV_places'] ?>" required>
            </div>
            <div class="campoModificar">
                <label>Imagen:</label>
                <input type='file' name='file'/>
            </div>
            <input id="guardarMod" type="submit" value="Guardar" >
            <a class="goBack" href="../public/viajes.php">Volver</a>

        </form>
    </body>
</html>
