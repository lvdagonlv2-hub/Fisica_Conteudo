<nav role="navigation" aria-label="Menu principal">
    <a href="#" data-component="home" class="nav-link active" tabindex="0">
        <img src="imagens/casa.webp" alt="Ícone de casa" class="icone-logo" onerror="this.style.display='none'">
        INÍCIO
    </a>
    <a href="#" data-component="materiais_escritos" class="nav-link" tabindex="0">
        <img src="imagens/documento.webp" alt="Ícone doc" class="icone-logo" onerror="this.style.display='none'">
        MATERIAIS ESCRITOS
    </a>
    <a href="#" data-component="videos" class="nav-link" tabindex="0">
        <img src="imagens/vid.webp" alt="icone vid" class="icone-logo" onerror="this.style.display='none'">
        VÍDEOS
    </a>
    
    <?php if(isset($tipo) && $tipo == 'professor'): ?>
    <a href="#" data-component="adicionar_conteudo" class="nav-link nav-link-professor" tabindex="0">
        <img src="imagens/adicionar.webp" alt="Adicionar" class="icone-logo" onerror="this.style.display='none'">
        ➕ ADICIONAR CONTEÚDO
    </a>
    <?php endif; ?>
    
    <a href="#" data-component="central_ajuda" class="nav-link" tabindex="0">
        <img src="imagens/ajuda.webp" alt="Ícone de ajuda" class="icone-logo" onerror="this.style.display='none'">
        CENTRAL AJUDA
    </a>
</nav>

<style>
.nav-link-professor {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    font-weight: 700;
}

.nav-link-professor:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}
</style>