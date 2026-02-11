<?php
/**
 * PÁGINA SOBRE NOSOTROS
 * Información corporativa con misión, visión y valores de la empresa
 */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
    <link rel="stylesheet" href="css/estilos-root.css">
    <link rel="stylesheet" href="css/estilos-nosotros.css">
    <link rel="stylesheet" href="css/estilos-menu.css">
    <link rel="stylesheet" href="css/estilos-footer.css">
    <link rel="icon" href="img/icon/logo-kamilnova.png" type="image/png">
    <title>Sobre Nosotros - Kamilnova</title>
</head>

<body>
    <?php
    require_once 'menu.php';
    require_once 'data/nosotros-data.php';
    require_once 'components/about-card.php';
    ?>

    <main class="page">
        <?php renderAboutCard($mision['titulo'], $mision['texto']); ?>
        <?php renderAboutCard($vision['titulo'], $vision['texto']); ?>
        <?php renderValuesCard($valores); ?>
    </main>

    <?php require_once 'footer.php'; ?>

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/scroll.js"></script>
</body>

</html>