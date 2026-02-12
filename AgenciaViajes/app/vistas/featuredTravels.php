<?php
include '../clases/dbConnection.php';
?>

<div id="FeaturedTravelsGrid">
    <?php
    $sql = 'SELECT * FROM viajes WHERE featured=1';
    foreach ($pdo->query($sql) as $viaje) {
        echo '<a href=../public/travelExtendedInfo.php?id='.$viaje["id"].'"> <div class="FeaturedTravel">'
        . '<h1 id="FeaturedTravelTitle">' . $viaje["title"] . "</h1>" .
        "<h2>" . $viaje["price"] . "€</h2>" .
        "<h3>" . $viaje["start"] . " | " . $viaje["end"] . "</h3>" .
        '<img class="featuredTravelImg" src="' . $viaje['image'] . '" alt="' . $viaje['title'] . '">'
        . '</div> </a>';
    }
    ?>
</div>

