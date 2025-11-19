<?php
$page_title = 'Adicionar Nova Peça';
include 'templates/header.php';
?>
<title><?php echo $page_title; ?></title>

<div class="container">
    <div class="page-header">
        <h2>Adicionar Nova Peça</h2>
    </div>

    <form action="actions/add_peca_process.php" method="POST" class="form-centered">
        <div class="form-group">
            <label for="nome">Nome da Peça</label>
            <input type="text" id="nome" name="nome" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label for="quantidade_atual">Quantidade Atual</label>
            <input type="number" id="quantidade_atual" name="quantidade_atual" value="0" required>
        </div>
        <div class="form-group">
            <label for="quantidade_minima">Quantidade Mínima</label>
            <input type="number" id="quantidade_minima" name="quantidade_minima" value="5" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-success">Salvar Peça</button>
            <a href="dashboard.php" class="btn">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'templates/footer.php'; ?>
