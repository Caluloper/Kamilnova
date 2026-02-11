<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@200;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
    integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <script src="js/slider_index.js"></script>
    <link rel="stylesheet" href="css/estilos-index.css">
   
    <title>Kamilnova</title>
</head>
<body>
    
<?php 
    require_once 'menu.php';
?> 

    <div class="slider_index">
        <img src="" id="imagen">
        <div class="slogan">
            <h1>Gestores Ambientales Internacionales e Importadores de Insumos Agrícolas</h1>
        </div>
    </div>


    <div class="grid-nosotros">
        <div class="nosotros">
            <div class="nosotros-titulo">
                <p>NOSOTROS</p>
            </div>
            <div class="nosotros-texto">
                <p>
En 2019 en la ciudad de Guayaquil nace la empresa de KAMILNOVA S.A. cuya actividad comercial se basa en la exportación de aceite usado de cocina para biodiesel y la comercialización de productos de consumo masivo.
		</p>
            </div>
            <div class="nosotros-boton">
                <a href="nosotros.php">Ver más</a>
            </div>
        </div>
    </div>


    <div class="grid-productos">
        <div class="productos">
            <div class="productos-titulo">
                <p>PRODUCTOS</p>
            </div>
            <div class="mani">
                <img src="img/productos/p-mani.png" alt="">
                <p>MANÍ</p>
            </div>
            <div class="cafe">
                <img src="img/productos/p-cafe.png" alt="">
                <p>CAFÉ</p>
            </div>
            <div class="lenteja">
                <img src="img/productos/p-lenteja.png" alt="">
                <p>LENTEJA</p>
            </div>

            <div class="producto-ver-mas">
                <a href="productos.php">Ver más</a>
            </div>


        </div>
    </div>


    <div class="grid-distribuimos">
        <div class="distribuimos">
            <div class="distribuimos-titulo">
                <p>DISTRIBUIMOS</p>
            </div>
            <div class="dulce-higo">
                <img src="img/productos/higo.png" alt="">
              
            </div>
            <div class="durazno">
                <img src="img/productos/durazno.png" alt="">
               
            </div>
            <div class="mermelada">
                <img src="img/productos/mermelada_pina.png" alt="">
                
            </div>

            <div class="distribuimos-ver-mas">
                <a href="https://www.dlaury.com">Ver más</a>
            </div>


        </div>
    </div>


    <?php 
        require_once 'footer.php';
    ?> 


</body>
</html>



