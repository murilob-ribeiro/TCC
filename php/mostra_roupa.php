<html>
    <head>
<link rel="stylesheet" href="../css/estilo.css">

    </head>
    <body>
        <div class="header">
            <a href="index.php"><h1>TOMIE BRECHÓ</h1></a>
            <a href="lancamentos.php">Lançamentos</a>
            <a href="Contato">Contato</a>
            <button><a href="Favoritos.php">Favoritos</a></button>
            <?php 
                        session_start();
                 if (isset($_SESSION['log']) && $_SESSION['log'] == "ativo"){
    echo "<a href='logout.php'>Sair</a>";
        }else{    
            $_SESSION['log'] = 'desativado';  
    echo"<a href='../html/login.html'>Entrar</a><br>";  
    echo"<a href='../html/cadastro.html'>Criar conta</a>";    
        }?> 
        </div>
        <hr class="linha">
        <div class="conteudo">
           <?php

require_once("conexao.php");
$mysql = new BancodeDados;
$mysql->conecta();
$id = $_GET['id'];
$sqlstring = "select * from produtos where id = $id";
$query = mysqli_query($mysql->con, $sqlstring);
$dados=mysqli_fetch_array($query);

$id_produto = $_GET['id'];

if (isset($_SESSION['id'])) {

    $id_usuario = $_SESSION['id'];

    $sql_favorito = "SELECT * FROM favoritos 
                     WHERE usuario_id = $id_usuario 
                     AND produto_id = $id_produto";

    $query_favorito = mysqli_query($mysql->con, $sql_favorito);

    if (mysqli_num_rows($query_favorito) > 0) {
        echo "<button id='botaoFavorito' class='favoritado' onclick='favoritar()'>♥</button>";
    } else {
        echo "<button id='botaoFavorito' onclick='favoritar()'>♡</button>";
    }

} else {

    echo "<button id='botaoFavorito' onclick='naoLogado()'>♡</button>";

}
?>
<script>
function naoLogado() {
    alert("Você precisa estar logado para favoritar um produto!");
}
function favoritar($id) {
    fetch("favoritar_produto.php?id=" + <?php echo $id; ?>)
        .then(response => response.text())
        .then(resultado => {
            console.log("Resposta do PHP:", resultado);
            let botao = document.getElementById("botaoFavorito");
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
echo"<div><img src='../uploads/".$dados['foto']."' alt='".$dados['foto']."'></div>";
echo"<h1>".$dados['nome']."</h1>";
echo"<p>".$dados['descricao']."</p>";
echo"<h1>".$dados['tamanho']."</h1>";
echo "<h1>".$dados['preco']."</h1>";
echo "<h1>".$dados['status']."</h1>";
echo "<a href='index.php'>voltar</a>";
