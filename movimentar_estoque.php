<?php
$page_title = 'Movimentar Estoque';
include 'templates/header.php';
include 'config/db.php';

// Validar o ID da peça
$peca_id = filter_input(INPUT_GET, 'peca_id', FILTER_VALIDATE_INT);
if (!$peca_id) {
    header('Location: estoque.php');
    exit();
}

// Buscar dados da peça
try {
    $stmt = $pdo->prepare("SELECT nome, quantidade_atual FROM pecas WHERE id = ?");
    $stmt->execute([$peca_id]);
    $peca = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$peca) {
        header('Location: estoque.php');
        exit();
    }
} catch (PDOException $e) {
    die("Erro ao buscar a peça: " . $e->getMessage());
}
?>
<title><?php echo $page_title; ?></title>

<div class="container">
    <div class="page-header">
        <h2>Movimentar Estoque</h2>
    </div>

    <div class="stock-info">
        <h3>Peça: <?php echo htmlspecialchars($peca['nome']); ?></h3>
        <p><strong>Quantidade Atual:</strong> <?php echo htmlspecialchars($peca['quantidade_atual']); ?></p>
    </div>

    <form action="actions/movimentar_estoque_process.php" method="POST" class="form-centered">
        <input type="hidden" name="peca_id" value="<?php echo $peca_id; ?>">

        <div class="form-group">
            <label>Tipo de Movimentação</label>
            <div class="radio-group">
                <label><input type="radio" name="tipo" value="entrada" checked> Entrada</label>
                <label><input type="radio" name="tipo" value="saida"> Saída</label>
            </div>
        </div>

        <div class="form-group">
            <label for="quantidade">Quantidade</label>
            <input type="number" id="quantidade" name="quantidade" min="1" required>
        </div>

        <div class="form-group">
            <label for="data_movimentacao">Data da Movimentação</label>
            <input type="datetime-local" id="data_movimentacao" name="data_movimentacao" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Registrar Movimentação</button>
            <a href="estoque.php" class="btn">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'templates/footer.php'; ?>
