<div class="materia-container">
    <div class="banner-materia" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
        <h1>🌡️ TERMOLOGIA</h1>
        <p>Explore o estudo do calor e da temperatura</p>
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

    <h2 style="text-align: center; margin-bottom: 2rem; color: #1a1a1a;">📖 Conteúdos de Termologia</h2>

    <div class="topicos-grid">
        <div class="topico-card">
            <h3>🌡️ Termometria</h3>
            <ul>
                <li>Temperatura e Calor</li>
                <li>Escalas Termométricas (Celsius, Fahrenheit, Kelvin)</li>
                <li>Conversão entre Escalas</li>
                <li>Dilatação Térmica Linear</li>
                <li>Dilatação Térmica Superficial</li>
                <li>Dilatação Térmica Volumétrica</li>
                <li>Dilatação de Líquidos</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔥 Calorimetria</h3>
            <ul>
                <li>Calor Sensível</li>
                <li>Calor Latente</li>
                <li>Capacidade Térmica</li>
                <li>Calor Específico</li>
                <li>Equação Fundamental da Calorimetria</li>
                <li>Trocas de Calor</li>
                <li>Mudanças de Estado Físico</li>
                <li>Curva de Aquecimento</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔄 Propagação de Calor</h3>
            <ul>
                <li>Condução Térmica</li>
                <li>Convecção Térmica</li>
                <li>Irradiação Térmica</li>
                <li>Lei de Fourier</li>
                <li>Isolantes e Condutores Térmicos</li>
                <li>Aplicações no Cotidiano</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>⚙️ Termodinâmica</h3>
            <ul>
                <li>Lei Zero da Termodinâmica</li>
                <li>Primeira Lei da Termodinâmica</li>
                <li>Segunda Lei da Termodinâmica</li>
                <li>Trabalho em Transformações Gasosas</li>
                <li>Energia Interna</li>
                <li>Entropia</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>💨 Gases Ideais</h3>
            <ul>
                <li>Equação de Clapeyron (PV = nRT)</li>
                <li>Transformação Isotérmica</li>
                <li>Transformação Isobárica</li>
                <li>Transformação Isocórica (Isovolumétrica)</li>
                <li>Transformação Adiabática</li>
                <li>Teoria Cinética dos Gases</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🏭 Máquinas Térmicas</h3>
            <ul>
                <li>Ciclo de Carnot</li>
                <li>Rendimento de Máquinas Térmicas</li>
                <li>Refrigeradores e Bombas de Calor</li>
                <li>Motores a Combustão</li>
                <li>Eficiência Energética</li>
            </ul>
        </div>
    </div>

    <div class="formulas-importantes">
        <h4>📐 Fórmulas Importantes</h4>
        <div class="formula-item"><strong>Conversão Celsius-Fahrenheit:</strong> F = (9C/5) + 32</div>
        <div class="formula-item"><strong>Conversão Celsius-Kelvin:</strong> K = C + 273</div>
        <div class="formula-item"><strong>Dilatação Linear:</strong> ΔL = L₀ × α × Δθ</div>
        <div class="formula-item"><strong>Calor Sensível:</strong> Q = m × c × Δθ</div>
        <div class="formula-item"><strong>Calor Latente:</strong> Q = m × L</div>
        <div class="formula-item"><strong>Equação de Clapeyron:</strong> PV = nRT</div>
        <div class="formula-item"><strong>1ª Lei da Termodinâmica:</strong> ΔU = Q - τ</div>
        <div class="formula-item"><strong>Rendimento:</strong> η = τ / Q<sub>quente</sub></div>
        <div class="formula-item"><strong>Trabalho (gás):</strong> τ = P × ΔV</div>
    </div>
</div>

<script>
    $('[data-page]').on('click', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        loadComponent(page);
    });
</script>