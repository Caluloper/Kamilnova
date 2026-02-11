/**
 * SLIDER DE IMAGENES - PÁGINA PRINCIPAL
 * Rotación automática de imágenes cada 5 segundos
 */

/* Array de rutas de imágenes del slider */
var imagenes = new Array(
    ['img/slider/1.jpg', ''],
    ['img/slider/2.jpg', ''],
    ['img/slider/3.jpg', ''],
    ['img/slider/4.jpg', '']
);

var contador = 0;

/**
 * Cambiar imagen y actualizar src del elemento HTML
 */
function rotarImagenes()
{
    contador++;
    document.getElementById("imagen").src = imagenes[contador % imagenes.length][0];
}

/**
 * Inicializar slider cuando la página carga
 */
onload = function()
{
    rotarImagenes();
    /* Intervalo de rotación: 5000ms (5 segundos) */
    setInterval(rotarImagenes, 5000);
}