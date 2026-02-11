/*** Array con las imagenes y enlaces que se iran mostrando en la web*/
        var imagenes=new Array(
            ['img/slider/1.jpg',''],
            ['img/slider/2.jpg',''],
            ['img/slider/3.jpg',''],
            ['img/slider/4.jpg','']
        );
        var contador=0;
        /** Funcion para cambiar la imagen y link */
        function rotarImagenes()
        {
            // cambiamos la imagen y la url
            contador++
            document.getElementById("imagen").src=imagenes[contador%imagenes.length][0];   
        }
        /*** Función que se ejecuta una vez cargada la página*/
        onload=function()
        {
            // Cargamos una imagen aleatoria
            rotarImagenes();
   // tiempo de rotacion
            setInterval(rotarImagenes,5000);
        }