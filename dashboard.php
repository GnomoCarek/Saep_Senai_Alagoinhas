<?php
$page_title = 'Dashboard - Peças';
include 'templates/header.php';
include 'config/db.php';

// Lógica de busca
$search_term = $_GET['search'] ?? '';
$sql = "SELECT id, nome, descricao, quantidade_atual, quantidade_minima FROM pecas";
if (!empty($search_term)) {
    // Usamos LIKE para fazer uma busca parcial no nome e na descrição
    $sql .= " WHERE nome LIKE ? OR descricao LIKE ?";
}
$sql .= " ORDER BY nome ASC";

$stmt = $pdo->prepare($sql);
if (!empty($search_term)) {
    $stmt->execute(['%' . $search_term . '%', '%' . $search_term . '%']);
} else {
    $stmt->execute();
}
$pecas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<title><?php echo $page_title; ?></title>

<div class="container">
    <div class="page-header">
        <h2>Cadastro de Peças</h2>
        <a href="add_peca.php" class="btn btn-success">Adicionar Nova Peça</a>
    </div>

    <!-- Formulário de Busca -->
    <form method="GET" action="dashboard.php" class="search-form">
        <input type="text" name="search" placeholder="Buscar por nome ou descrição..." value="<?php echo htmlspecialchars($search_term); ?>">
        <button type="submit">Buscar</button>
    </form>

    <!-- Tabela de Peças -->
    <table class="data-table">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Qtd. Atual</th>
                <th>Qtd. Mínima</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($pecas) > 0): ?>
                <?php foreach ($pecas as $peca): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($peca['nome']); ?></td>
                        <td><?php echo htmlspecialchars($peca['descricao']); ?></td>
                        <td><?php echo htmlspecialchars($peca['quantidade_atual']); ?></td>
                        <td><?php echo htmlspecialchars($peca['quantidade_minima']); ?></td>
                        <td class="actions">
                            <a href="edit_peca.php?id=<?php echo $peca['id']; ?>" class="btn btn-edit">Editar</a>
                            <a href="actions/delete_peca.php?id=<?php echo $peca['id']; ?>" class="btn btn-delete" onclick="return confirm('Tem certeza que deseja excluir esta peça?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Nenhuma peça encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'templates/footer.php'; ?>
