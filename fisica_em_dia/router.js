// router.js - Sistema de roteamento para Física em Dia
$(document).ready(function () {
    // Função para carregar componentes
    function loadComponent(component) {
        const content = $('#main-content');
        
        content.fadeOut(200, function() {
            content.load("components/" + component + ".php", function (response, status) {
                if (status === "success") {
                    content.fadeIn(200);
                    
                    // Atualiza a navegação ativa
                    $('.nav-link').removeClass('active');
                    $('[data-component="' + component + '"]').addClass('active');
                    
                    // Remove active de todos os cards de matéria
                    $('.subject-card').removeClass('active');
                    
                } else {
                    content.html('<div class="alert alert-danger">Página não encontrada.</div>');
                    content.fadeIn(200);
                }
            });
        });
    }

    // Torna a função global para ser usada em outros lugares
    window.loadComponent = loadComponent;

    // Carrega a página inicial (home)
    loadComponent('home');

    // Captura cliques nos itens do menu
    $(document).on('click', '.nav-link', function (e) {
        e.preventDefault();
        const component = $(this).data('component');
        if (component) {
            loadComponent(component);
        }
    });

    // Captura cliques nos cards de matérias (delegação de eventos)
    $(document).on('click', '.subject-card', function (e) {
        e.preventDefault();
        const materia = $(this).data('page');
        if (materia) {
            loadComponent(materia);
        }
    });

    // Captura cliques em links com data-page (para botões dentro de componentes)
    $(document).on('click', '[data-page]', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) {
            loadComponent(page);
        }
    });

    // Suporte a navegação por teclado nos cards
    $(document).on('keydown', '.subject-card', function (e) {
        if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            $(this).click();
        }
    });

    // Barra de pesquisa (delegação de eventos)
    $(document).on('input', '#search-bar', function() {
        const termo = $(this).val().toLowerCase();
        $('.subject-card').each(function() {
            const materia = $(this).find('.name').text().toLowerCase();
            $(this).toggle(materia.includes(termo));
        });
    });
});