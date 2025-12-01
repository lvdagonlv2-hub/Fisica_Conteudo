<?php
// backend/listarVideos.php
include "conexao.php";

try {
    $consulta = $conexao->prepare("
        SELECT v.*, u.nome as professor_nome 
        FROM videos v 
        INNER JOIN usuario u ON v.professor_id = u.id 
        ORDER BY v.data_upload DESC
    ");
    
    $consulta->execute();
    $videos = $consulta->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($videos, JSON_UNESCAPED_UNICODE);
    
} catch(PDOException $e) {
    error_log("Erro ao listar vídeos: " . $e->getMessage());
    echo json_encode(["erro" => "Erro ao carregar vídeos"]);
}
?>