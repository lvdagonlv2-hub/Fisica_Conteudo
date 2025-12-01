<div class="ajuda-container">
    <h2 style="text-align: center; font-size: 2rem; margin-bottom: 2rem;">❓ Central de Ajuda</h2>
    
    <div class="recursos-section">
        <div class="recurso-card">
            <div class="recurso-icon">📚</div>
            <h4>Materiais de Estudo</h4>
            <p>Acesse apostilas, resumos e guias completos para todas as matérias</p>
        </div>
        <div class="recurso-card">
            <div class="recurso-icon">🎥</div>
            <h4>Videoaulas</h4>
            <p>Assista aulas explicativas com professores especializados</p>
        </div>
        <div class="recurso-card">
            <div class="recurso-icon">✍️</div>
            <h4>Exercícios</h4>
            <p>Pratique com questões do ENEM e vestibulares resolvidas</p>
        </div>
    </div>

    <div class="faq-section">
        <h3 style="margin-bottom: 1.5rem; color: #1a1a1a; font-size: 1.5rem;">Perguntas Frequentes</h3>
        
        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Como faço para acessar os materiais escritos?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Clique no menu "MATERIAIS ESCRITOS" no topo da página. Lá você encontrará apostilas, resumos e guias organizados por matéria. Você pode filtrar o conteúdo pela área específica de física e fazer o download em PDF.
            </div>
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Os vídeos estão disponíveis para todos os usuários?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Sim! Todos os usuários cadastrados (alunos e professores) têm acesso completo às videoaulas. Basta fazer login e acessar a seção "VÍDEOS" no menu principal.
            </div>
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Como posso pesquisar por matérias específicas?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Na página inicial, há uma barra de pesquisa no topo onde você pode digitar o nome da matéria (Mecânica, Termologia, Óptica, etc.). Os cards serão filtrados automaticamente conforme você digita.
            </div>
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Qual a diferença entre conta de aluno e professor?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Atualmente, ambos os tipos de conta têm acesso aos mesmos materiais. No futuro, professores terão recursos adicionais como envio de materiais e criação de turmas.
            </div>
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Como altero minha senha?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Para alterar sua senha, entre em contato conosco através do formulário abaixo informando seu email cadastrado. Em breve teremos uma página dedicada para recuperação de senha.
            </div>
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Os materiais são gratuitos?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Sim! Todo o conteúdo disponível no Física em Dia é 100% gratuito. Nossa missão é democratizar o acesso ao conhecimento de física para todos os estudantes que se preparam para o ENEM.
            </div>
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Posso baixar os materiais para estudar offline?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Sim! Todos os materiais escritos estão disponíveis para download em formato PDF. Basta clicar no botão "Baixar PDF" em cada material.
            </div>
        </div>

        <div class="faq-item" onclick="toggleFAQ(this)">
            <div class="faq-question">
                Como faço para sugerir novos conteúdos?
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                Use o formulário de contato abaixo para enviar suas sugestões! Estamos sempre abertos a melhorias e adoramos receber feedback dos nossos usuários.
            </div>
        </div>
    </div>

    <div class="contato-section">
        <h3>💬 Entre em Contato</h3>
        <p style="margin-bottom: 2rem;">Não encontrou o que procurava? Envie sua dúvida ou sugestão!</p>
        
        <form class="contato-form" onsubmit="enviarMensagem(event)">
            <div class="form-group">
                <label for="nome-contato">Nome:</label>
                <input type="text" id="nome-contato" required placeholder="Seu nome completo">
            </div>
            <div class="form-group">
                <label for="email-contato">Email:</label>
                <input type="email" id="email-contato" required placeholder="seu@email.com">
            </div>
            <div class="form-group">
                <label for="assunto">Assunto:</label>
                <input type="text" id="assunto" required placeholder="Sobre o que deseja falar?">
            </div>
            <div class="form-group">
                <label for="mensagem">Mensagem:</label>
                <textarea id="mensagem" required placeholder="Digite sua mensagem aqui..."></textarea>
            </div>
            <button type="submit" class="btn-enviar">Enviar Mensagem</button>
        </form>
    </div>
</div>

<style>
.ajuda-container {
    max-width: 1000px;
    margin: 2rem auto;
    padding: 0 1rem;
}

.faq-section {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.faq-item {
    border-bottom: 1px solid #eee;
    padding: 1rem 0;
    cursor: pointer;
    transition: background 0.3s ease;
}

.faq-item:last-child {
    border-bottom: none;
}

.faq-item:hover {
    background: #f9f9f9;
    padding-left: 1rem;
}

.faq-question {
    font-weight: 700;
    color: #1a1a1a;
    font-size: 1.1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.faq-answer {
    color: #666;
    margin-top: 0.8rem;
    line-height: 1.6;
    display: none;
    padding-left: 1rem;
}

.faq-answer.active {
    display: block;
}

.faq-icon {
    transition: transform 0.3s ease;
}

.faq-icon.active {
    transform: rotate(180deg);
}

.contato-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.contato-section h3 {
    margin-bottom: 1rem;
    font-size: 1.8rem;
}

.contato-form {
    max-width: 600px;
    margin: 0 auto;
    text-align: left;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 0.8rem;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.btn-enviar {
    background: white;
    color: #667eea;
    padding: 1rem 2rem;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.btn-enviar:hover {
    background: #f1c40f;
    color: #000;
    transform: scale(1.05);
}

.recursos-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.recurso-card {
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.recurso-card:hover {
    transform: translateY(-5px);
}

.recurso-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.recurso-card h4 {
    color: #1a1a1a;
    margin-bottom: 0.5rem;
    font-size: 1.3rem;
}

.recurso-card p {
    color: #666;
    line-height: 1.5;
}
</style>

<script>
    function toggleFAQ(element) {
        const answer = element.querySelector('.faq-answer');
        const icon = element.querySelector('.faq-icon');
        
        // Fecha todas as outras
        document.querySelectorAll('.faq-answer').forEach(item => {
            if (item !== answer) {
                item.classList.remove('active');
            }
        });
        document.querySelectorAll('.faq-icon').forEach(item => {
            if (item !== icon) {
                item.classList.remove('active');
            }
        });
        
        // Toggle na atual
        answer.classList.toggle('active');
        icon.classList.toggle('active');
    }

    function enviarMensagem(e) {
        e.preventDefault();
        alert('Mensagem enviada com sucesso! Responderemos em breve no email cadastrado.');
        e.target.reset();
    }
</script>