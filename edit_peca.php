<?php
$page_title = 'Editar Peça';
include 'templates/header.php';
include 'config/db.php';

// 1. Obter o ID da peça pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: dashboard.php');
    exit();
}

try {
    // 2. Buscar os dados da peça no banco de dados
    $stmt = $pdo->prepare("SELECT * FROM pecas WHERE id = ?");
    $stmt->execute([$id]);
    $peca = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3. Se a peça não for encontrada, redireciona
    if (!$peca) {
        header('Location: dashboard.php');
        exit();
    }
} catch (PDOException $e) {
    die("Erro ao buscar a peça: " . $e->getMessage());
}

?>
<title><?php echo $page_title; ?></title>

<div class="container">
    <div class="page-header">
        <h2>Editar Peça: <?php echo htmlspecialchars($peca['nome']); ?></h2>
    </div>

    <form action="actions/edit_peca_process.php" method="POST" class="form-centered">
        <!-- Campo oculto para enviar o ID -->
        <input type="hidden" name="id" value="<?php echo $peca['id']; ?>">

        <div class="form-group">
            <label for="nome">Nome da Peça</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($peca['nome']); ?>" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="3"><?php echo htmlspecialchars($peca['descricao']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="quantidade_atual">Quantidade Atual</label>
            <input type="number" id="quantidade_atual" name="quantidade_atual" value="<?php echo htmlspecialchars($peca['quantidade_atual']); ?>" required>
        </div>
        <div class="form-group">
            <label for="quantidade_minima">Quantidade Mínima</label>
            <input type="number" id="quantidade_minima" name="quantidade_minima" value="<?php echo htmlspecialchars($peca['quantidade_minima']); ?>" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Salvar Alterações</button>
            <a href="dashboard.php" class="btn">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'templates/footer.php'; ?>
