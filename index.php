<?php
// Arquivo: index.php
session_start();

// Se o usuário já estiver logado, redireciona para o dashboard.
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case '1':
            $error_message = 'E-mail ou senha inválidos.';
            break;
        case '2':
            $error_message = 'Você precisa estar logado para acessar esta página.';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Gerenciamento</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-container">
        <h2>Sistema de Gerenciamento de Peças</h2>
        <p>Por favor, faça login para continuar.</p>
        
        <?php if ($error_message): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form action="auth/login_process.php" method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
        <div class="register-link" style="text-align: center; margin-top: 15px;">
            <p>Não tem uma conta? <a href="create_user.php">Cadastre-se aqui</a></p>
        </div>
    </div>
</body>
</html>
