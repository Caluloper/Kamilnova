<?php
/**
 * Componente de tarjeta de producto reutilizable
 * 
 * @param string $nombre - Nombre del producto
 * @param string $imagen - URL de la imagen
 * @param string $link   - URL del detalle (opcional)
 */
function renderProductCard($nombre, $imagen, $link = '#') {
?>
    <article class="product-card">
        <div class="product-image">
            <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= htmlspecialchars($nombre) ?>">
        </div>
        <p class="product-name"><?= htmlspecialchars($nombre) ?></p>
        <a href="<?= htmlspecialchars($link) ?>" class="btn-product">ver más</a>
    </article>
<?php
}
