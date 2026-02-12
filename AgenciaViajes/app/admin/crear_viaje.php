<?php
session_start();

// Check if the user is logged in, if not then redirect him to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../public/login.php");
    exit;
}
?>

<html>
    <head>
        <title>Crear viaje</title>
        <link rel="stylesheet" href="../assets/style.css">
        <style>
            body{
                align-content: center;
                justify-items: center;
            }
        </style>
    </head>
    <body>
        <form action="../assets/procesado_crear.php" method="POST" enctype="multipart/form-data">
            <div class="campoModificar">
                <label>Titulo:</label>
                <input type="text" name="title" required>
            </div>
            <div class="campoModificar">
                <label>Descripción:</label>
                <input type="text" name="description" required>
            </div>
            <div class="campoModificar">
                <label>Precio:</label>
                <input type="number" name="price" required>
            </div>
            <div class="campoModificar">
                <label>fecha inicio:</label>
                <input type="date" name="start" required>
            </div>
            <div class="campoModificar">
                <label>fecha fin:</label>
                <input type="date" name="end" required>
            </div>
            <div class="campoModificar">
                <input type="radio" id="featured" name="featured" value= 1 required>
                <label for="featured">destacado</label><br>
                <input type="radio" id="nonfeatured" name="featured" value= 0 required>
                <label for="nonfeatured">No destacado</label><br>
            </div>
            <div class="campoModificar">
                <label>Tipo:</label>
                <input type="text" name="type" required>
            </div>
            <div class="campoModificar">
                <label>Plazas:</label>
                <input type="number" name="places" required>
            </div>
            <div class="campoModificar">
                <label>Imagen:</label>
                <input type='file' name='file' required/>
            </div>
            <input id="guardarMod" type="submit" value="Guardar" >
            <a class="goBack" href="../public/viajes.php">Volver</a>

        </form>
    </body>
</html>

