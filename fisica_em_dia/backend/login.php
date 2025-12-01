<?php
// Habilita exibição de erros para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define que a resposta será JSON
header('Content-Type: application/json; charset=utf-8');

// Verificar no backend se há dados
if(!isset($_REQUEST['email']) || !isset($_REQUEST['senha']) || 
   $_REQUEST['email'] == "" || $_REQUEST['senha'] == "") {
    echo json_encode(array("status" => "erro", "mensagem" => "Há campos vazios!"));
    exit;
}

// Dados que vieram do front end
$email = trim($_REQUEST['email']);
$senha = $_REQUEST['senha'];

// Inclui a conexão
include "conexao.php";

try {
    // Monta consulta preparada pelo email
    $consulta_usuario = $conexao->prepare("SELECT * FROM usuario WHERE email = :email LIMIT 1");
    $consulta_usuario->bindParam(':email', $email);
    
    // Executa a consulta
    $consulta_usuario->execute();
    
    // Atribui o registro retornado para $usuario
    $usuario = $consulta_usuario->fetch();
    
    // Se o email existe verifica a senha
    if($usuario) {
        if(password_verify($senha, $usuario['senha'])) {
            session_start();
            $_SESSION['email'] = $email;
            $_SESSION['nome'] = $usuario['nome'];
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['tipo'] = $usuario['tipo'];
            
            // Redireciona baseado no tipo de usuário
            if($usuario['tipo'] == 'aluno') {
                echo json_encode(array("status" => "redirect", "url" => "homeAluno.php"));
            } else {
                echo json_encode(array("status" => "redirect", "url" => "homeProfessor.php"));
            }
        } else {
            echo json_encode(array("status" => "erro", "mensagem" => "Senha incorreta!"));
        }
    } else {
        echo json_encode(array("status" => "erro", "mensagem" => "Não existe usuário cadastrado com este e-mail"));
    }
    
} catch(PDOException $e) {
    error_log("Erro no login: " . $e->getMessage());
    echo json_encode(array("status" => "erro", "mensagem" => "Erro ao processar login: " . $e->getMessage()));
}
?>