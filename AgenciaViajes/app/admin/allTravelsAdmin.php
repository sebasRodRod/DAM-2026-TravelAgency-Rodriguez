<?php
include '../clases/dbConnection.php';
?>

<div id="AllTravelsGrid">
    <?php
    $sql = 'SELECT * FROM viajes';
        $sql = $sql . $filtro;
    foreach ($pdo->query($sql) as $viaje) {
        echo ' <div class="travelAdmin">'
        . '<h2 id="travelTitle">' . $viaje["title"] . "</h2>" .
        "<h3>" . $viaje["price"] . "€</h3>" .
        "<h4>" . $viaje["start"] . " | " . $viaje["end"] . "</h4>" .
        '<img class="travelImg" src="' . $viaje['image'] . '" alt="' . $viaje['title'] . '">'
        . '<div class="buttonBox">'
        . '<a class="modifyBtn" href="../admin/modificar_viaje.php?id=' . $viaje['id'] . '">Modificar</a>'
        . '<a class="deleteBtn" href="../assets/procesado_eliminar.php?id=' . $viaje['id'] . '">Eliminar</a>'
        . '</div>'
        . '</div>';
    }
    ?>
</div>

