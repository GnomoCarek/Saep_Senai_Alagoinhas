<?php
// Arquivo: config/db.php

$host = 'localhost';
$db_name = 'saep_db';
$username = 'root';
$password = ''; // Preencha com a senha do seu banco de dados, se houver.

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    // Configura o PDO para lançar exceções em caso de erro.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Em caso de falha na conexão, exibe uma mensagem de erro.
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
