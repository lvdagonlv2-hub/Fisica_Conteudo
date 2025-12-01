<?php
// Inicia sessão para verificar se já está logado
session_start();

// Se já estiver logado, redireciona para a home apropriada
if(isset($_SESSION['email'])) {
    if($_SESSION['tipo'] == 'aluno') {
        header("Location: homeAluno.php");
    } else {
        header("Location: homeProfessor.php");
    }
    exit;
}

// Previne cache da página de login
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Física em Dia - Login</title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="icon" type="image/webp" href="imagens/atomo.webp">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
    <div class="header-banner-titulo">
        <h1 class="titulo-principal">
            <span class="icon-arrow">▸</span> Física em Dia <span class="icon-gear">⚙</span>
        </h1>
    </div>

    <div class="container">
        <div class="card" id="card">
            <h2 id="form-title">Login</h2>

            <form id="loginForm" method="POST" onsubmit="return false;">
                <div class="input-box">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" placeholder="Digite seu email" required>
                </div>
                <div class="input-box">
                    <label for="senha">Senha:</label>
                    <input type="password" name="senha" id="senha" placeholder="Digite sua senha" maxlength="8" required>
                </div>
                <button type="button" id="login_btn" class="btn">Entrar</button>
            </form>

            <p class="toggle">
                Não tem conta? 
                <a href="#" id="toggle-link"><b>Cadastre-se</b></a>
            </p>
            <p id="mensagemLogin"></p>
        </div>
    </div>

    <script>
        let isLogin = true;

        function mostrarMensagem(mensagem, tipo) {
            const msgElement = $("#mensagemLogin");
            msgElement.text(mensagem);
            msgElement.css('color', tipo === 'erro' ? '#e74c3c' : '#27ae60');
        }

        function fazerLogin() {
            const formData = $("#loginForm").serialize();
            
            mostrarMensagem("Aguarde...", "info");
            
            $.ajax({
                url: "backend/login.php",
                type: "POST",
                data: formData,
                dataType: "json",
                timeout: 10000,
                success: function(response) {
                    console.log("Resposta do servidor:", response);
                    
                    if(response.status === "redirect") {
                        mostrarMensagem("Login realizado! Redirecionando...", "success");
                        // Limpa o histórico antes de redirecionar
                        if (window.history && window.history.pushState) {
                            window.history.pushState(null, null, window.location.href);
                            window.onpopstate = function() {
                                window.history.pushState(null, null, window.location.href);
                            };
                        }
                        setTimeout(function() {
                            window.location.replace(response.url);
                        }, 1000);
                    } else {
                        mostrarMensagem(response.mensagem, "erro");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Erro na requisição:", {xhr, status, error});
                    console.error("Resposta do servidor:", xhr.responseText);
                    
                    if(xhr.responseText) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            mostrarMensagem(response.mensagem, "erro");
                        } catch(e) {
                            mostrarMensagem("Erro no servidor. Verifique o console (F12)", "erro");
                        }
                    } else {
                        mostrarMensagem("Erro ao conectar com o servidor. Verifique se o Apache está rodando.", "erro");
                    }
                }
            });
        }

        function fazerCadastro() {
            const senha = $("#senha").val();
            const confirmar = $("#confirmar").val();
            
            if(senha !== confirmar) {
                mostrarMensagem("As senhas não coincidem!", "erro");
                return;
            }

            const formData = $("#loginForm").serialize();
            mostrarMensagem("Cadastrando...", "info");
            
            $.ajax({
                url: "backend/usuarioCadastro.php",
                type: "POST",
                data: formData,
                dataType: "json",
                timeout: 10000,
                success: function(response) {
                    console.log("Resposta do servidor:", response);
                    mostrarMensagem(response.mensagem, response.status === "success" ? "success" : "erro");
                    
                    if(response.status === "success") {
                        setTimeout(function() {
                            isLogin = true;
                            renderForm();
                            mostrarMensagem("Cadastro realizado! Faça login.", "success");
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Erro na requisição:", {xhr, status, error});
                    console.error("Resposta do servidor:", xhr.responseText);
                    
                    if(xhr.responseText) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            mostrarMensagem(response.mensagem, "erro");
                        } catch(e) {
                            mostrarMensagem("Erro no servidor. Verifique o console (F12)", "erro");
                        }
                    } else {
                        mostrarMensagem("Erro ao conectar com o servidor.", "erro");
                    }
                }
            });
        }

        function renderForm() {
            const formTitle = $("#form-title");
            const loginForm = $("#loginForm");
            const toggleText = $(".toggle");
            
            // Limpa mensagens
            mostrarMensagem("", "");

            if (isLogin) {
                // MODO LOGIN
                formTitle.text("Login");
                loginForm.html(`
                    <div class="input-box">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" placeholder="Digite seu email" required>
                    </div>
                    <div class="input-box">
                        <label for="senha">Senha:</label>
                        <input type="password" name="senha" id="senha" placeholder="Digite sua senha" maxlength="8" required>
                    </div>
                    <button type="button" id="login_btn" class="btn">Entrar</button>
                `);
                toggleText.html('Não tem conta? <a href="#" id="toggle-link"><b>Cadastre-se</b></a>');
                
                // Evento de login
                $("#login_btn").on('click', fazerLogin);
                
                // Enter no campo senha
                $("#senha").on('keypress', function(e) {
                    if(e.which === 13) {
                        fazerLogin();
                    }
                });
                
            } else {
                // MODO CADASTRO
                formTitle.text("Cadastro");
                loginForm.html(`
                    <div class="input-box">
                        <label for="nome">Nome:</label>
                        <input type="text" name="nome" id="nome" placeholder="Digite seu nome" required>
                    </div>
                    <div class="input-box">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" placeholder="Digite seu email" required>
                    </div>
                    <div class="input-box">
                        <label for="tipo">Tipo de Usuário:</label>
                        <select name="tipo" id="tipo" required>
                            <option value="aluno">Aluno</option>
                            <option value="professor">Professor</option>
                        </select>
                    </div>
                    <div class="input-box">
                        <label for="senha">Senha:</label>
                        <input type="password" id="senha" name="senha" placeholder="Máx. 8 caracteres" maxlength="8" required>
                        <small id="forca-senha">Força: -</small>
                    </div>
                    <div class="input-box">
                        <label for="confirmar">Confirmar Senha:</label>
                        <input type="password" id="confirmar" name="confirmar" placeholder="Repita sua senha" maxlength="8" required>
                    </div>
                    <button type="button" id="cadastro_btn" class="btn">Cadastrar</button>
                `);
                toggleText.html('Já tem conta? <a href="#" id="toggle-link"><b>Entrar</b></a>');

                // Verificador de força de senha
                $("#senha").on("input", function() {
                    const val = $(this).val();
                    let forca = "Fraca";
                    let cor = "red";

                    const regexFraca = /^[a-zA-Z0-9]{1,4}$/;
                    const regexMedia = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{5,8}$/;
                    const regexForte = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{6,8}$/;

                    if (regexForte.test(val)) {
                        forca = "Forte";
                        cor = "green";
                    } else if (regexMedia.test(val)) {
                        forca = "Média";
                        cor = "orange";
                    } else if (regexFraca.test(val)) {
                        forca = "Fraca";
                        cor = "red";
                    }

                    $("#forca-senha").text("Força: " + forca).css("color", cor);
                });

                // Evento de cadastro
                $("#cadastro_btn").on('click', fazerCadastro);
            }

            // Toggle entre login e cadastro
            $("#toggle-link").on('click', function(e) {
                e.preventDefault();
                isLogin = !isLogin;
                renderForm();
            });
        }

        // Previne voltar para página após logout
        window.onload = function() {
            // Limpa o histórico de navegação
            if (window.history && window.history.pushState) {
                window.history.pushState(null, null, window.location.href);
                window.onpopstate = function() {
                    window.history.pushState(null, null, window.location.href);
                };
            }
        }

        // Inicializa quando o documento estiver pronto
        $(document).ready(function() {
            renderForm();
            
            // Log para debug
            console.log("Sistema iniciado. jQuery versão:", $.fn.jquery);
            console.log("Pronto para login/cadastro");
        });
    </script>
</body>
</html>