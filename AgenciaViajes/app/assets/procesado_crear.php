<?php
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = trim($_POST['price'] ?? '');
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';
$featured = $_POST['featured'] ?? '';
$type = trim($_POST['type'] ?? '');
$AV_places = trim($_POST['places'] ?? '');
$image = $_FILES['file']['name'] ?? '';

if ($title == '' || $description == '' || $price == '' || $start == '' || $end == '' || $featured == '' || $type == '' || $AV_places == '' || $image == '') {
    $mensaje = "Error: Todos los campos son obligatorios";
} else {
    try {
        include '../clases/dbConnection.php';
        $target_file = '../assets/images/' . $image;
        $file_extension = pathinfo(
                $target_file, PATHINFO_EXTENSION);

        $file_extension = strtolower($file_extension);
        $valid_extension = array("png", "jpeg", "jpg");
        if (in_array($file_extension, $valid_extension)) {

            if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
                $stmt = $pdo->prepare("INSERT INTO viajes (title, description, price, start, end, featured, type, AV_places, image) VALUES (:title, :description, :price, :start, :end, :featured, :type, :AV_places, :image);");
                $stmt->execute([
                    ':title' => $title,
                    ':description' => $description,
                    ':price' => $price,
                    ':start' => $start,
                    ':end' => $end,
                    ':featured' => $featured,
                    ':type' => $type,
                    ':AV_places' => $AV_places,
                    ':image' => $target_file,
                ]);
                $mensaje = "viaje creado con éxito";
            }else{
                throw new PDOException();
            }
        }else{
            $mensaje = "imagen no válida";
        }
    } catch (PDOException $ex) {
        $mensaje = "ERROR: Algo salió mal durante la creación del viaje.";
    }
}
?>

<html>
    <head>
        <title>Create viaje info</title>
        <link rel="stylesheet" href="../assets/style.css">
        <style>
            body{
                align-content: center;
                justify-items: center;
            }
        </style>
    </head>
    <body>
        <div class="modBox">
            <p><?= $mensaje ?></p>
            <a class="goBack" href="../public/index.php">Volver</a>
        </div>
    </body>
</html>