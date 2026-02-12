<nav id="navbar">
    <ul>
        <li><a class="NavOption" href="../public/index.php">Inicio</a></li>
        <li><a class="NavOption" href="../public/viajes.php">Viajes</a></li>

        <?php
        if ((isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) && $_SESSION["username"] == "admin") {
            echo '<li><a class="NavOption" href="../admin/crear_viaje.php">Crear viaje</a></li>';
        }
        ?>
    </ul>
</nav>

