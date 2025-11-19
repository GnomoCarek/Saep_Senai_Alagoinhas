<?php
// Arquivo: actions/edit_peca_process.php

require_once '../auth/check_auth.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $quantidade_atual = filter_input(INPUT_POST, 'quantidade_atual', FILTER_VALIDATE_INT);
    $quantidade_minima = filter_input(INPUT_POST, 'quantidade_minima', FILTER_VALIDATE_INT);

    // Validação dos dados
    if (!$id || empty($nome) || $quantidade_atual === false || $quantidade_minima === false) {
        die("Erro: Dados inválidos ou ID da peça ausente.");
    }

    try {
        $sql = "UPDATE pecas SET nome = ?, descricao = ?, quantidade_atual = ?, quantidade_minima = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $descricao, $quantidade_atual, $quantidade_minima, $id]);

        // Redireciona para o dashboard
        header('Location: ../dashboard.php');
        exit();

    } catch (PDOException $e) {
        die("Erro ao atualizar a peça: " . $e->getMessage());
    }

} else {
    header('Location: ../dashboard.php');
    exit();
}
