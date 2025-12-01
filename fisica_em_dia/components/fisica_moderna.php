<div class="materia-container">
    <div class="banner-materia" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
        <h1>🔬 FÍSICA MODERNA</h1>
        <p>Descubra os fundamentos da física quântica e relatividade</p>
    </div>

    <div class="recursos-rapidos">
        <h3>🎯 Recursos Rápidos</h3>
        <div class="recursos-buttons">
            <a href="#" data-page="materiais_escritos" class="btn-recurso">📚 Apostilas</a>
            <a href="#" data-page="videos" class="btn-recurso">🎥 Videoaulas</a>
            <a href="#" class="btn-recurso" onclick="alert('Em breve!'); return false;">✍️ Exercícios</a>
            <a href="#" class="btn-recurso" onclick="alert('Em breve!'); return false;">📊 Simulados</a>
        </div>
    </div>

    <h2 style="text-align: center; margin-bottom: 2rem; color: #1a1a1a;">📖 Conteúdos de Física Moderna</h2>

    <div class="topicos-grid">
        <div class="topico-card">
            <h3>☢️ Física Quântica</h3>
            <ul>
                <li>Radiação do Corpo Negro</li>
                <li>Hipótese de Planck</li>
                <li>Efeito Fotoelétrico</li>
                <li>Fótons e Dualidade Onda-Partícula</li>
                <li>Comprimento de Onda de De Broglie</li>
                <li>Princípio da Incerteza de Heisenberg</li>
                <li>Função de Onda</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>⚛️ Modelos Atômicos</h3>
            <ul>
                <li>Modelo de Thomson (Pudim de Passas)</li>
                <li>Modelo de Rutherford</li>
                <li>Modelo de Bohr</li>
                <li>Níveis de Energia</li>
                <li>Espectros Atômicos</li>
                <li>Saltos Quânticos</li>
                <li>Modelo Quântico Atual</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🚀 Relatividade Especial</h3>
            <ul>
                <li>Postulados de Einstein</li>
                <li>Relatividade da Simultaneidade</li>
                <li>Dilatação do Tempo</li>
                <li>Contração do Comprimento</li>
                <li>Equivalência Massa-Energia (E = mc²)</li>
                <li>Velocidade da Luz</li>
                <li>Paradoxo dos Gêmeos</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🌌 Relatividade Geral</h3>
            <ul>
                <li>Princípio da Equivalência</li>
                <li>Curvatura do Espaço-Tempo</li>
                <li>Gravidade como Geometria</li>
                <li>Buracos Negros</li>
                <li>Ondas Gravitacionais</li>
                <li>Cosmologia Moderna</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>☢️ Física Nuclear</h3>
            <ul>
                <li>Estrutura do Núcleo Atômico</li>
                <li>Força Nuclear Forte</li>
                <li>Radioatividade</li>
                <li>Decaimento Alfa, Beta e Gama</li>
                <li>Meia-Vida</li>
                <li>Fissão Nuclear</li>
                <li>Fusão Nuclear</li>
                <li>Energia Nuclear</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🌟 Partículas Elementares</h3>
            <ul>
                <li>Quarks e Léptons</li>
                <li>Bósons Mensageiros</li>
                <li>Modelo Padrão da Física de Partículas</li>
                <li>Antimatéria</li>
                <li>Aceleradores de Partículas</li>
                <li>Bóson de Higgs</li>
            </ul>
        </div>
    </div>

    <div class="formulas-importantes">
        <h4>📐 Fórmulas Importantes</h4>
        <div class="formula-item"><strong>Energia do Fóton:</strong> E = h × f</div>
        <div class="formula-item"><strong>Energia de Planck:</strong> E = h × c / λ</div>
        <div class="formula-item"><strong>Efeito Fotoelétrico:</strong> E<sub>cin</sub> = h × f - φ</div>
        <div class="formula-item"><strong>De Broglie:</strong> λ = h / p</div>
        <div class="formula-item"><strong>Equivalência Massa-Energia:</strong> E = m × c²</div>
        <div class="formula-item"><strong>Modelo de Bohr:</strong> E<sub>n</sub> = -13,6 / n²</div>
        <div class="formula-item"><strong>Dilatação Temporal:</strong> Δt' = Δt / √(1 - v²/c²)</div>
        <div class="formula-item"><strong>Contração do Comprimento:</strong> L' = L × √(1 - v²/c²)</div>
        <div class="formula-item"><strong>Decaimento Radioativo:</strong> N = N₀ × e<sup>-λt</sup></div>
        <div class="formula-item"><strong>Constante de Planck:</strong> h = 6,63 × 10<sup>-34</sup> J·s</div>
    </div>
</div>

<script>
    $('[data-page]').on('click', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        loadComponent(page);
    });
</script>