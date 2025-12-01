<?php
/**
 * Script de Verificação de Estrutura
 * Física em Dia - Sistema de Organização de Arquivos
 * 
 * Coloque este arquivo na raiz do projeto (fisica_em_dia/)
 * Acesse: http://localhost/fisica_em_dia/verificar_estrutura.php
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Verificação de Estrutura - Física em Dia</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            background: #1a1a1a;
            color: white;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
        }
        .section {
            background: white;
            padding: 1.5rem;
            margin: 1rem 0;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #1a1a1a;
            border-bottom: 2px solid #f1c40f;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }
        .file-item {
            padding: 0.5rem;
            margin: 0.3rem 0;
            border-left: 4px solid #ccc;
            padding-left: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .file-item.exists {
            border-left-color: #27ae60;
            background: #d4edda;
        }
        .file-item.missing {
            border-left-color: #e74c3c;
            background: #f8d7da;
        }
        .file-item.warning {
            border-left-color: #f39c12;
            background: #fff3cd;
        }
        .status {
            font-weight: bold;
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
        }
        .status.ok { background: #27ae60; color: white; }
        .status.error { background: #e74c3c; color: white; }
        .status.warn { background: #f39c12; color: white; }
        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .summary-card {
            padding: 1.5rem;
            border-radius: 8px;
            color: white;
            text-align: center;
        }
        .summary-card.success { background: linear-gradient(135deg, #27ae60, #2ecc71); }
        .summary-card.danger { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .summary-card.warning { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .summary-card h3 {
            font-size: 3rem;
            margin: 0;
        }
        .summary-card p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }
        code {
            background: #2c3e50;
            color: #f1c40f;
            padding: 0.2rem 0.5rem;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .action-needed {
            background: #fff3cd;
            border: 2px solid #f39c12;
            padding: 1rem;
            border-radius: 6px;
            margin-top: 1rem;
        }
        .action-needed h4 {
            color: #856404;
            margin-top: 0;
        }
        .action-needed ol {
            margin: 0.5rem 0;
        }
        .action-needed li {
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <h1>🔍 Verificação de Estrutura - Física em Dia</h1>

    <?php
    // Estrutura esperada do projeto
    $estrutura = [
        'Raiz' => [
            'index.php',
            'homeAluno.php',
            'homeProfessor.php',
            'estilo.css',
            'router.js',
            'README.md'
        ],
        'backend/' => [
            'conexao.php',
            'login.php',
            'logout.php',
            'usuarioCadastro.php',
            'cadastrarMaterial.php',
            'cadastrarVideo.php',
            'listarMateriais.php',
            'listarVideos.php',
            'estatisticasProfessor.php'
        ],
        'components/' => [
            'home.php',
            'materiais_escritos.php',
            'videos.php',
            'adicionar_conteudo.php',
            'central_ajuda.php',
            'mecanica.php',
            'termologia.php',
            'optica.php',
            'ondulatoria.php',
            'eletromagnetico.php',
            'fisica_moderna.php'
        ],
        'parts/' => [
            'header.php',
            'navbar.php'
        ],
        'database/' => [
            'fisica_em_dia.sql'
        ]
    ];

    // Arquivos que NÃO deveriam existir
    $arquivos_deprecated = [
        'components/adicionarConteudo.php' // deve ser adicionar_conteudo.php
    ];

    $total_arquivos = 0;
    $arquivos_ok = 0;
    $arquivos_faltando = 0;
    $problemas = [];

    // Verificar cada seção
    foreach ($estrutura as $pasta => $arquivos) {
        $pasta_path = ($pasta === 'Raiz') ? '' : $pasta;
        
        foreach ($arquivos as $arquivo) {
            $total_arquivos++;
            $caminho = $pasta_path . $arquivo;
            
            if (file_exists($caminho)) {
                $arquivos_ok++;
            } else {
                $arquivos_faltando++;
                $problemas[] = [
                    'tipo' => 'faltando',
                    'arquivo' => $caminho,
                    'pasta' => $pasta
                ];
            }
        }
    }

    // Verificar arquivos deprecated
    $arquivos_deprecated_encontrados = [];
    foreach ($arquivos_deprecated as $arquivo) {
        if (file_exists($arquivo)) {
            $arquivos_deprecated_encontrados[] = $arquivo;
        }
    }
    ?>

    <!-- Resumo -->
    <div class="summary">
        <div class="summary-card success">
            <h3><?php echo $arquivos_ok; ?></h3>
            <p>Arquivos OK</p>
        </div>
        <div class="summary-card danger">
            <h3><?php echo $arquivos_faltando; ?></h3>
            <p>Arquivos Faltando</p>
        </div>
        <div class="summary-card warning">
            <h3><?php echo count($arquivos_deprecated_encontrados); ?></h3>
            <p>Arquivos Deprecated</p>
        </div>
    </div>

    <!-- Verificação Detalhada -->
    <?php foreach ($estrutura as $pasta => $arquivos): ?>
        <div class="section">
            <h2>📁 <?php echo $pasta; ?></h2>
            <?php 
            $pasta_path = ($pasta === 'Raiz') ? '' : $pasta;
            foreach ($arquivos as $arquivo):
                $caminho = $pasta_path . $arquivo;
                $existe = file_exists($caminho);
                $classe = $existe ? 'exists' : 'missing';
            ?>
                <div class="file-item <?php echo $classe; ?>">
                    <span><?php echo $arquivo; ?></span>
                    <span class="status <?php echo $existe ? 'ok' : 'error'; ?>">
                        <?php echo $existe ? '✓ Existe' : '✗ Faltando'; ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <!-- Arquivos Deprecated -->
    <?php if (!empty($arquivos_deprecated_encontrados)): ?>
        <div class="section">
            <h2>⚠️ Arquivos que precisam ser renomeados/removidos</h2>
            <?php foreach ($arquivos_deprecated_encontrados as $arquivo): ?>
                <div class="file-item warning">
                    <span><?php echo $arquivo; ?></span>
                    <span class="status warn">Renomear/Remover</span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Ações Necessárias -->
    <?php if ($arquivos_faltando > 0 || !empty($arquivos_deprecated_encontrados)): ?>
        <div class="action-needed">
            <h4>🔧 Ações Necessárias:</h4>
            <ol>
                <?php if (in_array('backend/estatisticasProfessor.php', array_column($problemas, 'arquivo'))): ?>
                    <li>
                        <strong>Criar arquivo:</strong> <code>backend/estatisticasProfessor.php</code><br>
                        (Código fornecido na documentação)
                    </li>
                <?php endif; ?>
                
                <?php if (file_exists('components/adicionarConteudo.php')): ?>
                    <li>
                        <strong>Renomear:</strong> <code>components/adicionarConteudo.php</code><br>
                        <strong>Para:</strong> <code>components/adicionar_conteudo.php</code>
                    </li>
                <?php endif; ?>
                
                <?php foreach ($problemas as $problema): ?>
                    <?php if ($problema['arquivo'] !== 'backend/estatisticasProfessor.php'): ?>
                        <li>
                            <strong>Criar:</strong> <code><?php echo $problema['arquivo']; ?></code>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php else: ?>
        <div class="section" style="background: #d4edda; border: 2px solid #27ae60;">
            <h2 style="color: #27ae60; border-bottom-color: #27ae60;">✅ Estrutura Perfeita!</h2>
            <p style="color: #155724; font-size: 1.1rem;">
                Todos os arquivos estão no lugar correto. Seu projeto está organizado! 🎉
            </p>
        </div>
    <?php endif; ?>

    <!-- Informações Adicionais -->
    <div class="section">
        <h2>ℹ️ Informações do Sistema</h2>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
        <p><strong>Diretório Atual:</strong> <code><?php echo __DIR__; ?></code></p>
        <p><strong>Data da Verificação:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
    </div>

    <div style="text-align: center; padding: 2rem; color: #666;">
        <p>Desenvolvido para Física em Dia | <?php echo date('Y'); ?></p>
    </div>
</body>
</html>