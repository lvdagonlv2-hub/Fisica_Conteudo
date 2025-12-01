<?php
session_start();

if(!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

$email = $_SESSION['email'];
$nome = $_SESSION['nome'];
$tipo = $_SESSION['tipo'];

// Verifica se é realmente professor
if($tipo != 'professor') {
    header("Location: homeAluno.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Física em Dia - Professor</title>
    <link rel="stylesheet" href="estilo.css">
    <link rel="icon" type="image/webp" href="imagens/atomo.webp">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="router.js"></script>
</head>
<body>
    <!-- Header -->
    <?php include "parts/header.php"; ?>

    <!-- Navbar -->
    <?php include "parts/navbar.php"; ?>

    <!-- Conteúdo Principal -->
    <main id="main-content">
        <!-- O conteúdo será carregado dinamicamente aqui -->
    </main>

    <script>
        // Script de navegação entre cards de matérias
        document.addEventListener("DOMContentLoaded", () => {
            const subjectCards = document.querySelectorAll(".subject-card");
            
            subjectCards.forEach(card => {
                card.addEventListener("click", () => {
                    const materia = card.getAttribute("data-materia");
                    if (materia) {
                        loadComponent(materia);
                    }
                });
                
                card.addEventListener("keydown", (e) => {
                    if (e.key === "Enter" || e.key === " ") {
                        e.preventDefault();
                        card.click();
                    }
                });
            });

            // Barra de pesquisa
            const searchBar = document.getElementById("search-bar");
            if (searchBar) {
                searchBar.addEventListener("input", () => {
                    const termo = searchBar.value.toLowerCase();
                    subjectCards.forEach(card => {
                        const materia = card.querySelector(".name").textContent.toLowerCase();
                        card.style.display = materia.includes(termo) ? "flex" : "none";
                    });
                });
            }
        });
    </script>
</body>
</html>