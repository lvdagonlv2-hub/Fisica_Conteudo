<div class="materia-container">
    <div class="banner-materia" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
        <h1>👁️ ÓPTICA</h1>
        <p>Descubra os fenômenos relacionados à luz e à visão</p>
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

    <h2 style="text-align: center; margin-bottom: 2rem; color: #1a1a1a;">📖 Conteúdos de Óptica</h2>

    <div class="topicos-grid">
        <div class="topico-card">
            <h3>💡 Óptica Geométrica</h3>
            <ul>
                <li>Princípios da Óptica Geométrica</li>
                <li>Propagação Retilínea da Luz</li>
                <li>Independência dos Raios de Luz</li>
                <li>Reversibilidade da Luz</li>
                <li>Sombra e Penumbra</li>
                <li>Eclipses</li>
                <li>Câmara Escura</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🪞 Reflexão da Luz</h3>
            <ul>
                <li>Leis da Reflexão</li>
                <li>Reflexão Regular e Difusa</li>
                <li>Espelhos Planos</li>
                <li>Formação de Imagens em Espelhos Planos</li>
                <li>Campo Visual</li>
                <li>Associação de Espelhos Planos</li>
                <li>Translação e Rotação de Espelhos</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔮 Espelhos Esféricos</h3>
            <ul>
                <li>Espelhos Côncavos e Convexos</li>
                <li>Elementos dos Espelhos Esféricos</li>
                <li>Raios Notáveis</li>
                <li>Equação de Gauss</li>
                <li>Aumento Linear Transversal</li>
                <li>Construção Geométrica de Imagens</li>
                <li>Aplicações Práticas</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>💎 Refração da Luz</h3>
            <ul>
                <li>Leis da Refração</li>
                <li>Lei de Snell-Descartes</li>
                <li>Índice de Refração</li>
                <li>Ângulo Limite</li>
                <li>Reflexão Total</li>
                <li>Dioptro Plano</li>
                <li>Lâmina de Faces Paralelas</li>
                <li>Prismas</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔍 Lentes Esféricas</h3>
            <ul>
                <li>Lentes Convergentes e Divergentes</li>
                <li>Elementos das Lentes</li>
                <li>Comportamento Óptico</li>
                <li>Raios Notáveis</li>
                <li>Equação de Gauss para Lentes</li>
                <li>Vergência (Grau) de uma Lente</li>
                <li>Construção de Imagens</li>
                <li>Instrumentos Ópticos</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🌈 Óptica Física</h3>
            <ul>
                <li>Natureza Ondulatória da Luz</li>
                <li>Dispersão da Luz</li>
                <li>Interferência Luminosa</li>
                <li>Difração da Luz</li>
                <li>Polarização da Luz</li>
                <li>Cores dos Objetos</li>
                <li>Espectro Eletromagnético</li>
            </ul>
        </div>
    </div>

    <div class="formulas-importantes">
        <h4>📐 Fórmulas Importantes</h4>
        <div class="formula-item"><strong>Lei de Snell:</strong> n₁ × sen(θ₁) = n₂ × sen(θ₂)</div>
        <div class="formula-item"><strong>Equação de Gauss (Espelhos):</strong> 1/f = 1/p + 1/p'</div>
        <div class="formula-item"><strong>Aumento Linear:</strong> A = -p'/p = i/o</div>
        <div class="formula-item"><strong>Distância Focal (Espelho):</strong> f = R/2</div>
        <div class="formula-item"><strong>Equação de Gauss (Lentes):</strong> 1/f = 1/p + 1/p'</div>
        <div class="formula-item"><strong>Vergência:</strong> V = 1/f (em dioptrias)</div>
        <div class="formula-item"><strong>Índice de Refração:</strong> n = c/v</div>
        <div class="formula-item"><strong>Ângulo Limite:</strong> sen(L) = n₂/n₁</div>
    </div>
</div>

<script>
    $('[data-page]').on('click', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        loadComponent(page);
    });
</script>