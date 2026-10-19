<?php
$tituloPagina = "Meus Favoritos";
require_once __DIR__ . '/includes/header.php';

$favoritos = null;
if ($logado) {
    $stmt = $mysql->con->prepare("
        SELECT p.*
        FROM produtos p
        INNER JOIN favoritos f ON f.produto_id = p.id
        WHERE f.usuario_id = ?
        ORDER BY f.criado_em DESC
    ");
    $stmt->bind_param("i", $usuarioId);
    $stmt->execute();
    $favoritos = $stmt->get_result();
    $stmt->close();
}

$mysql->fechar();
?>

<div class="titulo-secao">
    <h2>Meus Favoritos</h2>
    <div class="traco"></div>
</div>

<?php if (!$logado): ?>
    <div class="estado-vazio">
        <div class="simbolo">&#9825;</div>
        <h3>Entre para ver seus favoritos</h3>
        <p>Faça login para guardar as peças que você mais amou.</p>
        <a class="botao" href="../html/login.html">Entrar</a>
    </div>
<?php elseif ($favoritos && $favoritos->num_rows > 0): ?>
    <div class="grid-produtos">
        <?php while ($dados = $favoritos->fetch_assoc()):
            $esgotado = $dados['status'] === 'indisponivel';
        ?>
        <div class="produto-card<?php echo $esgotado ? ' indisponivel' : ''; ?>">
            <button class="favorito-btn ativo" data-id="<?php echo (int) $dados['id']; ?>" data-pagina="favoritos" title="Remover dos favoritos">&#9829;</button>

            <?php if ($esgotado): ?><span class="tag-esgotado">Esgotado</span><?php endif; ?>

            <a class="produto-link" href="mostra_roupa.php?id=<?php echo (int) $dados['id']; ?>">
                <div class="imagem-produto">
                    <img src="../uploads/<?php echo htmlspecialchars($dados['foto']); ?>" alt="<?php echo htmlspecialchars($dados['nome']); ?>">
                </div>
                <div class="info-produto">
                    <div class="nome-produto"><?php echo htmlspecialchars($dados['nome']); ?></div>
                    <div class="linha-info">
                        <span class="tamanho-produto"><?php echo htmlspecialchars($dados['tamanho']); ?></span>
                        <span class="preco-produto">R$ <?php echo number_format((float) $dados['preco'], 2, ',', '.'); ?></span>
                    </div>
                </div>
            </a>
        </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="estado-vazio">
        <div class="simbolo">&#9825;</div>
        <h3>Nenhum favorito ainda</h3>
        <p>Clique no coração das peças que você ama para guardá-las aqui.</p>
        <a class="botao" href="index.php">Ver peças</a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
