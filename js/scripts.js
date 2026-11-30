/*!
    * Start Bootstrap - SB Admin v7.0.7 (https://startbootstrap.com/template/sb-admin)
    * Copyright 2013-2023 Start Bootstrap
    * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-sb-admin/blob/master/LICENSE)
    */
    // 
// Scripts
// 

window.addEventListener('DOMContentLoaded', event => {

    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

    // Modo oscuro: aplicar preferencia guardada y manejar el boton de la barra superior
    const iconoModo = document.getElementById('iconoModoOscuro');
    function actualizarIconoModo() {
        if (!iconoModo) return;
        if (document.body.classList.contains('dark-mode')) {
            iconoModo.classList.remove('fa-moon');
            iconoModo.classList.add('fa-sun');
        } else {
            iconoModo.classList.remove('fa-sun');
            iconoModo.classList.add('fa-moon');
        }
    }
    if (localStorage.getItem('prisma_modo_oscuro') === 'true') {
        document.body.classList.add('dark-mode');
    }
    actualizarIconoModo();

    const btnModoOscuro = document.getElementById('btnModoOscuro');
    if (btnModoOscuro) {
        btnModoOscuro.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('prisma_modo_oscuro', document.body.classList.contains('dark-mode'));
            actualizarIconoModo();
        });
    }

});
