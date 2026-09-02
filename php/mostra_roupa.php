<html>
    <head>
        <!-- importa o CSS geral do site -->
        <link rel="stylesheet" href="../css/estilo.css">
    </head>
    <body>
        <!-- cabeçalho padrão, repetido em todas as páginas -->
        <div class="header">
            <a href="index.php"><h1>TOMIE BRECHÓ</h1></a>
            <a href="lancamentos.php">Lançamentos</a>
            <a href="Contato">Contato</a>
            <button><a href="Favoritos.php">Favoritos</a></button>
            <?php 
                session_start(); // inicia/retoma a sessão do usuário

                // mostra "Sair" se logado, ou "Entrar"/"Criar conta" se não
                if (isset($_SESSION['log']) && $_SESSION['log'] == "ativo"){
                    echo "<a href='logout.php'>Sair</a>";
                } else {    
                    $_SESSION['log'] = 'desativado';  
                    echo "<a href='../html/login.html'>Entrar</a><br>";  
                    echo "<a href='../html/cadastro.html'>Criar conta</a>";    
                }
            ?> 
        </div>
        <hr class="linha">
        <div class="conteudo">
           <?php
require_once("conexao.php"); // importa a classe de conexão
$mysql = new BancodeDados;
$mysql->conecta(); // conecta ao banco

// pega o id do produto que veio na URL (ex: mostra_roupa.php?id=5)
$id = $_GET['id'];

// busca os dados completos desse produto no banco
$sqlstring = "select * from produtos where id = $id";
$query = mysqli_query($mysql->con, $sqlstring);
$dados = mysqli_fetch_array($query); // guarda o produto encontrado em array associativo

$id_produto = $_GET['id']; // mesma coisa que $id, guardado numa variável separada pra usar mais abaixo

// verifica se existe um usuário logado (id salvo na sessão)
if (isset($_SESSION['id'])) {
    $id_usuario = $_SESSION['id'];

    // verifica se esse usuário já favoritou esse produto específico
    $sql_favorito = "SELECT * FROM favoritos 
                     WHERE usuario_id = $id_usuario 
                     AND produto_id = $id_produto";
    $query_favorito = mysqli_query($mysql->con, $sql_favorito);

    // se já existe favorito, mostra o coração preenchido (♥) e classe 'favoritado'
    // senão, mostra o coração vazio (♡)
    // o onclick chama a função JS favoritar() que faz a requisição pro toggle
    if (mysqli_num_rows($query_favorito) > 0) {
        echo "<button id='botaoFavorito' class='favoritado' onclick='favoritar()'>♥</button>";
    } else {
        echo "<button id='botaoFavorito' onclick='favoritar()'>♡</button>";
    }
} else {
    // se não está logado, o botão só avisa que precisa estar logado (não faz requisição nenhuma)
    echo "<button id='botaoFavorito' onclick='naoLogado()'>♡</button>";
}
?>
<script>
// exibe um alerta simples pedindo login, chamado quando usuário deslogado clica no coração
function naoLogado() {
    alert("Você precisa estar logado para favoritar um produto!");
}

// função chamada ao clicar no botão de favoritar (usuário logado)
// faz uma requisição pro favoritar_produto.php, que faz o toggle no banco (ver arquivo anterior)
function favoritar($id) {
    fetch("favoritar_produto.php?id=" + <?php echo $id; ?>)
        .then(response => response.text())
        .then(resultado => {
            console.log("Resposta do PHP:", resultado);
            let botao = document.getElementById("botaoFavorito");
            // atualiza o ícone do coração de acordo com a resposta do PHP,
            // sem precisar recarregar a página
            if (resultado.trim() == "favoritado") {
                botao.innerHTML = "♥";
                botao.classList.add("favoritado");
            } 
            else if (resultado.trim() == "desfavoritado") {
                botao.innerHTML = "♡";
                botao.classList.remove("favoritado");
            } 
            else {
                console.log("Resposta inesperada:", resultado);
            }
        })
        .catch(erro => {
            console.log("Erro:", erro);
        });
    }
</script>
<?php
// exibe os detalhes do produto na tela: foto, nome, descrição, tamanho, preço e status
echo "<div><img src='../uploads/".$dados['foto']."' alt='".$dados['foto']."'></div>";
echo "<h1>".$dados['nome']."</h1>";
echo "<p>".$dados['descricao']."</p>";
echo "<h1>".$dados['tamanho']."</h1>";
echo "<h1>".$dados['preco']."</h1>";
echo "<h1>".$dados['status']."</h1>";
echo "<a href='index.php'>voltar</a>";
