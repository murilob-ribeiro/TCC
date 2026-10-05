
<?php
/**
 * Cabeçalho compartilhado pelas páginas do CLIENTE
 * (index.php, favoritos.php, mostra_roupa.php).
 *
 * Faz: inicia a sessão, conecta ao banco (variável $mysql fica
 * disponível pra página que incluiu este arquivo) e imprime o
 * <head>, o header com busca/login/favoritos e o menu.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../conexao.php';

$mysql = new BancodeDados();
$mysql->conecta();

// usuário logado?
$logado    = isset($_SESSION['log']) && $_SESSION['log'] === 'ativo';
$usuarioId = $logado ? (int) ($_SESSION['id'] ?? 0) : 0;
$nivel     = $logado ? ($_SESSION['nivel'] ?? '') : '';

// termo de busca (mantém preenchido na caixa de pesquisa)
$termoBusca = isset($_GET['q']) ? trim($_GET['q']) : '';

// número de WhatsApp da loja (usado no botão de contato)
$numeroWhatsapp = "5511999999999"; // TODO: trocar pelo número real da dona
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($tituloPagina) ? htmlspecialchars($tituloPagina) . ' — ' : ''; ?>Tomie Brechó</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>
    
<header class="site-header">
    <div class="topbar">
        <div class="topbar-lado esquerda"></div>

        <form class="busca-form" action="index.php" method="get">
            <div class="busca-caixa">
                <input type="text" name="q" placeholder="O que você está procurando?" value="<?php echo htmlspecialchars($termoBusca); ?>">
                <button type="submit" aria-label="Buscar"><img class="img" src="../img/lupa2.png"></button>
            </div>
        </form>
        <div class="topbar-lado direita">
            <?php if ($logado): ?>
                <?php if ($nivel === 'dona'): ?>
                    <a class="link-conta" href="../html/tela_dona.php">Painel</a>
                <?php endif; ?>
                <a class="link-conta" href="logout.php">Sair</a>
            <?php else: ?>
                <a class="link-conta" href="../html/login.html">Entrar</a>
                <a class="link-conta" href="../html/cadastro.html">Criar conta</a>
            <?php endif; ?>
            <a class="icone-favoritos" href="favoritos.php" title="Meus favoritos">&#9825;</a>
        </div>
    </div>
                
    <div class="marca">
        <span class="estrela">&#10022; &#10022; &#10022;</span>
        <h1>Tomie Brechó</h1>
        <span class="tagline"></span>
    </div>


<?php if (!empty($mostrarBanner)): ?>

<section class="banner-site">
    <img src="../img/banner.jpeg" alt="Moda alternativa">
</section>

<?php endif; ?>

    <nav class="nav-categorias">
        <a href="index.php">Lançamentos</a>
        <a href="index.php?q=vestido">Vestidos</a>
        <a href="index.php?q=saia">Saias</a>
        <a href="index.php?q=conjunto">Conjuntos</a>
        <a href="https://wa.me/<?php echo $numeroWhatsapp; ?>" target="_blank" rel="noopener">Contato</a>
    </nav>
</header>
<div class="faixa-listrada"></div>
