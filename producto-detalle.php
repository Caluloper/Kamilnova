<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
    <link rel="stylesheet" href="css/estilos-root.css">
    <link rel="stylesheet" href="css/estilos-producto-detalle.css">
    <link rel="stylesheet" href="css/estilos-menu.css">
    <link rel="stylesheet" href="css/estilos-footer.css">
    <link rel="icon" href="img/icon/logo-kamilnova.png" type="image/png">
    <?php
    require_once 'data/productos-detalle-data.php';
    require_once 'components/product-detail.php';

    /**
     * Obtener el slug del producto desde los parámetros GET de la URL
     */
    $slug = isset($_GET['producto']) ? $_GET['producto'] : '';
    $producto = getProductoBySlug($slug);

    /**
     * Validar si el producto existe
     * Si no existe, redirigir al catálogo de productos
     */
    if (!$producto) {
        header('Location: productos.php');
        exit;
    }
    ?>
    <title><?= htmlspecialchars($producto['nombre']) ?> - Kamilnova</title>
</head>

<body>
    <?php require_once 'menu.php'; ?>

    <main class="page">
        <?php renderProductDetail($producto); ?>

        <div class="back-link">
            <a href="productos.php"><i class="fas fa-arrow-left"></i> Volver a productos</a>
        </div>
    </main>

    <?php require_once 'footer.php'; ?>

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/scroll.js"></script>
</body>

</html>