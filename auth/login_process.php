<?php
// Arquivo: auth/login_process.php

session_start();
require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if (empty($email) || empty($senha)) {
        header('Location: ../index.php?error=1');
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica se o usuário existe e se a senha está correta
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Se a autenticação for bem-sucedida, regenera o ID da sessão
            session_regenerate_id(true);
            
            // Armazena os dados do usuário na sessão
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            
            // Redireciona para o dashboard
            header('Location: ../dashboard.php');
            exit();
        } else {
            // Se a autenticação falhar, redireciona para o login com erro
            header('Location: ../index.php?error=1');
            exit();
        }
    } catch (PDOException $e) {
        // Em caso de erro no banco de dados, pode-se logar o erro e redirecionar
        // Para simplificação, apenas redirecionamos com um erro genérico
        header('Location: ../index.php?error=1');
        exit();
    }

} else {
    // Se o acesso não for via POST, redireciona para a página de login
    header('Location: ../index.php');
    exit();
}
