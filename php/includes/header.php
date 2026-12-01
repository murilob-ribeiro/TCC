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

// nome mostrado no menu do coração ("Olá, nome").
// Se a sessão ainda não tem o nome (login feito antes desta mudança), busca no banco.
$nomeUsuario = '';
if ($logado) {
    if (!empty($_SESSION['nome'])) {
        $nomeUsuario = $_SESSION['nome'];
    } else {
        $stmtNome = $mysql->con->prepare("SELECT nome FROM usuarios WHERE id = ?");
        $stmtNome->bind_param("i", $usuarioId);
        $stmtNome->execute();
        $linhaNome = $stmtNome->get_result()->fetch_assoc();
        $stmtNome->close();
        $nomeUsuario = $linhaNome['nome'] ?? '';
        $_SESSION['nome'] = $nomeUsuario;
    }
}
// primeiro nome (para o "Olá") e inicial (para o círculo do menu)
$primeiroNome = $nomeUsuario !== '' ? explode(' ', trim($nomeUsuario))[0] : 'você';
$inicialNome  = $nomeUsuario !== '' ? mb_strtoupper(mb_substr($nomeUsuario, 0, 1)) : '?';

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
<link rel="stylesheet" href="../css/estilo.css?v=<?php echo @filemtime(__DIR__ . '/../../css/estilo.css'); ?>">
<link rel="stylesheet" href="../css/menu_perfil.css?v=<?php echo @filemtime(__DIR__ . '/../../css/menu_perfil.css'); ?>">
</head>
<body>
    
<header class="site-header">
    <div class="topbar">
        <div class="topbar-lado esquerda"></div>

        <form class="busca-form" action="index.php" method="get">
            <div class="busca-caixa">
                <input type="text" name="q" placeholder="O que você está procurando?" value="<?php echo htmlspecialchars($termoBusca); ?>">
               <button type="submit" aria-label="Buscar" class="botao-lupa">
    <svg
        xmlns="http://www.w3.org/2000/svg"
        width="22"
        height="22"
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        stroke-width="3"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
    >
        <circle cx="10.5" cy="10.5" r="6.5"></circle>
        <line x1="15.5" y1="15.5" x2="21" y2="21"></line>
    </svg>
</button>
            </div>
        </form>
        <div class="topbar-lado direita">
            <?php if ($logado): ?>
                <!-- MENU DO PERFIL: o coração abre uma janelinha no canto -->
                <div class="menu-perfil" id="menuPerfil">
                    <button type="button" class="icone-favoritos menu-perfil-botao" id="menuPerfilBotao"
                            aria-haspopup="true" aria-expanded="false" aria-controls="menuPerfilJanela"
                            title="Minha conta">&#9825;</button>

                    <div class="menu-perfil-janela" id="menuPerfilJanela" role="menu" hidden style="display:none">
                        <div class="menu-perfil-topo">
                            <div class="menu-perfil-avatar"><?php echo htmlspecialchars($inicialNome); ?></div>
                            <div class="menu-perfil-texto">
                                <span class="menu-perfil-saudacao">Olá,</span>
                                <span class="menu-perfil-nome"><?php echo htmlspecialchars($primeiroNome); ?>!</span>
                                <?php if ($nivel === 'dona'): ?>
                                    <span class="menu-perfil-selo">Administradora</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <nav class="menu-perfil-lista">
                            <a class="menu-perfil-item" role="menuitem" href="favoritos.php">
                                <span class="menu-perfil-icone">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5s-7.5-4.6-9.3-9.3C1.4 7.8 3.7 4.5 7 4.5c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 3.3 0 5.6 3.3 4.3 6.7-1.8 4.7-9.3 9.3-9.3 9.3z"/></svg>
                                </span>
                                <span>
                                    <strong>Favoritos</strong>
                                    <small>As peças que você amou</small>
                                </span>
                            </a>

                            <?php if ($nivel === 'dona'): ?>
                                <a class="menu-perfil-item" role="menuitem" href="../html/tela_dona.php">
                                    <span class="menu-perfil-icone">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                                    </span>
                                    <span>
                                        <strong>Painel</strong>
                                        <small>Cadastrar e gerenciar peças</small>
                                    </span>
                                </a>
                            <?php endif; ?>

                            <a class="menu-perfil-item menu-perfil-sair" role="menuitem" href="logout.php">
                                <span class="menu-perfil-icone">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4.5H6A1.5 1.5 0 0 0 4.5 6v12A1.5 1.5 0 0 0 6 19.5h3"/><path d="M16 8l4 4-4 4"/><path d="M20 12H9.5"/></svg>
                                </span>
                                <span>
                                    <strong>Sair</strong>
                                    <small>Sair da Conta</small>
                                </span>
                            </a>
                        </nav>
                    </div>
                </div>
            <?php else: ?>
                <a class="link-conta" href="../html/login.html">Entrar</a>
                <a class="link-conta" href="../html/cadastro.html">Criar conta</a>
                <a class="icone-favoritos" href="favoritos.php" title="Meus favoritos">&#9825;</a>
            <?php endif; ?>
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
