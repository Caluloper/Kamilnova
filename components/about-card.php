<?php
/**
 * Componente de tarjeta About (Misión/Visión)
 */
function renderAboutCard($titulo, $texto) {
?>
    <section class="about-card">
        <div class="card-header">
            <span class="card-badge"><?= htmlspecialchars($titulo) ?></span>
        </div>
        <p class="card-text"><?= htmlspecialchars($texto) ?></p>
    </section>
<?php
}

/**
 * Componente de item de valor
 */
function renderValueItem($nombre, $icono) {
?>
    <div class="value-item">
        <img src="<?= htmlspecialchars($icono) ?>" alt="<?= htmlspecialchars($nombre) ?>" class="value-icon">
        <span class="value-name"><?= htmlspecialchars($nombre) ?></span>
    </div>
<?php
}

/**
 * Componente de tarjeta de valores completa
 */
function renderValuesCard($valores) {
?>
    <section class="about-card values-card">
        <div class="values-header">
            <span class="values-title">Nuestros valores</span>
        </div>
        <div class="values-grid">
            <?php foreach ($valores as $valor): ?>
                <?php renderValueItem($valor['nombre'], $valor['icono']); ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php
}
