<?php
/**
 * PROCESADOR DE FORMULARIO DE CONTACTO
 * Valida y procesa datos del formulario de contacto enviados por los usuarios
 */

if (isset($_POST['producto'])) {
    /* Obtener datos del formulario y sanitizar */
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';
    
    $confirmar = 0;
    $errores = [];

    /* Validar nombre */
    if (empty($nombre)) {
        $errores[] = "El campo nombre no puede estar vacío";
        $confirmar++;
    } else {
        $string_exp = "/^[A-Za-z .'-]+$/";
        if (!preg_match($string_exp, $nombre)) {
            $errores[] = "El nombre contiene caracteres no válidos: <strong>" . htmlspecialchars($nombre) . "</strong>";
            $confirmar++;
        }
    }

    /* Validar correo */
    if (empty($correo)) {
        $errores[] = "El campo correo no puede estar vacío";
        $confirmar++;
    } else {
        $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';
        if (!preg_match($email_exp, $correo)) {
            $errores[] = "El correo no es válido: <strong>" . htmlspecialchars($correo) . "</strong>";
            $confirmar++;
        }
    }

    /* Validar teléfono */
    if (empty($telefono)) {
        $errores[] = "Debe agregar un número de teléfono";
        $confirmar++;
    } else {
        if (!is_numeric($telefono)) {
            $errores[] = "El teléfono debe contener solo números: <strong>" . htmlspecialchars($telefono) . "</strong>";
            $confirmar++;
        }
    }

    /* Validar mensaje */
    if (empty($mensaje)) {
        $errores[] = "El mensaje no puede estar vacío";
        $confirmar++;
    }

    /* Procesar si no hay errores */
    if ($confirmar == 0) {
        /* Sanitizar datos para el email */
        $nombre_seguro = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
        $correo_seguro = filter_var($correo, FILTER_SANITIZE_EMAIL);
        $telefono_seguro = htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8');
        $mensaje_seguro = htmlspecialchars(stripslashes($mensaje), ENT_QUOTES, 'UTF-8');
        
        $destino = "kamilnova03@gmail.com";
        $asunto = "Mensaje de contacto desde kamilnova.com";

        /* Construir cuerpo del mensaje */
        $cuerpo_mensaje = "Nombre: " . $nombre_seguro . "\n" .
                         "Correo: " . $correo_seguro . "\n" .
                         "Teléfono: " . $telefono_seguro . "\n" .
                         "---\n" .
                         $mensaje_seguro . "\n";

        /* Headers de seguridad para el email */
        $headers = "From: " . $correo_seguro . "\r\n";
        $headers .= "Reply-To: " . $correo_seguro . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $headers .= "Content-Transfer-Encoding: 8bit";

        /* Enviar email */
        if (mail($destino, $asunto, $cuerpo_mensaje, $headers)) {
            echo '<script type="text/javascript">alert("Gracias por contactarnos. Tu mensaje ha sido enviado correctamente.");</script>';
        } else {
            echo '<script type="text/javascript">alert("Error al enviar el email. Por favor, intenta de nuevo más tarde.");</script>';
            $confirmar++;
        }
    } else {
        /* Mostrar errores en la página */
        foreach ($errores as $error) {
            echo "<label class='errores'>* " . $error . "<br /></label>";
        }
    }
}
