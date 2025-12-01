<?php
// Verificar no backend se há dados
if($_REQUEST['nome'] == "" || $_REQUEST['email'] == "" || $_REQUEST['senha'] == "") {
    $response = array("status" => "erro", "mensagem" => "Há campos vazios!");
    echo json_encode($response);
    exit;
}

// Dados que vieram do front end
$nome = $_REQUEST['nome'];
$email = $_REQUEST['email'];
$senha = $_REQUEST['senha'];
$tipo = isset($_REQUEST['tipo']) ? $_REQUEST['tipo'] : 'aluno';

// Criptografia da senha
$senhaCripto = password_hash($senha, PASSWORD_DEFAULT);

// Inclui a conexão
include "conexao.php";

try {
    // Verifica se o email já existe
    $consulta_check = $conexao->prepare("SELECT email FROM usuario WHERE email = :email LIMIT 1");
    $consulta_check->bindParam(':email', $email);
    $consulta_check->execute();
    
    if($consulta_check->rowCount() > 0) {
        $response = array("status" => "erro", "mensagem" => "Já existe usuário com este e-mail");
        echo json_encode($response);
        exit;
    }
    
    // Monta consulta preparada para inserir usuário
    $consulta_cadastro = $conexao->prepare("INSERT INTO usuario(nome, email, senha, tipo) VALUES (:nome, :email, :senhaCripto, :tipo)");
    $consulta_cadastro->bindParam(':nome', $nome);
    $consulta_cadastro->bindParam(':email', $email);
    $consulta_cadastro->bindParam(':senhaCripto', $senhaCripto);
    $consulta_cadastro->bindParam(':tipo', $tipo);
    
    // Executa a consulta
    $consulta_cadastro->execute();

    // Sucesso
    $response = array("status" => "success", "mensagem" => "Usuário cadastrado com sucesso!");
    echo json_encode($response);

} catch(PDOException $e) {
    $response = array("status" => "erro", "mensagem" => "Não foi possível cadastrar!");
    echo json_encode($response);
}
?>