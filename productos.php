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
    <link rel="stylesheet" href="css/estilos-productos.css">
    <link rel="stylesheet" href="css/estilos-menu.css">
    <link rel="stylesheet" href="css/estilos-footer.css">
    <link rel="icon" href="img/icon/logo-kamilnova.png" type="image/png">
    <title>Productos - Kamilnova</title>
</head>

<body>
    <?php
    require_once 'menu.php';
    require_once 'data/productos-data.php';
    require_once 'components/product-card.php';

    /**
     * Cálculo de paginación
     * Determina el total de páginas basado en la cantidad de productos
     */
    $totalProductos = count($productos);
    $totalPaginas = ceil($totalProductos / $productosPorPagina);
    ?>

    <main class="page">
        <!-- Título de sección -->
        <section class="page-title-section">
            <h1>Productos</h1>
        </section>

        <!-- Catálogo de productos -->
        <section class="products-catalog">
            <?php for ($pagina = 1; $pagina <= $totalPaginas; $pagina++):
                $inicio = ($pagina - 1) * $productosPorPagina;
                $productosPagina = array_slice($productos, $inicio, $productosPorPagina);
                $activa = $pagina === 1 ? 'active' : '';
            ?>
                <!-- Página <?= $pagina ?> -->
                <div class="products-page <?= $activa ?>" data-page="<?= $pagina ?>">
                    <div class="products-grid">
                        <?php foreach ($productosPagina as $producto): ?>
                            <?php
                            $link = 'producto-detalle.php?producto=' . htmlspecialchars($producto['slug']);
                            renderProductCard($producto['nombre'], $producto['imagen'], $link);
                            ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endfor; ?>

            <!-- Paginación -->
            <div class="pagination">
                <button class="page-btn prev-btn" data-action="prev">
                    <i class="fas fa-chevron-left"></i> Anterior
                </button>
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <button class="page-btn <?= $i === 1 ? 'active' : '' ?>" data-page="<?= $i ?>"><?= $i ?></button>
                <?php endfor; ?>
                <span class="page-dots">...</span>
                <button class="page-btn next-btn" data-action="next">
                    Siguiente <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </section>
    </main>

    <?php require_once 'footer.php'; ?>

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/scroll.js"></script>
    <script src="js/productos-pagination.js"></script>
</body>

</html>