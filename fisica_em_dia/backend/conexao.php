<?php
// Parâmetros para conexão
$servername = "localhost";
$username = "root";
$password = "";
$database = "fisica_em_dia";

try {
    // Cria a conexão PDO
    $conexao = new PDO("mysql:host=" . $servername . ";dbname=" . $database, $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Log do erro para debug
    error_log("Erro de conexão: " . $e->getMessage());
    die(json_encode([
        "status" => "erro",
        "mensagem" => "Erro de conexão com o banco de dados. Verifique se o MySQL está ativo."
    ]));
}
?>