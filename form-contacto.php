<?php

if (isset($_POST['producto'])) {

    $nombre = $_POST['nombre'];

    $correo = $_POST['correo'];

    $telefono = $_POST['telefono'];

    $mensaje = $_POST['mensaje'];

    $confirmar = 0;



    if (empty($nombre)) {

        echo " <label class='errores'> * El campo nombre no puede estar vacio <br /> </label> ";

        $confirmar++;
    } else {

        $string_exp = "/^[A-Za-z .'-]+$/";

        if (!preg_match($string_exp, $nombre)) {

            echo "<label class='errores'>*El campo nombre: <strong class='error_negro'>"  . $nombre . "</strong> no es valido <br /> </label>";

            $confirmar++;
        }
    }


    if (empty($correo)) {

        echo " <label class='errores'> * El campo correo no puede estar vacio<br /> </label>";

        $confirmar++;
    } else {

        $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';

        if (!preg_match($email_exp, $correo)) {

            echo "<label class='errores'>* El correo : <strong class='error_negro'>"  . $correo . "</strong> no es valido <br /> </label>";

            $confirmar++;
        }
    }

    if (empty($telefono)) {

        echo " <label class='errores'>* Agregar numero de teléfono <br /> </label>";
    } else {

        if (!is_numeric($telefono)) {

            echo " <label class='errores'>* El numero : <strong class='error_negro'>"  . $telefono . "</strong> no es válido<br /> </label>";
        }
    }

    if (empty($mensaje)) {

        echo " <label class='errores'> * Agregue un Mensaje<br /> </label>";

        $confirmar++;
    }

    if ($confirmar == 0) {

        echo '

        <script type="text/javascript">

        alert("Gracias por contactarnos."); 

        </script>';

        $destino = "kamilnova03@gmail.com";

        $asunto = "Mensaje enviado desde la pagina web kamilnova.com";



        $mensaje =

            "Nombre: " . $nombre . "\n \n" .

            "Correo: " . $correo . "\n \n" .

            "Teléfono: " . $telefono . "\n \n" .

            "Comentario: " . $mensaje . "\n \n";



        mail($destino, $asunto, $mensaje);
    } else {

        echo '

        <script type="text/javascript">

        alert("Error al enviar, verifique los datos."); 

        </script>';
    }
}
