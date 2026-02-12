<header>
    <div id="Header">
        <img id="Logo" src="../assets/logo.png" alt="Logo">
        <?php
        if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
            echo '<a id="loginBtn" href="./login.php">Iniciar Sesión</a>';
        }else{
            echo '<a id="loginBtn" href="../assets/cerrarSesion.php">Cerrar Sesión</a>';
        }
        ?>
    </div>
</header>

