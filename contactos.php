<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@200;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos-contactos.css">
  
    <title>Contactos</title>
</head>
<body>
<?php 
    require_once 'menu.php';
?> 

    <div class="slider_img">
        <div class="slider_texto">
            <p>Contactos</p>
        </div>
    </div>


    <div class="grid-contactos">

        <div class="contactos"> 
            <div class="direccion">
                <div class="direccion-titulo">
                    <p>Dirección:</p>
                </div>
                <div class="direccion-lugar">
                    <li>COOP. LAS ROCAS MZ489 S6 </li>
                    <li>Guayaquil, Guayas </li>
                    <li>Ecuador 090507</li>
                </div>

            </div>
    
            <div class="correo">
                <div class="correo-titulo">
                    <p>Correos:</p>
                </div>
                <div class="correo-lugar">
                    <li>kamilnova03@gmail.com</li>
                    <li>gerencia@kamilnova.com</li>
                </div>
            </div>
    
            <div class="telefonos">
                <div class="telefonos-titulo">
                    <p>Teléfonos:</p>
                </div>
                <div class="telefonos-lugar">
                    <li>(+593) 984580209</li>
                    <li>(+593) 999430808</li>
                </div>
            </div>
    
    
    
    
    
    
        </div>

        <div class="formulario">
            <form action=""  method="POST">

                  <p>MÁS INFORMACIÓN</p>
    
                  <h5>Datos:</h5>
    
                  <input class="nombre-persona" name="nombre" type="text" placeholder="Nombres">

                  <input class="correo-producto" name="correo" type="email" placeholder="Correo">
    
                  <input class="telefono-producto" name="telefono" type="text" placeholder="Teléfono">
    
                  <textarea class="textarea-producto" name="mensaje" type="text" placeholder="Mensaje"></textarea>
    
                  <input class="boton-producto-form" name="producto" type="submit" value="Enviar" id="enviar">
                
                  <br>
                  <?php 
        require_once 'form-contacto.php';
        
        ?> 

                </form>
        </div>

        <div class="mapa-gye">
            <p>Ubicación Guayaquil</p>
            <div class="maps-gye">           
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3987.014472418516!2d-79.92485678524486!3d-2.1481456984341483!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMsKwMDgnNTMuMyJTIDc5wrA1NScyMS42Ilc!5e0!3m2!1ses!2sec!4v1602794131483!5m2!1ses!2sec" width="100%" height="250" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
             </div>
        </div>
    </div>

    <?php 
    require_once 'footer.php';
    ?> 

    
</body>
</html>
