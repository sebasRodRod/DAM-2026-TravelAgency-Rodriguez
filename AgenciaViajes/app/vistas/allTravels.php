<?php
include '../clases/dbConnection.php';
?>

<div id="AllTravelsGrid">
    <?php
    $sql = 'SELECT * FROM viajes';
    $sql = $sql . $filtro;
    foreach ($pdo->query($sql) as $viaje) {
        echo ' <a href="../public/travelExtendedInfo.php?id='.$viaje["id"].'"> <div class="travel">'
        . '<h2 id="travelTitle">' . $viaje["title"] . "</h2>" .
        "<h3>" . $viaje["price"] . "€</h3>" .
        "<h4>" . $viaje["start"] . " | " . $viaje["end"] . "</h4>" .
        '<img class="travelImg" src="' . $viaje['image'] . '" alt="' . $viaje['title'] . '">'
        . '</div> </a>';
    }
    ?>
</div>

