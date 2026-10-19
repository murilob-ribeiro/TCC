<?php
require_once __DIR__ . '/includes/auth_dona.php';
require_once __DIR__ . '/conexao.php';

$mysql = new BancodeDados();
$mysql->conecta();

$total        = (int) $mysql->con->query("SELECT COUNT(*) c FROM produtos")->fetch_assoc()['c'];
$disponiveis  = (int) $mysql->con->query("SELECT COUNT(*) c FROM produtos WHERE status = 'disponivel'")->fetch_assoc()['c'];
$esgotados    = (int) $mysql->con->query("SELECT COUNT(*) c FROM produtos WHERE status = 'indisponivel'")->fetch_assoc()['c'];

$produtos = $mysql->con->query("SELECT * FROM produtos ORDER BY criado_em DESC");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produtos cadastrados — Tomie Brechó</title>
<link rel="stylesheet" href="../css/prodcadastrado.css">
</head>
<body>

<div class="painel-header">
    <h1><span>&#10022;</span>Painel Tomie Brechó</h1>
    <nav class="painel-nav">
        <a href="../html/tela_dona.php">+ Novo produto</a>
        <a href="index.php">Ver loja</a>
        <a href="logout.php">Sair</a>
    </nav>
</div>

<div class="painel-stats">
    <div class="stat-card">
        <div class="numero"><?php echo $total; ?></div>
        <div class="rotulo">Peças cadastradas</div>
    </div>
    <div class="stat-card">
        <div class="numero"><?php echo $disponiveis; ?></div>
        <div class="rotulo">Disponíveis</div>
    </div>
    <div class="stat-card">
        <div class="numero"><?php echo $esgotados; ?></div>
        <div class="rotulo">Esgotadas</div>
    </div>
</div>

<div class="painel-conteudo">
<?php if ($produtos && $produtos->num_rows > 0): ?>
    <div class="tabela-wrap">
        <table class="tabela-produtos">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Tamanho</th>
                    <th>Preço</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($dados = $produtos->fetch_assoc()):
                    $disponivel = $dados['status'] === 'disponivel';
                ?>
                <tr>
                    <td><img class="miniatura-produto" src="../uploads/<?php echo htmlspecialchars($dados['foto']); ?>" alt=""></td>
                    <td><b><?php echo htmlspecialchars($dados['nome']); ?></b></td>
                    <td><?php echo htmlspecialchars($dados['tamanho']); ?></td>
                    <td>R$ <?php echo number_format((float) $dados['preco'], 2, ',', '.'); ?></td>
                    <td>
                        <span class="pill-status <?php echo $disponivel ? 'disponivel' : 'indisponivel'; ?>">
                            <?php echo $disponivel ? 'Disponível' : 'Esgotado'; ?>
                        </span>
                    </td>
                    <td>
                        <div class="acoes-tabela">
                            <a class="icone-acao" href="modificar_produto.php?id=<?php echo (int) $dados['id']; ?>" title="Editar">&#9998;</a>
                            <a class="icone-acao" href="apagar_produto.php?id=<?php echo (int) $dados['id']; ?>" title="Apagar" onclick="return confirm('Apagar esta peça permanentemente? Essa ação não pode ser desfeita.');">&#128465;</a>
                            <form class="form-status-inline" action="alternar_status.php" method="post">
                                <input type="hidden" name="id" value="<?php echo (int) $dados['id']; ?>">
                                <input type="hidden" name="novo_status" value="<?php echo $disponivel ? 'indisponivel' : 'disponivel'; ?>">
                                <button type="submit"><?php echo $disponivel ? 'Marcar esgotado' : 'Marcar disponível'; ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="tabela-vazia">Nenhuma peça cadastrada ainda. <a href="../html/tela_dona.php">Cadastre a primeira!</a></div>
<?php endif; ?>
</div>

<?php $mysql->fechar(); ?>
<script src="../js/confirmar_logout.js"></script>
</body>
</html>
