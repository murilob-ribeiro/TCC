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

INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Casaco Rosa + Pelinhos e Capuz','nova! Sem avarias! Aperta no corpo / super delicada e cheio de detalhes','P','60,00','casacoRosa.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Casaco Preto + Gola Alta','Novo / estica e cola no corpo','P','34,00','prod_6afa7b97ed1ca.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Top Vinho de Ziper','Novo / um pouco de bojo','P','30,00','prod_6afa7c0aa3758.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Gola Alta Preta + Manga Longa','Sem Avarias','M','33,00','prod_6afa7c8a5cba7.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Casaco De Malha Bege','Novo / Ótimo','M/G','44,00','prod_6afa7ce310d1c.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Blusa Preta Dark + Fite e Detalhes','Nova! Sem avarias / caimento ótimo no corpo / tecido grosso resistente mas não faz calor','P','45,00','prod_6afa7dae8f8f1.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Blusinha Dark + zíper ao lado','Nova! Sem avarias / aperta no corpo','M','40,00','prod_6afa7ec8578bf.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Blusa Preta + Fendas na Cintura + Manga Flayer','ótima / sem avarias','M','38,00','prod_6afa825b2f5a8.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Mini Short Preto','ótimo / Sem avarias / curto','P','38,00','prod_6afa853ba3b64.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Blusa / Vestido Preto','Bom / um pouco de bojo','P/M','25,00','prod_6afa8163bab0d.jpeg');
INSERT INTO produtos (nome, descricao, tamanho, preco, foto)
VALUES ('Mini Short Preto alfaiataria','Novo!','P/PP','23,00','WhatsApp Image 2026-11-16 at 00.28.51.jpeg');

