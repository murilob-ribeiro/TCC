<?php
$tituloPagina = "Loja";
$mostrarBanner = true;

require_once __DIR__ . '/includes/header.php';

// -------------------------------------------------------------
// Busca as peças (com filtro de busca opcional pela caixa de texto)
// -------------------------------------------------------------
if ($termoBusca !== '') {
    $like = '%' . $termoBusca . '%';
    $stmt = $mysql->con->prepare("SELECT * FROM produtos WHERE nome LIKE ? ORDER BY criado_em DESC");
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $produtos = $stmt->get_result();
} else {
    $produtos = $mysql->con->query("SELECT * FROM produtos ORDER BY criado_em DESC");
}

// -------------------------------------------------------------
// Carrega os IDs favoritados pelo usuário logado, pra já marcar
// os corações certos sem precisar de uma consulta por produto.
// -------------------------------------------------------------
$favoritosUsuario = [];
if ($logado) {
    $stmtFav = $mysql->con->prepare("SELECT produto_id FROM favoritos WHERE usuario_id = ?");
    $stmtFav->bind_param("i", $usuarioId);
    $stmtFav->execute();
    $resFav = $stmtFav->get_result();
    while ($linha = $resFav->fetch_assoc()) {
        $favoritosUsuario[] = (int) $linha['produto_id'];
    }
    $stmtFav->close();
}
?>



<div class="titulo-secao">
    <h2><?php echo $termoBusca !== '' ? 'Resultados' : 'Novidades'; ?></h2>
    <div class="traco"></div>
</div>

<?php if ($termoBusca !== ''): ?>
<p class="resultado-busca">
    Mostrando resultados para "<strong><?php echo htmlspecialchars($termoBusca); ?></strong>" —
    <a href="index.php">limpar busca</a>
</p>
<?php endif; ?>

<?php if ($produtos && $produtos->num_rows > 0): ?>
<div class="grid-produtos">
    <?php while ($dados = $produtos->fetch_assoc()):
        $esgotado = $dados['status'] === 'indisponivel';
        $favoritado = in_array((int) $dados['id'], $favoritosUsuario, true);
    ?>
    <div class="produto-card<?php echo $esgotado ? ' indisponivel' : ''; ?>">
        <button class="favorito-btn<?php echo $favoritado ? ' ativo' : ''; ?>" data-id="<?php echo (int) $dados['id']; ?>" title="Favoritar">
            <?php echo $favoritado ? '&#9829;' : '&#9825;'; ?>
        </button>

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
    <div class="simbolo">&#10022;</div>
    <h3>Nenhuma peça encontrada</h3>
    <p><?php echo $termoBusca !== '' ? 'Tente buscar por outro termo.' : 'Em breve novas peças chegam por aqui.'; ?></p>
    <?php if ($termoBusca !== ''): ?><a class="botao" href="index.php">Ver todas as peças</a><?php endif; ?>
</div>
<?php endif; ?>

<?php
$mysql->fechar();
require_once __DIR__ . '/includes/footer.php';
?>
