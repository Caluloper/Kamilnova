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
    <link rel="stylesheet" href="css/estilos-index.css">
    <link rel="stylesheet" href="css/estilos-menu.css">
    <link rel="stylesheet" href="css/estilos-footer.css">
    <link rel="icon" href="img/icon/logo-kamilnova.png" type="image/png">
    <title>Kamilnova</title>
</head>

<body>
    <?php
    require_once 'menu.php';
    require_once 'data/index-data.php';
    ?>

    <main class="page">
        <section class="hero">
            <img class="hero-image" src="<?= htmlspecialchars($heroData['imagen']) ?>" alt="Acuario">
            <div class="hero-overlay">
                <h1><?= $heroData['titulo'] ?></h1>
            </div>
        </section>

        <div class="section-title">Sobre Nosotros</div>
        <section class="about-section">
            <p><?= htmlspecialchars($aboutData['texto']) ?></p>
            <a class="btn" href="<?= htmlspecialchars($aboutData['link']) ?>">Ver más</a>
        </section>

        <div class="section-title">Productos</div>
        <section class="products-section">
            <div class="products-grid">
                <?php foreach ($productosDestacados as $producto): ?>
                    <div class="product-card">
                        <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                        <p><?= htmlspecialchars($producto['nombre']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="btn" href="productos.php">Ver productos</a>
        </section>
    </main>

    <?php require_once 'footer.php'; ?>

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/scroll.js"></script>
</body>

</html>