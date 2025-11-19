<?php
// Arquivo: auth/check_auth.php

// Inicia a sessão em todas as páginas que o incluírem.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se a sessão do usuário não está definida.
if (!isset($_SESSION['usuario_id'])) {
    // Se não estiver logado, destrói qualquer resquício de sessão.
    session_destroy();
    
    // Redireciona para a página de login com uma mensagem de erro.
    header('Location: /index.php?error=2'); // error=2: "Você precisa estar logado"
    exit();
}
