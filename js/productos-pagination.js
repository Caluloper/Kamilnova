/**
 * PAGINACION DE PRODUCTOS - KAMILNOVA
 * Maneja la navegación entre páginas de productos
 */

document.addEventListener('DOMContentLoaded', function() {
    const pageButtons = document.querySelectorAll('.page-btn[data-page]');
    const nextButton = document.querySelector('.page-btn[data-action="next"]');
    const prevButton = document.querySelector('.page-btn[data-action="prev"]');
    const productPages = document.querySelectorAll('.products-page');
    const totalPages = productPages.length;
    let currentPage = 1;
    
    // Función para cambiar de página
    function switchPage(pageNumber) {
        if (pageNumber < 1 || pageNumber > totalPages) return;
        
        currentPage = pageNumber;
        
        // Remover clase active de todos los botones y páginas
        pageButtons.forEach(btn => btn.classList.remove('active'));
        productPages.forEach(page => page.classList.remove('active'));
        
        // Agregar clase active al botón y página seleccionados
        const selectedButton = document.querySelector(`.page-btn[data-page="${pageNumber}"]`);
        const selectedPage = document.querySelector(`.products-page[data-page="${pageNumber}"]`);
        
        if (selectedButton) {
            selectedButton.classList.add('active');
        }
        if (selectedPage) {
            selectedPage.classList.add('active');
        }
        
        // Scroll suave hacia arriba del catálogo
        document.querySelector('.products-catalog').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
    
    // Event listeners para los botones de paginación numéricos
    pageButtons.forEach(button => {
        button.addEventListener('click', function() {
            const pageNumber = parseInt(this.getAttribute('data-page'));
            switchPage(pageNumber);
        });
    });
    
    // Event listener para botón "Siguiente"
    if (nextButton) {
        nextButton.addEventListener('click', function() {
            if (currentPage < totalPages) {
                switchPage(currentPage + 1);
            } else {
                // Volver a la primera página si estamos en la última
                switchPage(1);
            }
        });
    }
    
    // Event listener para botón "Anterior"
    if (prevButton) {
        prevButton.addEventListener('click', function() {
            if (currentPage > 1) {
                switchPage(currentPage - 1);
            } else {
                // Ir a la última página si estamos en la primera
                switchPage(totalPages);
            }
        });
    }
    
    // Navegación con teclado (flechas izquierda/derecha)
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight' && currentPage < totalPages) {
            switchPage(currentPage + 1);
        } else if (e.key === 'ArrowLeft' && currentPage > 1) {
            switchPage(currentPage - 1);
        }
    });
});
