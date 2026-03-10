document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');

    // Función para encoger
    const colapsar = () => {
        sidebar.classList.add('mini');
        mainContent.classList.add('full');
    };

    // Función para expandir
    const expandir = () => {
        sidebar.classList.remove('mini');
        mainContent.classList.remove('full');
    };

    // Eventos del mouse
    sidebar.addEventListener('mouseenter', expandir);
    sidebar.addEventListener('mouseleave', colapsar);

    // Iniciar colapsado para dar más espacio al contenido
    colapsar();
});