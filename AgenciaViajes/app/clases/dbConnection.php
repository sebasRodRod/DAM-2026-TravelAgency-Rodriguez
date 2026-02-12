<?php
try {
    // Conexion a la base de datos
    $pdo = new PDO("mysql:host=localhost;dbname=agencia_viajes", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

