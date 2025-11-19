<?php
// Arquivo: templates/header.php

// Inclui o script de verificação de autenticação.
// Usamos require_once para garantir que ele seja incluído apenas uma vez.
require_once __DIR__ . '/../auth/check_auth.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- O título da página será definido em cada arquivo individualmente -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="main-header">
        <div class="header-content">
            <h1><a href="dashboard.php">System</a></h1>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php">Peças</a></li>
                    <li><a href="estoque.php">Estoque</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</span>
                <a href="auth/logout.php" class="logout-btn">Sair</a>
            </div>
        </div>
    </header>
    <main class="main-content">
        <!-- O conteúdo principal da página será inserido aqui -->
