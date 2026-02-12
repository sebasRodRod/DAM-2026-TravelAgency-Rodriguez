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
        <title>info <?= $viaje['title'] ?></title>
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
        <?php include '../vistas/header.php' ?>
        <?php include "../vistas/navbar.php" ?>

        <div id="travelExtendedInfo">
            <div id="imgDiv">
                <img src="<?= $viaje['image'] ?>" alt="<?= $viaje['title'] ?>"/>
            </div>
            <div id="basicInfo">
                <h1><?= $viaje['title'] ?></h1>
                <h2><?= $viaje['price'] ?>  €</h2>
                <div id="infoFechas">
                    <p>
                        <strong>Inicio:</strong> <?= $viaje['start'] ?> <br>
                        <strong>final:</strong> <?= $viaje['end'] ?>
                    </p>
                    <p>
                        <strong>Tipo:</strong> <?= $viaje['type'] ?> <br><br>
                        <strong>Plazas:</strong> <?= $viaje['AV_places'] ?> 
                    </p>
                </div>
            </div>
            <div id="descriptionDiv">
                <p><?= $viaje['description'] ?></p>
            </div>
        </div>

        <?php include "../vistas/footer.php" ?>
    </body>
</html>

