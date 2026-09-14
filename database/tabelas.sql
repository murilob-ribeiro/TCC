-- CRIA BANCO DE DADOS DO BRECHÓ, CASO NÃO EXISTA
CREATE DATABASE IF NOT EXISTS brecho;
USE brecho;
 
-- CRIA TABELA DOS USUÁRIOS (CLIENTES E DONA)
CREATE TABLE IF NOT EXISTS  usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NULL,
    foto VARCHAR(255) NOT NULL,
    nivel ENUM('cliente', 'dona') DEFAULT 'cliente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABELA DE PRODUTOS (PEÇAS DO BRECHÓ)
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    descricao TEXT NULL,
    tamanho TEXT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    foto VARCHAR(255) NOT NULL,
    status ENUM ('disponivel', 'indisponivel') DEFAULT 'disponivel', 
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABELA DE FAVORITOS (RELACIONAMENTO ENTRE USUÁRIO E PRODUTO)
CREATE TABLE IF NOT EXISTS favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL, 
    produto_id INT NOT NULL, 
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
   
    UNIQUE(usuario_id, produto_id),
    
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
);
INSERT INTO usuarios (nome, email, senha, foto, nivel)
VALUES ('adm', 'adm@gmail.com', '$2y$10$UWpr9FuVXVvl4peXW7XfLO3WeRVYgznZBZlaNmGOtqRnhoT1uxgPG', '', 'dona');

INSERT INTO produtos (id, nome, tamanho, preco, foto)
VALUES ('1','Mini Saia','PP','59.99','mini_saia.jpg');
INSERT INTO produtos (id, nome, tamanho, preco, foto)
VALUES ('2','Camiseta','M','49.00','camiseta.jpg');
