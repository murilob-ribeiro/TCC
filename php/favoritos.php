<html>
    <head>
        <!-- importa o arquivo de estilos (CSS) usado em todo o site -->
        <link rel="stylesheet" href="../css/estilo.css">
    </head>
    <body>
        <!-- cabeçalho fixo do site, presente em todas as páginas -->
        <div class="header">
            <!-- logo/nome da loja, que também funciona como link pra home -->
            <a href="index.php"><h1>TOMIE BRECHÓ</h1></a>
            <a href="lancamentos.php">Lançamentos</a>
            <a href="Contato">Contato</a>
            <button><a href="index.php">voltar</a></button>

            <?php 
                session_start(); // inicia/retoma a sessão do usuário (necessário pra usar $_SESSION)

                // verifica se o usuário está logado checando a variável de sessão 'log'
                if (isset($_SESSION['log']) && $_SESSION['log'] == "ativo"){
                    // se está logado, mostra o link de "Sair" (logout)
                    echo "<a href='logout.php'>Sair</a>";
                } else {    
                    // se não está logado, define 'log' como desativado (garante que a variável exista)
                    $_SESSION['log'] = 'desativado';  
                    // e mostra os links de "Entrar" e "Criar conta"
                    echo "<a href='../html/login.html'>Entrar</a><br>";  
                    echo "<a href='../html/cadastro.html'>Criar conta</a>";    
                }
            ?> 
        </div>
        <hr class="linha">

        <!-- área principal da página, onde a lista de favoritos vai ser exibida -->
        <div class="conteudo">
<?php
require_once("conexao.php"); // importa a classe de conexão com o banco
$mysql = new BancodeDados;
$mysql->conecta(); // abre a conexão com o MySQL

// checa se existe um usuário logado (id salvo na sessão)
if (!isset($_SESSION['id'])) {
    // se não tem id de usuário na sessão, não deixa ver a página de favoritos
    echo "<h2>Você precisa estar logado para ver seus favoritos.</h2>";
} else {
    $id_usuario = $_SESSION['id'];

    // busca todos os produtos favoritados pelo usuário logado,
    // unindo (INNER JOIN) a tabela 'favoritos' com a tabela 'produtos'
    // pra trazer os dados completos de cada produto favoritado
    $sqlstring = "
        SELECT produtos.*
        FROM favoritos
        INNER JOIN produtos 
        ON favoritos.produto_id = produtos.id
        WHERE favoritos.usuario_id = $id_usuario
    ";
    $query = mysqli_query($mysql->con, $sqlstring);

    // percorre cada produto retornado e monta o HTML de exibição (card do produto)
    while ($dados = mysqli_fetch_array($query)) {
        echo "
        <div class='produto'>
            <a href='mostra_roupa.php?id=".$dados['id']."'>
                <div class='imagem-produto'>
                    <img src='../uploads/".$dados['foto']."' alt='".$dados['nome']."'>
                </div>
                <div class='nome-produto'>
                    ".$dados['nome']."
                </div>
                <div class='preco'>
                    R$ ".number_format($dados['preco'], 2, ',', '.')."
                </div>
            </a>
        </div>
        ";
    }
}

$mysql->fechar(); // fecha a conexão com o banco depois de terminar as consultas
?>
