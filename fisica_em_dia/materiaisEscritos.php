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
            <option value="fisica_moderna">Física Moderna</option>
        </select>
    </div>

    <div id="materiais-lista">
        <div class="loading">
            <p>Carregando materiais...</p>
        </div>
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

.material-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 1rem;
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

.tag.tipo {
    background: #667eea;
}

.tag.materia {
    background: #f093fb;
}

.material-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid #eee;
}

.professor-info {
    font-size: 0.9rem;
    color: #666;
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

.btn-download:disabled {
    background: #ccc;
    cursor: not-allowed;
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

.loading {
    text-align: center;
    padding: 3rem;
    color: #666;
}

.no-materials {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 10px;
    color: #666;
}

.no-materials p {
    font-size: 1.2rem;
    margin-bottom: 1rem;
}
</style>

<script>
let materiaisData = [];

// Função para converter nomes das matérias
function getNomeMateria(materia) {
    const nomes = {
        'mecanica': 'Mecânica',
        'termologia': 'Termologia',
        'optica': 'Óptica',
        'ondulatoria': 'Ondulatória',
        'eletromagnetico': 'Eletromagnético',
        'fisica_moderna': 'Física Moderna'
    };
    return nomes[materia] || materia;
}

// Função para converter tipos
function getNomeTipo(tipo) {
    const nomes = {
        'apostila': 'Apostila',
        'resumo': 'Resumo',
        'guia': 'Guia'
    };
    return nomes[tipo] || tipo;
}

// Carregar materiais do banco
function carregarMateriais() {
    fetch('backend/listarMateriais.php')
        .then(response => response.json())
        .then(data => {
            materiaisData = data;
            exibirMateriais(data);
        })
        .catch(error => {
            console.error('Erro ao carregar materiais:', error);
            document.getElementById('materiais-lista').innerHTML = `
                <div class="no-materials">
                    <p>Erro ao carregar materiais.</p>
                    <p>Verifique se o banco de dados está configurado corretamente.</p>
                </div>
            `;
        });
}

// Exibir materiais na tela
function exibirMateriais(materiais) {
    const container = document.getElementById('materiais-lista');
    
    if (materiais.length === 0) {
        container.innerHTML = `
            <div class="no-materials">
                <p>📚 Nenhum material encontrado.</p>
                <p>Em breve novos conteúdos serão adicionados!</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = materiais.map(material => `
        <div class="material-card" data-materia="${material.materia}">
            <div class="material-header">
                <div>
                    <h3>${material.titulo}</h3>
                    <div class="material-tags">
                        <span class="tag tipo">${getNomeTipo(material.tipo)}</span>
                        <span class="tag materia">${getNomeMateria(material.materia)}</span>
                        ${material.num_paginas ? `<span class="tag">${material.num_paginas} páginas</span>` : ''}
                    </div>
                </div>
            </div>
            
            <p>${material.descricao}</p>
            
            <div class="material-footer">
                <div class="professor-info">
                    👨‍🏫 Prof. ${material.professor_nome}
                    <br>
                    📅 ${new Date(material.data_upload).toLocaleDateString('pt-BR')}
                </div>
                ${material.arquivo_url && material.arquivo_url !== '#' 
                    ? `<a href="${material.arquivo_url}" target="_blank" class="btn-download">📥 Baixar PDF</a>`
                    : `<button class="btn-download" disabled>Em breve</button>`
                }
            </div>
        </div>
    `).join('');
}

// Filtro por matéria
document.getElementById('filtro-materia').addEventListener('change', function() {
    const filtro = this.value;
    
    if (filtro === 'todos') {
        exibirMateriais(materiaisData);
    } else {
        const filtrados = materiaisData.filter(m => m.materia === filtro);
        exibirMateriais(filtrados);
    }
});

// Carregar materiais ao iniciar
carregarMateriais();
</script>