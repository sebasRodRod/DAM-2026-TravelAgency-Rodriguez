<?php
$id = $_POST['id'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = trim($_POST['price'] ?? '');
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';
$featured = $_POST['featured'] ?? '';
$type = trim($_POST['type'] ?? '');
$AV_places = trim($_POST['places'] ?? '');
$image = $_FILES['file']['name'] ?? '';

if ($id == '' || $title == '' || $price == '' || $start == '' || $end == '' || $featured == '' || $type == '' || $AV_places == '') {
    $mensaje = "Error: Falta algún campo obligatorio";
} else {
    try {
        include '../clases/dbConnection.php';

        $stmt = $pdo->prepare("UPDATE viajes SET title=:title, description=:description, price=:price, start=:start, end=:end, featured=:featured, type=:type, AV_places=:AV_places WHERE id=:id");
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':price' => $price,
            ':start' => $start,
            ':end' => $end,
            ':featured' => $featured,
            ':type' => $type,
            ':AV_places' => $AV_places,
            ':id' => $id
        ]);
        
        //actualizar imagen
        if ($image != '') {
            $target_file = '../assets/images/' . $image;
            $file_extension = pathinfo(
                    $target_file, PATHINFO_EXTENSION);

            $file_extension = strtolower($file_extension);
            $valid_extension = array("png", "jpeg", "jpg");
            if (in_array($file_extension, $valid_extension)) {

                if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
                    $img_update = $pdo->prepare("UPDATE viajes SET image=:image WHERE id=:id");
                    $img_update->execute([
                        ':image' => $target_file,
                        ':id' => $id
                    ]);
                }
            }
        }

        $mensaje = "Actualización realizada con éxito";
    } catch (PDOException $ex) {
        $mensaje = "ERROR: Algo salió mal durante la actualización de datos.";
    }
}
?>

<html>
    <head>
        <title>Modificación info</title>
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
            <a class="goBack" href="../public/viajes.php">Volver</a>
        </div>
    </body>
</html>


