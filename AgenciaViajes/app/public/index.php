<?php
    session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>
            Home - Agencia viajes - SRR
        </title>
        <link rel="stylesheet" href="../assets/style.css">

    </head>
    <?php include '../vistas/header.php' ?>
    <?php include "../vistas/navbar.php" ?>
    <body>
        <?php include "../vistas/infoAgencia.php" ?>
        <?php include "../vistas/featuredTravels.php" ?>
        
        <?php include "../vistas/footer.php" ?>
        
    </body>
</html>
