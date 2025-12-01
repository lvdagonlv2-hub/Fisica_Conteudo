<div class="materiais-container">
    <h2 style="text-align: center; font-size: 2rem; margin-bottom: 2rem;">📚 Materiais Escritos</h2>
    
    <div class="filtro-section">
        <label for="filtro-materia"><strong>Filtrar por matéria:</strong></label>
        <select id="filtro-materia">
            <option value="todos">Todas as matérias</option>
            <option value="mecanica">Mecânica</option>
            <option value="termologia">Termologia</option>
            <option value="optica">Óptica</option>
            <option value="ondulatoria">Ondulatória</option>
            <option value="eletromagnetico">Eletromagnético</option>
            <option value="fisica-moderna">Física Moderna</option>
        </select>
    </div>

    <div class="material-card" data-materia="mecanica">
        <h3>Apostila Completa - Cinemática</h3>
        <div class="material-tags">
            <span class="tag">Mecânica</span>
            <span class="tag">PDF</span>
            <span class="tag">30 páginas</span>
        </div>
        <p>Material completo sobre cinemática, incluindo MRU, MRUV, lançamento horizontal e oblíquo. Contém teoria, exemplos resolvidos e exercícios propostos.</p>
        <a href="#" class="btn-download" onclick="alert('Download será implementado em breve!'); return false;">📥 Baixar PDF</a>
    </div>

    <div class="material-card" data-materia="mecanica">
        <h3>Resumo - Leis de Newton</h3>
        <div class="material-tags">
            <span class="tag">Mecânica</span>
            <span class="tag">PDF</span>
            <span class="tag">12 páginas</span>
        </div>
        <p>Resumo objetivo das três leis de Newton com aplicações práticas e questões do ENEM comentadas.</p>
        <a href="#" class="btn-download" onclick="alert('Download será implementado em breve!'); return false;">📥 Baixar PDF</a>
    </div>

    <div class="material-card" data-materia="termologia">
        <h3>Guia de Estudo - Termodinâmica</h3>
        <div class="material-tags">
            <span class="tag">Termologia</span>
            <span class="tag">PDF</span>
            <span class="tag">25 páginas</span>
        </div>
        <p>Estudo completo sobre as leis da termodinâmica, máquinas térmicas e ciclos termodinâmicos com foco no ENEM.</p>
        <a href="#" class="btn-download" onclick="alert('Download será implementado em breve!'); return false;">📥 Baixar PDF</a>
    </div>

    <div class="material-card" data-materia="optica">
        <h3>Apostila - Óptica Geométrica</h3>
        <div class="material-tags">
            <span class="tag">Óptica</span>
            <span class="tag">PDF</span>
            <span class="tag">20 páginas</span>
        </div>
        <p>Reflexão, refração, lentes e espelhos. Material didático com ilustrações e exercícios resolvidos.</p>
        <a href="#" class="btn-download" onclick="alert('Download será implementado em breve!'); return false;">📥 Baixar PDF</a>
    </div>

    <div class="material-card" data-materia="ondulatoria">
        <h3>Resumo - Ondas e Som</h3>
        <div class="material-tags">
            <span class="tag">Ondulatória</span>
            <span class="tag">PDF</span>
            <span class="tag">15 páginas</span>
        </div>
        <p>Características das ondas, interferência, difração, efeito Doppler e ondas sonoras.</p>
        <a href="#" class="btn-download" onclick="alert('Download será implementado em breve!'); return false;">📥 Baixar PDF</a>
    </div>

    <div class="material-card" data-materia="eletromagnetico">
        <h3>Guia Completo - Eletrostática</h3>
        <div class="material-tags">
            <span class="tag">Eletromagnético</span>
            <span class="tag">PDF</span>
            <span class="tag">35 páginas</span>
        </div>
        <p>Lei de Coulomb, campo elétrico, potencial elétrico e capacitores. Material aprofundado com questões de vestibulares.</p>
        <a href="#" class="btn-download" onclick="alert('Download será implementado em breve!'); return false;">📥 Baixar PDF</a>
    </div>

    <div class="material-card" data-materia="fisica-moderna">
        <h3>Apostila - Física Quântica</h3>
        <div class="material-tags">
            <span class="tag">Física Moderna</span>
            <span class="tag">PDF</span>
            <span class="tag">22 páginas</span>
        </div>
        <p>Introdução à física quântica, efeito fotoelétrico, dualidade onda-partícula e modelo atômico de Bohr.</p>
        <a href="#" class="btn-download" onclick="alert('Download será implementado em breve!'); return false;">📥 Baixar PDF</a>
    </div>
</div>

<style>
.materiais-container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1rem;
}

.material-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.material-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 12px rgba(0,0,0,0.2);
}

.material-card h3 {
    color: #1a1a1a;
    margin-bottom: 0.5rem;
    font-size: 1.5rem;
}

.material-card p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.material-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.tag {
    background: #1a1a1a;
    color: white;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
}

.btn-download {
    background: #1c1c1c;
    color: white;
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    transition: 0.3s;
    text-decoration: none;
    display: inline-block;
}

.btn-download:hover {
    background: #f1c40f;
    color: #000;
}

.filtro-section {
    background: white;
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 2rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.filtro-section select {
    padding: 0.8rem;
    border-radius: 6px;
    border: 1px solid #bbb;
    font-size: 1rem;
    cursor: pointer;
    min-width: 200px;
}
</style>

<script>
    document.getElementById('filtro-materia').addEventListener('change', function() {
        const filtro = this.value;
        const cards = document.querySelectorAll('.material-card');
        
        cards.forEach(card => {
            if (filtro === 'todos' || card.dataset.materia === filtro) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>