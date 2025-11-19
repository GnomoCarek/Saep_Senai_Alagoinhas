-- Exclui o banco de dados se ele já existir e o cria novamente.
DROP DATABASE IF EXISTS saep_db;
CREATE DATABASE saep_db;
USE saep_db;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- Tabela de peças (produtos)
CREATE TABLE pecas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    quantidade_atual INT NOT NULL DEFAULT 0,
    quantidade_minima INT NOT NULL DEFAULT 5
);

-- Tabela de movimentações de estoque
CREATE TABLE movimentacoes_estoque (
    id INT AUTO_INCREMENT PRIMARY KEY,
    peca_id INT NOT NULL,
    usuario_id INT NOT NULL,
    tipo ENUM('entrada', 'saida') NOT NULL,
    quantidade INT NOT NULL,
    data_movimentacao DATETIME NOT NULL,
    FOREIGN KEY (peca_id) REFERENCES pecas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Inserção de dados de exemplo

-- Usuários (Senhas: 'admin123', 'estoque123', 'gerente123')
INSERT INTO usuarios (nome, email, senha) VALUES
('Administrador', 'admin@email.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm'),
('Estoquista', 'estoque@email.com', '$2y$10$b.BAE6QoNbR8vG25plp2MeL4e.Iu2.zJev.pS5a2fimxYlf2p2sEW'),
('Gerente', 'gerente@email.com', '$2y$10$w.p.iz.p4u8L.Q3P9XjJ.u0/lJ9lYI3u1c5y8Q.p/x5n6Z1a3b4c');

-- Peças
INSERT INTO pecas (nome, descricao, quantidade_atual, quantidade_minima) VALUES
('Parafuso Sextavado 1/4"', 'Parafuso de aço carbono, rosca UNC.', 150, 20),
('Porca Autotravante 1/4"', 'Porca com anel de nylon para maior fixação.', 200, 30),
('Arruela de Pressão M6', 'Arruela de pressão em aço inoxidável.', 80, 50);

-- Movimentações de Estoque
INSERT INTO movimentacoes_estoque (peca_id, usuario_id, tipo, quantidade, data_movimentacao) VALUES
(1, 1, 'entrada', 150, '2025-11-10 10:00:00'),
(2, 2, 'entrada', 200, '2025-11-10 11:30:00'),
(3, 1, 'entrada', 80, '2025-11-11 09:00:00');
