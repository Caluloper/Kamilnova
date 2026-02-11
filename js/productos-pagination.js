/**
 * PAGINACIÓN DE PRODUCTOS
 * Sistema de navegación entre páginas de catálogo
 * Incluye paginación numérica, botones siguiente/anterior y navegación por teclado
 */

document.addEventListener('DOMContentLoaded', function() {
    const pageButtons = document.querySelectorAll('.page-btn[data-page]');
    const nextButton = document.querySelector('.page-btn[data-action="next"]');
    const prevButton = document.querySelector('.page-btn[data-action="prev"]');
    const productPages = document.querySelectorAll('.products-page');
    const totalPages = productPages.length;
    let currentPage = 1;
    
    /**
     * Cambiar página de productos
     * @param {number} pageNumber - Número de página a mostrar
     */
    function switchPage(pageNumber) {
        if (pageNumber < 1 || pageNumber > totalPages) return;
        
        currentPage = pageNumber;
        
        /* Remover clase active de todos los elementos */
        pageButtons.forEach(btn => btn.classList.remove('active'));
        productPages.forEach(page => page.classList.remove('active'));
        
        /* Establecer nueva página como activa */
        const selectedButton = document.querySelector(`.page-btn[data-page="${pageNumber}"]`);
        const selectedPage = document.querySelector(`.products-page[data-page="${pageNumber}"]`);
        
        if (selectedButton) {
            selectedButton.classList.add('active');
        }
        if (selectedPage) {
            selectedPage.classList.add('active');
        }
        
        /* Scroll suave hacia la sección de catálogo */
        document.querySelector('.products-catalog').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
    
    /**
     * Listeners para botones de página numérica
     */
    pageButtons.forEach(button => {
        button.addEventListener('click', function() {
            const pageNumber = parseInt(this.getAttribute('data-page'));
            switchPage(pageNumber);
        });
    });
    
    /**
     * Listener para botón "Siguiente"
     */
    if (nextButton) {
        nextButton.addEventListener('click', function() {
            if (currentPage < totalPages) {
                switchPage(currentPage + 1);
            } else {
                /* Circular: volver a primera página */
                switchPage(1);
            }
        });
    }
    
    /**
     * Listener para botón "Anterior"
     */
    if (prevButton) {
        prevButton.addEventListener('click', function() {
            if (currentPage > 1) {
                switchPage(currentPage - 1);
            } else {
                /* Circular: ir a última página */
                switchPage(totalPages);
            }
        });
    }
    
    /**
     * Navegación con teclado - Flechas izquierda/derecha
     */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight' && currentPage < totalPages) {
            switchPage(currentPage + 1);
        } else if (e.key === 'ArrowLeft' && currentPage > 1) {
            switchPage(currentPage - 1);
        }
    });
});
