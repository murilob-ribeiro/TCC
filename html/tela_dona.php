<?php require_once __DIR__ . '/../php/includes/auth_dona.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastrar peça — Tomie Brechó</title>
<link rel="stylesheet" href="../css/prodcadastrado.css">
</head>
<body>

<div class="painel-header">
    <h1><span>&#10022;</span>Painel Tomie Brechó</h1>
    <nav class="painel-nav">
        <a href="../php/produto_cadastrado.php">Produtos cadastrados</a>
        <a href="../php/index.php">Ver loja</a>
        <a href="../php/logout.php">Sair</a>
    </nav>
</div>

<div class="painel-conteudo">
    <div class="form-wrap">
        <h2>Cadastrar nova peça</h2>
        <form action="../php/cadastrar_produto.php" method="post" enctype="multipart/form-data">
            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" required></div>
            <div class="campo">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" placeholder="Estado de conservação, medidas, detalhes..."></textarea></div>
            <div class="campo-linha">
                <div class="campo">
                    <label for="tamanho">Tamanho</label>
                    <input type="text" id="tamanho" name="tamanho" placeholder="P, M, G, 38, Único..." required></div>
                <div class="campo">
                    <label for="preco">Preço (R$)</label>
                    <input type="number" step="0.01" min="0" id="preco" name="preco" required></div></div>
            <div class="campo">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="disponivel">Disponível</option><option value="indisponivel">Indisponível</option></select>
            </div>
            <div class="campo">
                <label for="foto">Foto</label>
                <input type="file" id="foto" name="foto" accept="image/*" required>
            </div>
            <div class="form-acoes">
                <button class="botao" type="submit">Cadastrar peça</button>
            </div>
        </form>
    </div>
</div>

<script src="../js/confirmar_logout.js"></script>
</body>
</html>
