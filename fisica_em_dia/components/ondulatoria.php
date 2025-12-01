<div class="materia-container">
    <div class="banner-materia" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
        <h1>🌊 ONDULATÓRIA</h1>
        <p>Compreenda o comportamento das ondas e suas propriedades</p>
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

    <h2 style="text-align: center; margin-bottom: 2rem; color: #1a1a1a;">📖 Conteúdos de Ondulatória</h2>

    <div class="topicos-grid">
        <div class="topico-card">
            <h3>🌊 Movimento Ondulatório</h3>
            <ul>
                <li>Conceito de Onda</li>
                <li>Tipos de Ondas (Mecânicas e Eletromagnéticas)</li>
                <li>Ondas Transversais e Longitudinais</li>
                <li>Elementos de uma Onda</li>
                <li>Amplitude, Comprimento de Onda</li>
                <li>Período e Frequência</li>
                <li>Velocidade de Propagação</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>📊 Características das Ondas</h3>
            <ul>
                <li>Equação Fundamental: v = λf</li>
                <li>Fase de uma Onda</li>
                <li>Número de Onda</li>
                <li>Função Horária da Onda</li>
                <li>Energia de uma Onda</li>
                <li>Intensidade Sonora</li>
                <li>Nível Sonoro (Decibéis)</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🔄 Fenômenos Ondulatórios</h3>
            <ul>
                <li>Reflexão de Ondas</li>
                <li>Refração de Ondas</li>
                <li>Difração</li>
                <li>Interferência (Construtiva e Destrutiva)</li>
                <li>Polarização</li>
                <li>Ressonância</li>
                <li>Princípio de Huygens</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🎵 Acústica</h3>
            <ul>
                <li>Natureza do Som</li>
                <li>Velocidade do Som</li>
                <li>Qualidades Fisiológicas do Som</li>
                <li>Altura (Frequência)</li>
                <li>Intensidade (Volume)</li>
                <li>Timbre</li>
                <li>Eco e Reverberação</li>
                <li>Isolamento Acústico</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🎸 Ondas Sonoras</h3>
            <ul>
                <li>Ondas Estacionárias</li>
                <li>Harmônicos e Frequências Naturais</li>
                <li>Cordas Vibrantes</li>
                <li>Tubos Sonoros (Abertos e Fechados)</li>
                <li>Batimento</li>
                <li>Ressonância Sonora</li>
            </ul>
        </div>

        <div class="topico-card">
            <h3>🚗 Efeito Doppler</h3>
            <ul>
                <li>Conceito do Efeito Doppler</li>
                <li>Fonte em Movimento</li>
                <li>Observador em Movimento</li>
                <li>Ambos em Movimento</li>
                <li>Equação do Efeito Doppler</li>
                <li>Aplicações Práticas</li>
                <li>Ondas de Choque (Sonic Boom)</li>
            </ul>
        </div>
    </div>

    <div class="formulas-importantes">
        <h4>📐 Fórmulas Importantes</h4>
        <div class="formula-item"><strong>Equação Fundamental:</strong> v = λ × f</div>
        <div class="formula-item"><strong>Relação Período-Frequência:</strong> f = 1/T</div>
        <div class="formula-item"><strong>Velocidade no Ar:</strong> v ≈ 340 m/s (20°C)</div>
        <div class="formula-item"><strong>Cordas Vibrantes:</strong> f<sub>n</sub> = n × (v/2L)</div>
        <div class="formula-item"><strong>Tubos Abertos:</strong> f<sub>n</sub> = n × (v/2L)</div>
        <div class="formula-item"><strong>Tubos Fechados:</strong> f<sub>n</sub> = n × (v/4L)</div>
        <div class="formula-item"><strong>Efeito Doppler:</strong> f' = f × (v ± v<sub>obs</sub>) / (v ∓ v<sub>fonte</sub>)</div>
        <div class="formula-item"><strong>Intensidade Sonora:</strong> I = P / A</div>
        <div class="formula-item"><strong>Nível Sonoro:</strong> β = 10 × log(I/I₀)</div>
    </div>
</div>

<script>
    $('[data-page]').on('click', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        loadComponent(page);
    });
</script>