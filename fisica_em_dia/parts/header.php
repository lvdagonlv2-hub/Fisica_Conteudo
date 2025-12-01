<header role="banner">
    <div class="header-container">
        <!-- Botão Sair - Esquerda -->
        <div class="header-left">
            <form method="POST" action="backend/logout.php" style="margin: 0;">
                <button type="submit" class="btn-sair">🚪 Sair</button>
            </form>
        </div>

        <!-- Logo Central -->
        <div class="header-center">
            <h1 class="logo-com-titulo">
                <img src="imagens/atomo.webp" alt="Ícone de átomo" class="icone-logo" onerror="this.style.display='none'">
                Física em Dia
                <img src="imagens/einsten.webp" alt="Ícone de einstein" class="icone-logo" onerror="this.style.display='none'">
            </h1>
        </div>

        <!-- Informações do Usuário - Direita -->
        <div class="header-right">
            <div class="user-info">
                <span class="user-greeting">Olá, <strong><?php echo $nome; ?></strong></span>
                <span class="user-type">(<?php echo ucfirst($tipo); ?>)</span>
            </div>
        </div>
    </div>

    <!-- Barra de pesquisa - Abaixo do header principal -->
    <div class="search-bar-container">
        <div class="search-wrapper">
            <input 
                type="text" 
                id="search-bar" 
                placeholder="🔍 Pesquisar matéria..." 
                aria-label="Pesquisar matéria de física"
            />
        </div>
    </div>
</header>

<style>
/* Header Container */
header {
    background-color: #1a1a1a;
    color: white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.6);
    position: relative;
}

.header-container {
    display: grid;
    grid-template-columns: 200px 1fr 200px;
    align-items: center;
    padding: 1rem 2rem;
    gap: 1rem;
}

/* Esquerda - Botão Sair */
.header-left {
    justify-self: start;
}

.btn-sair {
    background: #e74c3c;
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.btn-sair:hover {
    background: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}

/* Centro - Logo */
.header-center {
    justify-self: center;
}

.logo-com-titulo {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Arial Black', Arial, sans-serif;
    font-size: 1.8rem;
    letter-spacing: 0.12em;
    margin: 0;
}

.icone-logo {
    width: 25px;
    height: 25px;
    filter: brightness(0) saturate(100%) invert(87%) sepia(0%) saturate(8%) hue-rotate(25deg) brightness(91%) contrast(89%);
}

/* Direita - Info do Usuário */
.header-right {
    justify-self: end;
}

.user-info {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 0.2rem;
}

.user-greeting {
    font-size: 0.95rem;
    color: #fff;
}

.user-greeting strong {
    color: #f1c40f;
}

.user-type {
    font-size: 0.8rem;
    color: #bbb;
    background: rgba(255,255,255,0.1);
    padding: 0.2rem 0.6rem;
    border-radius: 12px;
}

/* Barra de Pesquisa */
.search-bar-container {
    background: rgba(0,0,0,0.2);
    padding: 0.8rem 2rem;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.search-wrapper {
    max-width: 600px;
    margin: 0 auto;
    position: relative;
}

#search-bar {
    width: 100%;
    padding: 0.8rem 1.2rem;
    border: 2px solid #666;
    border-radius: 25px;
    font-size: 0.95rem;
    background: #fff;
    color: #000;
    transition: all 0.3s;
}

#search-bar:focus {
    outline: none;
    border-color: #f1c40f;
    box-shadow: 0 0 10px rgba(241,196,15,0.5);
    background: #fff;
}

#search-bar::placeholder {
    color: #999;
}

/* Responsivo */
@media (max-width: 768px) {
    .header-container {
        grid-template-columns: 1fr;
        grid-template-rows: auto auto auto;
        padding: 1rem;
        text-align: center;
    }
    
    .header-left,
    .header-center,
    .header-right {
        justify-self: center;
    }
    
    .user-info {
        align-items: center;
    }
    
    .logo-com-titulo {
        font-size: 1.5rem;
    }
    
    .search-bar-container {
        padding: 0.8rem 1rem;
    }
}

@media (max-width: 480px) {
    .logo-com-titulo {
        font-size: 1.2rem;
    }
    
    .btn-sair {
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
    }
}
</style>