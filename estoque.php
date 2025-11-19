<?php
$page_title = 'Gestão de Estoque';
include 'templates/header.php';
include 'config/db.php';

// Busca todas as peças, ordenadas por nome
$stmt = $pdo->query("SELECT id, nome, quantidade_atual, quantidade_minima FROM pecas ORDER BY nome ASC");
$pecas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<title><?php echo $page_title; ?></title>

<div class="container">
    <div class="page-header">
        <h2>Gestão de Estoque</h2>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            Movimentação de estoque registrada com sucesso!
        </div>
    <?php endif; ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>Nome da Peça</th>
                <th>Qtd. Atual</th>
                <th>Qtd. Mínima</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($pecas) > 0): ?>
                <?php foreach ($pecas as $peca):
                    $is_low_stock = $peca['quantidade_atual'] <= $peca['quantidade_minima'];
                    $status_class = $is_low_stock ? 'status-low' : 'status-ok';
                    $status_text = $is_low_stock ? 'Estoque Baixo' : 'OK';
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($peca['nome']); ?></td>
                        <td><?php echo htmlspecialchars($peca['quantidade_atual']); ?></td>
                        <td><?php echo htmlspecialchars($peca['quantidade_minima']); ?></td>
                        <td>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo $status_text; ?>
                            </span>
                        </td>
                        <td class="actions">
                            <a href="movimentar_estoque.php?peca_id=<?php echo $peca['id']; ?>" class="btn">Movimentar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Nenhuma peça cadastrada para gerenciar o estoque.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'templates/footer.php'; ?>
