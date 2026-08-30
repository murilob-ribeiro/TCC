<html>
    <head>
<link rel="stylesheet" href="../css/estilo.css">
    </head>
    <body>
        <div class="header">
            <a href="index.php"><h1>TOMIE BRECHÓ</h1></a>
            <a href="lancamentos.php">Lançamentos</a>
            <a href="Contato">Contato</a>
            <button><a href="index.php">voltar</a></button>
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


if (!isset($_SESSION['id'])) {

    echo "<h2>Você precisa estar logado para ver seus favoritos.</h2>";

} else {

    $id_usuario = $_SESSION['id'];

    $sqlstring = "
        SELECT produtos.*
        FROM favoritos
        INNER JOIN produtos 
        ON favoritos.produto_id = produtos.id
        WHERE favoritos.usuario_id = $id_usuario
    ";

    $query = mysqli_query($mysql->con, $sqlstring);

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
$mysql->fechar();

?>
