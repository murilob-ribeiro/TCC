<html>
    <head>
<link rel="stylesheet" href="../css/estilo.css">
    </head>
    <body>
        <div class="header">
            TOMIE BRECHÓ
            <a href="Lançamentos">Lançamentos</a>
            <a href="Vestidos">Vestidos</a>
            <a href="Saias">Saias</a>
            <a href="Conjuntos">Conjuntos</a>
            <a href="Contato">Contato</a>
            <button href="Favoritos">Favoritos</button>
            <?php 
                        session_start();
                  if ($_SESSION['log'] == "ativo"){
    echo "<a href='logout.php'>Sair</a>";
        }else{      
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

$sqlstring = "SELECT * FROM produtos ORDER BY nome";
$query = mysqli_query($mysql->con, $sqlstring);

while($dados = mysqli_fetch_array($query)){

    echo "
    <div class='produto'>

        <div class='favorito'>
            ♡
        </div>

        <div class='imagem-produto'>
            <img src='../img/roupa.png' alt='".$dados['nome']."'>
        </div>

        <div class='nome-produto'>
            ".$dados['nome']."
        </div>

        <div class='preco'>
            R$ ".number_format($dados['preco'], 2, ',', '.')."
        </div>

    </div>
    ";
}

$mysql->fechar();

?>

        </div>
        <div class="footer">
            
        </div>
    </body>
</html>
