<?php
// Arquivo: actions/delete_peca.php

require_once '../auth/check_auth.php';
require_once '../config/db.php';

// Obter e validar o ID da peça pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    // Se o ID for inválido ou não for fornecido, redireciona
    header('Location: ../dashboard.php');
    exit();
}

try {
    // Prepara e executa a exclusão
    $sql = "DELETE FROM pecas WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    // Redireciona de volta para o dashboard
    header('Location: ../dashboard.php');
    exit();

} catch (PDOException $e) {
    // Em caso de erro (ex: violação de chave estrangeira se não houvesse ON DELETE CASCADE)
    die("Erro ao excluir a peça: " . $e->getMessage());
}
