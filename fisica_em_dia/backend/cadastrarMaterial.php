<?php
// backend/cadastrarMaterial.php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Verifica se está logado e é professor
if(!isset($_SESSION['email']) || $_SESSION['tipo'] != 'professor') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado!"]);
    exit;
}

// Validação dos campos
if(empty($_REQUEST['titulo']) || empty($_REQUEST['descricao']) || 
   empty($_REQUEST['tipo']) || empty($_REQUEST['materia'])) {
    echo json_encode(["status" => "erro", "mensagem" => "Preencha todos os campos obrigatórios!"]);
    exit;
}

$titulo = trim($_REQUEST['titulo']);
$descricao = trim($_REQUEST['descricao']);
$tipo = $_REQUEST['tipo'];
$materia = $_REQUEST['materia'];
$num_paginas = isset($_REQUEST['num_paginas']) && $_REQUEST['num_paginas'] !== '' ? (int)$_REQUEST['num_paginas'] : 0;
$arquivo_url = isset($_REQUEST['arquivo_url']) && trim($_REQUEST['arquivo_url']) !== '' ? trim($_REQUEST['arquivo_url']) : '#';
$professor_id = $_SESSION['id'];

include "conexao.php";

try {
    $consulta = $conexao->prepare("INSERT INTO materiais(titulo, descricao, tipo, materia, arquivo_url, num_paginas, professor_id) 
                                    VALUES (:titulo, :descricao, :tipo, :materia, :arquivo_url, :num_paginas, :professor_id)");
    
    $consulta->bindParam(':titulo', $titulo);
    $consulta->bindParam(':descricao', $descricao);
    $consulta->bindParam(':tipo', $tipo);
    $consulta->bindParam(':materia', $materia);
    $consulta->bindParam(':arquivo_url', $arquivo_url);
    $consulta->bindParam(':num_paginas', $num_paginas);
    $consulta->bindParam(':professor_id', $professor_id);
    
    $consulta->execute();
    
    echo json_encode(["status" => "success", "mensagem" => "Material cadastrado com sucesso!"]);
    
} catch(PDOException $e) {
    error_log("Erro ao cadastrar material: " . $e->getMessage());
    echo json_encode(["status" => "erro", "mensagem" => "Erro ao cadastrar material. Tente novamente."]);
}
?>