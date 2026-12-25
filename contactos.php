<?php
/**
 * PÁGINA DE CONTACTO
 * Información de contacto, formulario de consultas y ubicación en mapa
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
    <link rel="stylesheet" href="css/estilos-contactos.css">
    <link rel="stylesheet" href="css/estilos-menu.css">
    <link rel="stylesheet" href="css/estilos-footer.css">
    <link rel="icon" href="img/icon/logo-kamilnova.png" type="image/png">
    <title>Contacto - Kamilnova</title>
</head>

<body>
    <?php
    require_once 'menu.php';
    require_once 'data/contacto-data.php';
    require_once 'components/contact-info.php';
    $previousInput = ($sent ?? false) ? [] : $_POST;
    $previousValue = fn($field) => htmlspecialchars(is_string($previousInput[$field] ?? null) ? $previousInput[$field] : '');
    ?>

    <main class="page">
        <section class="contact-section">
            <div class="contact-container">
                <div class="contact-info">
                    <h2>Información de Contacto</h2>
                    <?php foreach ($contactInfo as $info): ?>
                        <?php renderContactInfoItem($info['icono'], $info['titulo'], $info['lineas']); ?>
                    <?php endforeach; ?>
                    <?php renderSocialLinks($redesSociales); ?>
                </div>

                <div class="contact-form">
                    <h2>Envíanos un mensaje</h2>
                    <?php if ($sent ?? false): ?>
                        <p class="form-notice form-success" role="status">Gracias por contactarnos. Tu mensaje fue enviado.</p>
                    <?php endif; ?>
                    <?php foreach ($errores ?? [] as $error): ?>
                        <p class="form-notice form-error" role="alert"><?= $error ?></p>
                    <?php endforeach; ?>
                    <form action="form-contacto.php" method="POST">
                        <div class="form-group">
                            <label for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" value="<?= $previousValue('nombre') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="correo" value="<?= $previousValue('correo') ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="tel" id="telefono" name="telefono" value="<?= $previousValue('telefono') ?>">
                        </div>
                        <div class="form-group">
                            <label for="mensaje">Mensaje</label>
                            <textarea id="mensaje" name="mensaje" rows="4" required><?= $previousValue('mensaje') ?></textarea>
                        </div>
                        <button type="submit" class="btn">Enviar mensaje</button>
                    </form>
                </div>
            </div>
        </section>

        <?php renderMapSection($ubicacion); ?>
    </main>

    <?php require_once 'footer.php'; ?>

    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/scroll.js"></script>
</body>

</html>