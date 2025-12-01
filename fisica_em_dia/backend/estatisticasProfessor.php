<?php
// backend/estatisticasProfessor.php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Verifica se está logado e é professor
if(!isset($_SESSION['email']) || $_SESSION['tipo'] != 'professor') {
    echo json_encode(["status" => "erro", "mensagem" => "Acesso negado!"]);
    exit;
}

$professor_id = $_SESSION['id'];

include "conexao.php";

try {
    // Conta total de materiais
    $query_materiais = $conexao->prepare("SELECT COUNT(*) as total FROM materiais WHERE professor_id = :professor_id");
    $query_materiais->bindParam(':professor_id', $professor_id);
    $query_materiais->execute();
    $total_materiais = $query_materiais->fetch()['total'];
    
    // Conta total de vídeos
    $query_videos = $conexao->prepare("SELECT COUNT(*) as total FROM videos WHERE professor_id = :professor_id");
    $query_videos->bindParam(':professor_id', $professor_id);
    $query_videos->execute();
    $total_videos = $query_videos->fetch()['total'];
    
    // Soma visualizações de materiais e vídeos
    $query_views_materiais = $conexao->prepare("SELECT COALESCE(SUM(visualizacoes), 0) as total FROM materiais WHERE professor_id = :professor_id");
    $query_views_materiais->bindParam(':professor_id', $professor_id);
    $query_views_materiais->execute();
    $views_materiais = $query_views_materiais->fetch()['total'];
    
    $query_views_videos = $conexao->prepare("SELECT COALESCE(SUM(visualizacoes), 0) as total FROM videos WHERE professor_id = :professor_id");
    $query_views_videos->bindParam(':professor_id', $professor_id);
    $query_views_videos->execute();
    $views_videos = $query_views_videos->fetch()['total'];
    
    $total_visualizacoes = $views_materiais + $views_videos;
    
    echo json_encode([
        "status" => "success",
        "total_materiais" => $total_materiais,
        "total_videos" => $total_videos,
        "total_visualizacoes" => $total_visualizacoes
    ]);
    
} catch(PDOException $e) {
    error_log("Erro ao buscar estatísticas: " . $e->getMessage());
    echo json_encode([
        "status" => "erro",
        "mensagem" => "Erro ao carregar estatísticas.",
        "total_materiais" => 0,
        "total_videos" => 0,
        "total_visualizacoes" => 0
    ]);
}
?>