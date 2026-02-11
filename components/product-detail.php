<?php
/**
 * Componente de detalle de producto
 */

/**
 * Renderiza la sección principal del producto (imagen, nombre, descripción, precios)
 */
function renderProductHeader($producto) {
?>
    <section class="product-header">
        <div class="product-image-container">
            <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
        </div>
        <div class="product-info">
            <h1 class="product-title"><?= htmlspecialchars($producto['nombre']) ?></h1>
            <p class="product-description"><?= htmlspecialchars($producto['descripcion']) ?></p>
            <div class="product-prices">
                <?php foreach ($producto['precios'] as $precio): ?>
                    <span class="price-badge"><?= htmlspecialchars($precio['cantidad']) ?> <?= htmlspecialchars($precio['precio']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php
}

/**
 * Renderiza una sección con título y contenido (instrucciones, almacenamiento, nota)
 */
function renderProductSection($titulo, $contenido, $estaLista = false) {
?>
    <div class="product-section">
        <span class="section-badge"><?= htmlspecialchars($titulo) ?></span>
        <?php if ($estaLista && is_array($contenido)): ?>
            <ol class="section-list">
                <?php foreach ($contenido as $index => $item): ?>
                    <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <p class="section-text"><?= htmlspecialchars($contenido) ?></p>
        <?php endif; ?>
    </div>
<?php
}

/**
 * Renderiza el detalle completo del producto
 */
function renderProductDetail($producto) {
?>
    <div class="product-detail-container">
        <?php renderProductHeader($producto); ?>
        
        <div class="product-details">
            <?php renderProductSection('Instrucciones de uso', $producto['instrucciones'], true); ?>
            <?php renderProductSection('Almacenamiento', $producto['almacenamiento']); ?>
            <?php renderProductSection('Nota', $producto['nota']); ?>
        </div>
    </div>
<?php
}
