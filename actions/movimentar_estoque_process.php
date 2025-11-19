<?php
// Arquivo: actions/movimentar_estoque_process.php

require_once '../auth/check_auth.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../estoque.php');
    exit();
}

// 1. Coleta e validação dos dados do formulário
$peca_id = filter_input(INPUT_POST, 'peca_id', FILTER_VALIDATE_INT);
$tipo = $_POST['tipo'] ?? '';
$quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
$data_movimentacao = $_POST['data_movimentacao'] ?? '';
$usuario_id = $_SESSION['usuario_id'];

// Validação
if (!$peca_id || !in_array($tipo, ['entrada', 'saida']) || !$quantidade || $quantidade <= 0 || empty($data_movimentacao)) {
    die("Erro: Dados inválidos. Verifique todos os campos.");
}

// Inicia a transação para garantir a consistência dos dados
$pdo->beginTransaction();

try {
    // 2. Busca a quantidade atual e trava a linha para evitar condições de corrida
    $stmt = $pdo->prepare("SELECT quantidade_atual FROM pecas WHERE id = ? FOR UPDATE");
    $stmt->execute([$peca_id]);
    $peca = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$peca) {
        throw new Exception("Peça não encontrada.");
    }

    $quantidade_atual = $peca['quantidade_atual'];

    // 3. Calcula a nova quantidade e valida a saída
    if ($tipo === 'entrada') {
        $nova_quantidade = $quantidade_atual + $quantidade;
    } else { // Saída
        if ($quantidade > $quantidade_atual) {
            throw new Exception("Não é possível registrar a saída. Estoque insuficiente.");
        }
        $nova_quantidade = $quantidade_atual - $quantidade;
    }

    // 4. Insere o registro na tabela de movimentações
    $sql_mov = "INSERT INTO movimentacoes_estoque (peca_id, usuario_id, tipo, quantidade, data_movimentacao) VALUES (?, ?, ?, ?, ?)";
    $stmt_mov = $pdo->prepare($sql_mov);
    $stmt_mov->execute([$peca_id, $usuario_id, $tipo, $quantidade, $data_movimentacao]);

    // 5. Atualiza a quantidade na tabela de peças
    $sql_update = "UPDATE pecas SET quantidade_atual = ? WHERE id = ?";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([$nova_quantidade, $peca_id]);

    // 6. Se tudo deu certo, comita a transação
    $pdo->commit();

    // Redireciona com mensagem de sucesso
    header('Location: ../estoque.php?success=1');
    exit();

} catch (Exception $e) {
    // 7. Se algo deu errado, desfaz a transação (rollback)
    $pdo->rollBack();
    die("Erro ao processar a movimentação: " . $e->getMessage());
}
