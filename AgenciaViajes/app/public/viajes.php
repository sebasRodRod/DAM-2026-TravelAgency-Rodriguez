<?php
    session_start();
    $busqueda = (isset($_POST["busqueda"])) ? $_POST["busqueda"] : "";
    $filtro = "";
    
    if($busqueda != ""){
        $filtro = " WHERE title LIKE '%$busqueda%' OR start LIKE '%$busqueda%' OR end LIKE '%$busqueda%' OR price LIKE '%$busqueda%'";
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>
            Viajes - Agencia viajes - SRR
        </title>
        <link rel="stylesheet" href="../assets/style.css">

    </head>
    <?php include '../vistas/header.php' ?>
    <?php include "../vistas/navbar.php" ?>
    <body>
        <?php include "../vistas/buscador.php"; ?>
        <?php
        if ((isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) && $_SESSION["username"] == "admin") {
            include '../admin/allTravelsAdmin.php';
        } else {
            include "../vistas/allTravels.php";
        }
        ?>
        <?php include "../vistas/footer.php" ?>

    </body>
</html>

