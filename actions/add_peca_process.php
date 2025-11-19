<?php
// Arquivo: actions/add_peca_process.php

require_once '../auth/check_auth.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $quantidade_atual = filter_input(INPUT_POST, 'quantidade_atual', FILTER_VALIDATE_INT);
    $quantidade_minima = filter_input(INPUT_POST, 'quantidade_minima', FILTER_VALIDATE_INT);

    // Validação simples
    if (empty($nome) || $quantidade_atual === false || $quantidade_minima === false) {
        // Poderia redirecionar com uma mensagem de erro
        die("Erro: Dados inválidos. O nome é obrigatório e as quantidades devem ser números inteiros.");
    }

    try {
        $sql = "INSERT INTO pecas (nome, descricao, quantidade_atual, quantidade_minima) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $descricao, $quantidade_atual, $quantidade_minima]);

        // Redireciona para o dashboard após o sucesso
        header('Location: ../dashboard.php');
        exit();

    } catch (PDOException $e) {
        // Em um ambiente de produção, seria ideal logar o erro.
        die("Erro ao adicionar a peça: " . $e->getMessage());
    }

} else {
    // Redireciona se o acesso não for via POST
    header('Location: ../dashboard.php');
    exit();
}
