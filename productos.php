<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@200;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos-productos.css">
  
    <title>Productos</title>
</head>
<body>
<?php 
    require_once 'menu.php';
?> 

    <div class="slider_img">
        <div class="slider_texto">
            <p>Productos</p>
        </div>
    </div>
    
    <div class="grid-productos">
        <div class="mani">
            <div class="mani-titulo">
                <p>MANÍ</p>
            </div>
            
            <div class="mani-img">
                <img src="img/productos/p-mani.png" alt="">
            </div>
            <div class="mani-texto">
                <p>
                    Pasta elaborada con cacahuetes (también maníes) secos, tostados y molidos. 
                    Se utiliza untado en pan, galletas y en sándwiches o como ingrediente en 
                    recetas dulces y saladas. 
                </p>
            </div>
        </div>

        <div class="cafe">
            <div class="cafe-titulo">
                <p>CAFÉ</p>
            </div>
            <div class="cafe-img">
                <img src="img/productos/p-cafe.png" alt="">
            </div>
            <div class="cafe-texto">
                <p>
                    El café soluble o también como conocido como instantáneo, es un polvo granulado 
                    de rápida preparación (el café soluble se disuelve instantáneamente 
                    en agua caliente).
                </p>
            </div>
        </div>

        <div class="lentejas">
            <div class="lentejas-titulo">
                <p>LENTEJA</p>
            </div>
            <div class="lentejas-img">
                <img src="img/productos/p-lenteja.png" alt="">
            </div>
            <div class="lentejas-texto">
                <p>
                    Las lentejas son alimentos altamente nutritivos. Se valora mucho su gran contenido
                     de proteínas, además de niacina, folato, ácido pantoténico, fósforo, 
                     potasio, magnesio y calcio, entre otros.
                </p>
            </div>
        </div>

        <div class="panes">
            <div class="panes-titulo">
                <p>PANES</p>
            </div>
            <div class="panes-img">
                <img src="img/productos/p-pan.png" alt="">
            </div>
            <div class="panes-texto">
                <p>
                    Alimento hecho con harina mezclada con agua y sal que, después de amasada y fermentada 
                    por la acción de la levadura, se cuece al horno con diversas formas y tamaños
                </p>
            </div>
        </div>
    </div>

    
    <div class="grid-ofrecemos">

        <div class="ofrecemos-titulo">
            <P>OFRECEMOS</P>
        </div>
        
        <div class="dulce-higo">

            <div class="dulce-higo-img">
                <img src="img/productos/higo.png" alt="">

            </div>
            
            <div class="dulce-higo-nombre">
                <p>
                    Dulce de higo
                </p>

            </div>
           
        </div>

        <div class="yogurt">
            <div class="yogurt-img">
                <img src="img/productos/durazno.png" alt="">

            </div>

            <div class="yogurt-nombre">
                <p>
                    Yogurt
                </p>

            </div>
        </div>

        <div class="mermelada">

            <div class="mermelada-img">
                <img src="img/productos/mermelada_pina.png" alt="">

            </div>
            <div class="mermelada-nombre">
                <p>
                    Mermelada
                </p>

            </div>
        </div>

        <div class="manjar-leche">
            <div class="manjar-leche-img">
                <img src="img/productos/manjar.png" alt="">

            </div>
            <div class="manjar-leche-nombre">

                <p>
                    Manjar de leche
                </p>
            </div>
        </div>
        
    </div>

    <div class="grid-videos">

        <div class="titulo-video">
            <p>Helados</p>
        </div>


        <video controls muted  src="img/video/video.mp4"></video>
    </div>
    <div class="boton-ver-mas">
        <a href="https://www.dlaury.com">Ver más</a>
    </div>


    <?php 
    require_once 'footer.php';
?> 
</body>
</html>