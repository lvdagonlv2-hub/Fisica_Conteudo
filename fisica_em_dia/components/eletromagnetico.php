<div class="materia-container">
    <div class="banner-materia" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
        <h1>⚡ ELETROMAGNETISMO</h1>
        <p>Explore os fenômenos elétricos e magnéticos</p>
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

    <h2 style="text-align: center; margin-bottom: 2rem; color: #1a1a1a;">📖 Conteúdos de Eletromagnetismo</h2>

    <div class="topicos-grid">
        <div class="topico-card">
            <h3>⚡ Eletrostática</h3>
            <ul>
                <li>Carga Elétrica</li>
                <li>Processos de Eletrização</li>
                <li>Condutores e Isolantes</li>
                <li>Lei de Coulomb</li>
                <li>Campo Elétrico</li>
                <li>Linhas de Força</li>
                <li>Potencial Elétrico</li>
                <li>Trabalho e Energia Elétrica</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔋 Capacitores</h3>
            <ul>
                <li>Conceito de Capacitor</li>
                <li>Capacitância</li>
                <li>Energia Armazenada</li>
                <li>Associação de Capacitores (Série e Paralelo)</li>
                <li>Dielétricos</li>
                <li>Aplicações Práticas</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔌 Eletrodinâmica</h3>
            <ul>
                <li>Corrente Elétrica</li>
                <li>Diferença de Potencial (Tensão)</li>
                <li>Resistência Elétrica</li>
                <li>Primeira Lei de Ohm</li>
                <li>Segunda Lei de Ohm (Resistividade)</li>
                <li>Potência Elétrica</li>
                <li>Efeito Joule</li>
                <li>Energia Elétrica e Consumo</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔗 Circuitos Elétricos</h3>
            <ul>
                <li>Associação de Resistores em Série</li>
                <li>Associação de Resistores em Paralelo</li>
                <li>Associação Mista</li>
                <li>Curto-Circuito</li>
                <li>Geradores Elétricos</li>
                <li>Receptores Elétricos</li>
                <li>Leis de Kirchhoff</li>
                <li>Ponte de Wheatstone</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🧲 Magnetismo</h3>
            <ul>
                <li>Ímãs e Propriedades Magnéticas</li>
                <li>Campo Magnético</li>
                <li>Linhas de Indução Magnética</li>
                <li>Campo Magnético Terrestre</li>
                <li>Campo de Fio Retilíneo</li>
                <li>Campo de Espira Circular</li>
                <li>Campo de Solenoide</li>
                <li>Força Magnética sobre Cargas</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>⚡ Eletromagnetismo</h3>
            <ul>
                <li>Lei de Ampère</li>
                <li>Força Magnética sobre Corrente</li>
                <li>Lei de Faraday-Neumann</li>
                <li>Indução Eletromagnética</li>
                <li>Lei de Lenz</li>
                <li>Transformadores</li>
                <li>Motores Elétricos</li>
                <li>Ondas Eletromagnéticas</li>
            </ul>
        </div>
    </div>

    <div class="formulas-importantes">
        <h4>📐 Fórmulas Importantes</h4>
        <div class="formula-item"><strong>Lei de Coulomb:</strong> F = k × (|q₁ × q₂|) / d²</div>
        <div class="formula-item"><strong>Campo Elétrico:</strong> E = F / q</div>
        <div class="formula-item"><strong>Potencial Elétrico:</strong> V = k × q / d</div>
        <div class="formula-item"><strong>Capacitância:</strong> C = Q / V</div>
        <div class="formula-item"><strong>Corrente Elétrica:</strong> i = Q / Δt</div>
        <div class="formula-item"><strong>Lei de Ohm:</strong> V = R × i</div>
        <div class="formula-item"><strong>Potência Elétrica:</strong> P = V × i = R × i²</div>
        <div class="formula-item"><strong>Resistores em Série:</strong> R<sub>eq</sub> = R₁ + R₂ + R₃ + ...</div>
        <div class="formula-item"><strong>Resistores em Paralelo:</strong> 1/R<sub>eq</sub> = 1/R₁ + 1/R₂ + ...</div>
        <div class="formula-item"><strong>Força Magnética:</strong> F = |q| × v × B × sen(θ)</div>
        <div class="formula-item"><strong>Lei de Faraday:</strong> ε = -dΦ/dt</div>
        <div class="formula-item"><strong>Energia no Capacitor:</strong> E = (C × V²) / 2</div>
    </div>
</div>

<script>
    $('[data-page]').on('click', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        loadComponent(page);
    });
</script>