<div class="materia-container">
    <div class="banner-materia" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h1>⚙️ MECÂNICA</h1>
        <p>Estude o movimento dos corpos e as forças que atuam sobre eles</p>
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

    <h2 style="text-align: center; margin-bottom: 2rem; color: #1a1a1a;">📖 Conteúdos de Mecânica</h2>

    <div class="topicos-grid">
        <div class="topico-card">
            <h3>🚗 Cinemática</h3>
            <ul>
                <li>Movimento Retilíneo Uniforme (MRU)</li>
                <li>Movimento Retilíneo Uniformemente Variado (MRUV)</li>
                <li>Queda Livre</li>
                <li>Lançamento Horizontal</li>
                <li>Lançamento Oblíquo</li>
                <li>Movimento Circular</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>💪 Dinâmica</h3>
            <ul>
                <li>Primeira Lei de Newton (Inércia)</li>
                <li>Segunda Lei de Newton (F = m.a)</li>
                <li>Terceira Lei de Newton (Ação e Reação)</li>
                <li>Força de Atrito</li>
                <li>Força Normal</li>
                <li>Plano Inclinado</li>
                <li>Força Centrípeta</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>⚡ Energia e Trabalho</h3>
            <ul>
                <li>Trabalho de uma Força</li>
                <li>Potência Mecânica</li>
                <li>Energia Cinética</li>
                <li>Energia Potencial Gravitacional</li>
                <li>Energia Potencial Elástica</li>
                <li>Conservação de Energia</li>
                <li>Rendimento</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🎱 Impulso e Quantidade de Movimento</h3>
            <ul>
                <li>Quantidade de Movimento (Q = m.v)</li>
                <li>Impulso de uma Força</li>
                <li>Teorema do Impulso</li>
                <li>Conservação da Quantidade de Movimento</li>
                <li>Colisões Elásticas</li>
                <li>Colisões Inelásticas</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔄 Estática</h3>
            <ul>
                <li>Equilíbrio de um Ponto Material</li>
                <li>Momento de uma Força (Torque)</li>
                <li>Equilíbrio de Corpo Rígido</li>
                <li>Centro de Massa</li>
                <li>Alavancas</li>
                <li>Roldanas</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>💧 Hidrostática</h3>
            <ul>
                <li>Densidade</li>
                <li>Pressão</li>
                <li>Teorema de Stevin</li>
                <li>Princípio de Pascal</li>
                <li>Empuxo (Princípio de Arquimedes)</li>
                <li>Vasos Comunicantes</li>
            </ul>
        </div>
    </div>

    <div class="formulas-importantes">
        <h4>📐 Fórmulas Importantes</h4>
        <div class="formula-item"><strong>Velocidade Média:</strong> v = Δs / Δt</div>
        <div class="formula-item"><strong>Aceleração:</strong> a = Δv / Δt</div>
        <div class="formula-item"><strong>Equação de Torricelli:</strong> v² = v₀² + 2aΔs</div>
        <div class="formula-item"><strong>Segunda Lei de Newton:</strong> F = m × a</div>
        <div class="formula-item"><strong>Trabalho:</strong> τ = F × d × cos(θ)</div>
        <div class="formula-item"><strong>Energia Cinética:</strong> Ec = (m × v²) / 2</div>
        <div class="formula-item"><strong>Energia Potencial Gravitacional:</strong> Epg = m × g × h</div>
        <div class="formula-item"><strong>Quantidade de Movimento:</strong> Q = m × v</div>
        <div class="formula-item"><strong>Empuxo:</strong> E = ρ × V × g</div>
    </div>
</div>

<script>
    // Adiciona eventos aos links de recursos
    $('[data-page]').on('click', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        loadComponent(page);
    });
</script>