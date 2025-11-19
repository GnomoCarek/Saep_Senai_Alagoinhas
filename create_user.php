<?php
// Arquivo: create_user.php (versão para navegador)

// Inclui a configuração do banco de dados no início
require 'config/db.php';

$message = '';
$message_type = '';

// Verifica se o formulário foi enviado (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha_plain = trim($_POST['senha'] ?? '');

    // Validação dos dados
    if (empty($nome) || empty($email) || empty($senha_plain)) {
        $message = 'Erro: Nome, e-mail e senha são obrigatórios.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Erro: Formato de e-mail inválido.';
        $message_type = 'error';
    } else {
        // Se a validação for bem-sucedida, prossiga com a criação do usuário
        try {
            // Gera o hash da senha
            $senha_hash = password_hash($senha_plain, PASSWORD_DEFAULT);

            // Prepara a query para inserir o novo usuário
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            
            // Executa a query
            $stmt->execute([$nome, $email, $senha_hash]);

            $message = "Usuário '{$nome}' criado com sucesso!";
            $message_type = 'success';

        } catch (PDOException $e) {
            // Trata erros de e-mail duplicado ou outros erros de banco de dados
            if ($e->errorInfo[1] == 1062) {
                $message = "Erro: O e-mail '{$email}' já está cadastrado.";
                $message_type = 'error';
            } else {
                $message = "Erro ao criar usuário: " . $e->getMessage();
                $message_type = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Novo Usuário</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 16px;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Criar Novo Usuário</h2>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="create_user.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome Completo</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit">Criar Usuário</button>
        </form>
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php">Voltar para o Login</a>
        </div>
    </div>
</body>
</html>