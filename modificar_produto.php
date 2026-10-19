<?php
require_once __DIR__ . '/includes/auth_dona.php';
require_once __DIR__ . '/conexao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: produto_cadastrado.php');
    exit;
}

$mysql = new BancodeDados();
$mysql->conecta();

$erro    = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $tamanho   = trim($_POST['tamanho'] ?? '');
    $preco     = str_replace(',', '.', $_POST['preco'] ?? '0');
    $status    = $_POST['status'] ?? 'disponivel';

    if ($nome === '' || $tamanho === '' || !is_numeric($preco)) {
        $erro = 'Preencha nome, tamanho e um preço válido.';
    } else {
        $novaFoto = null;

        // troca de foto é opcional — só processa se veio um arquivo novo
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $novaFoto = uniqid('prod_') . '.' . $extensao;
            move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/../uploads/' . $novaFoto);
        }

        if ($novaFoto) {
            $stmt = $mysql->con->prepare("UPDATE produtos SET nome=?, descricao=?, tamanho=?, preco=?, status=?, foto=? WHERE id=?");
            $stmt->bind_param("ssssssi", $nome, $descricao, $tamanho, $preco, $status, $novaFoto, $id);
        } else {
            $stmt = $mysql->con->prepare("UPDATE produtos SET nome=?, descricao=?, tamanho=?, preco=?, status=? WHERE id=?");
            $stmt->bind_param("sssssi", $nome, $descricao, $tamanho, $preco, $status, $id);
        }

        $stmt->execute();
        $stmt->close();
        $sucesso = 'Peça atualizada com sucesso!';
    }
}

$stmt = $mysql->con->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$produto) {
    $mysql->fechar();
    header('Location: produto_cadastrado.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar peça — Tomie Brechó</title>
<link rel="stylesheet" href="../css/prodcadastrado.css">
</head>
<body>

<div class="painel-header">
    <h1><span>&#10022;</span>Painel Tomie Brechó</h1>
    <nav class="painel-nav">
        <a href="produto_cadastrado.php">Voltar</a>
        <a href="logout.php">Sair</a>
    </nav>
</div>

<div class="painel-conteudo">

    <?php if ($erro): ?><div class="mensagem-flash erro"><?php echo htmlspecialchars($erro); ?></div><?php endif; ?>
    <?php if ($sucesso): ?><div class="mensagem-flash sucesso"><?php echo htmlspecialchars($sucesso); ?></div><?php endif; ?>

    <div class="form-wrap">
        <h2>Editar peça</h2>

        <div class="foto-atual">
            <img src="../uploads/<?php echo htmlspecialchars($produto['foto']); ?>" alt="">
            <span>Foto atual — envie uma nova abaixo só se quiser trocar.</span>
        </div>

        <form action="modificar_produto.php?id=<?php echo (int) $produto['id']; ?>" method="post" enctype="multipart/form-data">
            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
            </div>

            <div class="campo">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea>
            </div>

            <div class="campo-linha">
                <div class="campo">
                    <label for="tamanho">Tamanho</label>
                    <input type="text" id="tamanho" name="tamanho" value="<?php echo htmlspecialchars($produto['tamanho']); ?>" required>
                </div>
                <div class="campo">
                    <label for="preco">Preço (R$)</label>
                    <input type="number" step="0.01" min="0" id="preco" name="preco" value="<?php echo htmlspecialchars($produto['preco']); ?>" required>
                </div>
            </div>

            <div class="campo">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="disponivel" <?php echo $produto['status'] === 'disponivel' ? 'selected' : ''; ?>>Disponível</option>
                    <option value="indisponivel" <?php echo $produto['status'] === 'indisponivel' ? 'selected' : ''; ?>>Esgotado</option>
                </select>
            </div>

            <div class="campo">
                <label for="foto">Trocar foto (opcional)</label>
                <input type="file" id="foto" name="foto" accept="image/*">
            </div>

            <div class="form-acoes">
                <button class="botao" type="submit">Salvar alterações</button>
                <a class="botao secundario" href="produto_cadastrado.php">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php $mysql->fechar(); ?>
<script src="../js/confirmar_logout.js"></script>
</body>
</html>
