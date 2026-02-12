<?php
$id = $_GET['id'];
try {
    include '../clases/dbConnection.php';

    $stmt = $pdo->prepare("DELETE FROM viajes WHERE id=:id");
    $stmt->execute([':id' => $id]);
    $viaje = $stmt->fetch(PDO::FETCH_ASSOC);

    $mensaje = "Viaje eliminado con éxito";
} catch (Exception $ex) {
    die("Hubo algún error en la conexión");
}
?>

<html>
    <head>
        <title>Eliminar info</title>
        <link rel="stylesheet" href="../assets/style.css">
        <style>
            body{
                align-content: center;
                justify-items: center;
            }
        </style>
    </head>
    <body>
        <div class="modBox">
            <p><?= $mensaje ?></p>
            <a class="goBack" href="../public/viajes.php">Volver</a>
        </div>
    </body>
</html>


