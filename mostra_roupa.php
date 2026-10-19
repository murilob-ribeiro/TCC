<?php
$tituloPagina = "Produto";
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$produto = null;
if ($id > 0) {
    $stmt = $mysql->con->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $produto = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// esse produto já é favorito do usuário logado?
$favoritado = false;
if ($produto && $logado) {
    $stmt = $mysql->con->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND produto_id = ?");
    $stmt->bind_param("ii", $usuarioId, $id);
    $stmt->execute();
    $favoritado = (bool) $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$mysql->fechar();
?>

<?php if (!$produto): ?>
    <div class="estado-vazio">
        <div class="simbolo">&#10022;</div>
        <h3>Peça não encontrada</h3>
        <p>Essa peça pode já ter sido removida ou o link está incorreto.</p>
        <a class="botao" href="index.php">Voltar para a loja</a>
    </div>
<?php else:
    $esgotado = $produto['status'] === 'indisponivel';
    $mensagemZap = "Olá! Tenho interesse na peça \"" . $produto['nome'] . "\" (R$ " . number_format((float) $produto['preco'], 2, ',', '.') . ") que vi no site.";
    $linkZap = "https://wa.me/" . $numeroWhatsapp . "?text=" . rawurlencode($mensagemZap);
?>
    <div class="detalhe-produto">
        <div class="detalhe-imagem<?php echo $esgotado ? ' indisponivel' : ''; ?>">
            <img src="../uploads/<?php echo htmlspecialchars($produto['foto']); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
            <?php if ($esgotado): ?><span class="tag-esgotado">Esgotado</span><?php endif; ?>
        </div>

        <div class="detalhe-info">
            <a class="voltar" href="index.php">&larr; Voltar para a loja</a>
            <h1><?php echo htmlspecialchars($produto['nome']); ?></h1>
            <div class="detalhe-preco">R$ <?php echo number_format((float) $produto['preco'], 2, ',', '.'); ?></div>

            <div class="detalhe-chips">
                <span class="chip">Tamanho: <?php echo htmlspecialchars($produto['tamanho']); ?></span>
                <span class="chip<?php echo $esgotado ? '' : ' disponivel'; ?>">
                    <?php echo $esgotado ? 'Esgotado' : 'Disponível'; ?>
                </span>
            </div>

            <?php if (!empty($produto['descricao'])): ?>
                <p class="detalhe-descricao"><?php echo nl2br(htmlspecialchars($produto['descricao'])); ?></p>
            <?php endif; ?>

            <div class="detalhe-acoes">
                <?php if ($esgotado): ?>
                    <span class="botao desabilitado">Peça esgotada</span>
                <?php else: ?>
                    <a class="botao" href="<?php echo $linkZap; ?>" target="_blank" rel="noopener">&#9993; Falar no WhatsApp</a>
                <?php endif; ?>

                <button class="favorito-btn<?php echo $favoritado ? ' ativo' : ''; ?>" data-id="<?php echo (int) $produto['id']; ?>" data-pagina="produto" title="Favoritar">
                    <?php echo $favoritado ? '&#9829;' : '&#9825;'; ?>
                </button>
            </div>

            <p class="aviso-contato">Peças do brechó são únicas — a compra é feita diretamente com a gente pelo WhatsApp.</p>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
