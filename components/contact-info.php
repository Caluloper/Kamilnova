<?php
/**
 * Componente de item de información de contacto
 */
function renderContactInfoItem($icono, $titulo, $lineas) {
?>
    <div class="info-item">
        <i class="<?= htmlspecialchars($icono) ?>"></i>
        <div>
            <h3><?= htmlspecialchars($titulo) ?></h3>
            <?php foreach ($lineas as $linea): ?>
                <p><?= htmlspecialchars($linea) ?></p>
            <?php endforeach; ?>
        </div>
    </div>
<?php
}

/**
 * Componente de enlaces de redes sociales
 */
function renderSocialLinks($redes) {
?>
    <div class="social-links">
        <?php foreach ($redes as $red): ?>
            <a href="<?= htmlspecialchars($red['url']) ?>" target="_blank" title="<?= htmlspecialchars($red['nombre']) ?>">
                <i class="<?= htmlspecialchars($red['icono']) ?>"></i>
            </a>
        <?php endforeach; ?>
    </div>
<?php
}

/**
 * Componente de sección de mapa
 */
function renderMapSection($ubicacion) {
?>
    <section class="map-section">
        <div class="location-badge"><?= htmlspecialchars($ubicacion['badge']) ?></div>
        <p class="location-address"><?= htmlspecialchars($ubicacion['direccion']) ?></p>
        <div class="map-container">
            <iframe src="<?= htmlspecialchars($ubicacion['mapa']) ?>" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>
<?php
}
