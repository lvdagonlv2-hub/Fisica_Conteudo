<div class="adicionar-conteudo-container">
    <div class="banner-professor">
        <h1>➕ ADICIONAR CONTEÚDO</h1>
        <p>Publique materiais e vídeos para ajudar os alunos</p>
    </div>

    <div class="tabs-container">
        <div class="tabs">
            <button class="tab-btn active" data-tab="material">📚 Material Escrito</button>
            <button class="tab-btn" data-tab="video">🎥 Vídeo</button>
        </div>

        <!-- Formulário de Material Escrito -->
        <div class="tab-content active" id="material-tab">
            <form id="formMaterial" class="form-conteudo">
                <h3>Cadastrar Material Escrito</h3>
                
                <div class="form-group">
                    <label for="titulo-material">Título do Material *</label>
                    <input type="text" id="titulo-material" name="titulo" required placeholder="Ex: Apostila Completa - Cinemática">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tipo-material">Tipo *</label>
                        <select id="tipo-material" name="tipo" required>
                            <option value="">Selecione...</option>
                            <option value="apostila">Apostila</option>
                            <option value="resumo">Resumo</option>
                            <option value="guia">Guia de Estudos</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="materia-material">Matéria *</label>
                        <select id="materia-material" name="materia" required>
                            <option value="">Selecione...</option>
                            <option value="mecanica">Mecânica</option>
                            <option value="termologia">Termologia</option>
                            <option value="optica">Óptica</option>
                            <option value="ondulatoria">Ondulatória</option>
                            <option value="eletromagnetico">Eletromagnético</option>
                            <option value="fisica_moderna">Física Moderna</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="num-paginas">Número de Páginas</label>
                        <input type="number" id="num-paginas" name="num_paginas" min="1" placeholder="Ex: 30">
                    </div>
                </div>

                <div class="form-group">
                    <label for="descricao-material">Descrição *</label>
                    <textarea id="descricao-material" name="descricao" required placeholder="Descreva o conteúdo do material..."></textarea>
                </div>

                <div class="form-group">
                    <label for="url-material">URL do Arquivo (Google Drive, Dropbox, etc.)</label>
                    <input type="url" id="url-material" name="arquivo_url" placeholder="https://...">
                    <small>Deixe em branco se ainda não tiver o link</small>
                </div>

                <button type="submit" class="btn-submit">📤 Publicar Material</button>
                <p id="mensagem-material" class="mensagem"></p>
            </form>
        </div>

        <!-- Formulário de Vídeo -->
        <div class="tab-content" id="video-tab">
            <form id="formVideo" class="form-conteudo">
                <h3>Cadastrar Vídeo</h3>
                
                <div class="form-group">
                    <label for="titulo-video">Título do Vídeo *</label>
                    <input type="text" id="titulo-video" name="titulo" required placeholder="Ex: Cinemática - Movimento Uniforme">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="categoria-video">Categoria *</label>
                        <select id="categoria-video" name="categoria" required>
                            <option value="">Selecione...</option>
                            <option value="mecanica">Mecânica</option>
                            <option value="termologia">Termologia</option>
                            <option value="optica">Óptica</option>
                            <option value="ondulatoria">Ondulatória</option>
                            <option value="eletromagnetico">Eletromagnético</option>
                            <option value="fisica_moderna">Física Moderna</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="duracao-video">Duração</label>
                        <input type="text" id="duracao-video" name="duracao" placeholder="Ex: 25:30">
                    </div>
                </div>

                <div class="form-group">
                    <label for="descricao-video">Descrição *</label>
                    <textarea id="descricao-video" name="descricao" required placeholder="Descreva o conteúdo do vídeo..."></textarea>
                </div>

                <div class="form-group">
                    <label for="url-video">URL do Vídeo (YouTube, Vimeo, etc.) *</label>
                    <input type="url" id="url-video" name="url_video" required placeholder="https://youtube.com/...">
                </div>

                <button type="submit" class="btn-submit">📤 Publicar Vídeo</button>
                <p id="mensagem-video" class="mensagem"></p>
            </form>
        </div>
    </div>

    <!-- Meus Conteúdos -->
    <div class="meus-conteudos">
        <h3>📋 Meus Conteúdos Publicados</h3>
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-info">
                    <span class="stat-number" id="total-materiais">0</span>
                    <span class="stat-label">Materiais</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎥</div>
                <div class="stat-info">
                    <span class="stat-number" id="total-videos">0</span>
                    <span class="stat-label">Vídeos</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👁️</div>
                <div class="stat-info">
                    <span class="stat-number" id="total-visualizacoes">0</span>
                    <span class="stat-label">Visualizações</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.adicionar-conteudo-container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 0 1rem;
}

.banner-professor {
    background: #1a1a1a;
    color: white;
    padding: 3rem 2rem;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 2rem;
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}

.banner-professor h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.banner-professor p {
    font-size: 1.2rem;
    opacity: 0.9;
}

.tabs-container {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.tabs {
    display: flex;
    background: #f5f5f5;
    border-bottom: 2px solid #ddd;
}

.tab-btn {
    flex: 1;
    padding: 1.2rem;
    border: none;
    background: transparent;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    color: #666;
}

.tab-btn:hover {
    background: rgba(0,0,0,0.05);
}

.tab-btn.active {
    background: white;
    color: #1a1a1a;
    border-bottom: 3px solid #f1c40f;
}

.tab-content {
    display: none;
    padding: 2rem;
}

.tab-content.active {
    display: block;
}

.form-conteudo h3 {
    color: #1a1a1a;
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    transition: 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #f1c40f;
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.form-group small {
    display: block;
    margin-top: 0.3rem;
    color: #666;
    font-size: 0.85rem;
}

.btn-submit {
    background: #1a1a1a;
    color: white;
    padding: 1rem 2rem;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
}

.btn-submit:hover {
    background: #f1c40f;
    color: #000;
    transform: translateY(-2px);
}

.btn-submit:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
}

.mensagem {
    margin-top: 1rem;
    padding: 1rem;
    border-radius: 6px;
    font-weight: 600;
    text-align: center;
    display: none;
}

.mensagem.success {
    background: #d4edda;
    color: #155724;
    display: block;
}

.mensagem.erro {
    background: #f8d7da;
    color: #721c24;
    display: block;
}

.meus-conteudos {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.meus-conteudos h3 {
    color: #1a1a1a;
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
}

.stats-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.stat-icon {
    font-size: 3rem;
}

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
}

@media (max-width: 768px) {
    .banner-professor h1 {
        font-size: 2rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Alternância entre abas
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const tabName = btn.dataset.tab;
        
        // Remove active de todas as abas
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        // Ativa a aba clicada
        btn.classList.add('active');
        document.getElementById(tabName + '-tab').classList.add('active');
    });
});

// Função para mostrar mensagem
function mostrarMensagem(id, mensagem, tipo) {
    const elemento = document.getElementById(id);
    elemento.textContent = mensagem;
    elemento.className = 'mensagem ' + tipo;
    
    setTimeout(() => {
        elemento.className = 'mensagem';
    }, 5000);
}

// Cadastro de Material
document.getElementById('formMaterial').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('.btn-submit');
    
    submitBtn.disabled = true;
    submitBtn.textContent = '⏳ Cadastrando...';
    
    fetch('backend/cadastrarMaterial.php', {
        method: 'POST',
        body: new URLSearchParams(formData)
    })
    .then(response => response.json())
    .then(data => {
        mostrarMensagem('mensagem-material', data.mensagem, data.status);
        if(data.status === 'success') {
            this.reset();
            atualizarEstatisticas();
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        mostrarMensagem('mensagem-material', 'Erro ao cadastrar material!', 'erro');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = '📤 Publicar Material';
    });
});

// Cadastro de Vídeo
document.getElementById('formVideo').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('.btn-submit');
    
    submitBtn.disabled = true;
    submitBtn.textContent = '⏳ Cadastrando...';
    
    fetch('backend/cadastrarVideo.php', {
        method: 'POST',
        body: new URLSearchParams(formData)
    })
    .then(response => response.json())
    .then(data => {
        mostrarMensagem('mensagem-video', data.mensagem, data.status);
        if(data.status === 'success') {
            this.reset();
            atualizarEstatisticas();
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        mostrarMensagem('mensagem-video', 'Erro ao cadastrar vídeo!', 'erro');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = '📤 Publicar Vídeo';
    });
});

// Função para atualizar estatísticas
function atualizarEstatisticas() {
    fetch('backend/estatisticasProfessor.php')
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success' || data.total_materiais !== undefined) {
                document.getElementById('total-materiais').textContent = data.total_materiais || 0;
                document.getElementById('total-videos').textContent = data.total_videos || 0;
                document.getElementById('total-visualizacoes').textContent = data.total_visualizacoes || 0;
            }
        })
        .catch(error => {
            console.error('Erro ao carregar estatísticas:', error);
        });
}

// Carregar estatísticas ao abrir a página
atualizarEstatisticas();
</script>