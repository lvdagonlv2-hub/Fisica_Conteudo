<?php
// backend/listarMateriais.php
include "conexao.php";

try {
    $consulta = $conexao->prepare("
        SELECT m.*, u.nome as professor_nome 
        FROM materiais m 
        INNER JOIN usuario u ON m.professor_id = u.id 
        ORDER BY m.data_upload DESC
    ");
    
    $consulta->execute();
    $materiais = $consulta->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($materiais, JSON_UNESCAPED_UNICODE);
    
} catch(PDOException $e) {
    error_log("Erro ao listar materiais: " . $e->getMessage());
    echo json_encode(["erro" => "Erro ao carregar materiais"]);
}
?>