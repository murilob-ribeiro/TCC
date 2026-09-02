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

##conexao logica com banco de dados, garantindo que o arquivo seja incluido apenas uma vez
require_once("conexao.php");

##cria objeto da classe BancodeDados (definido no conexao.php) e chama funcao conecta() garantindo conexao com mySQL
$mysql = new BancodeDados;
$mysql->conecta();

#busca dados da tabela produtos em ordem alfabetica
$sqlstring = "SELECT * FROM produtos ORDER BY nome";
$query = mysqli_query($mysql->con, $sqlstring);

#pega um produto por vez do resultado da consulta e coloca na variavel dados, enquanto ouver produtos, while continua rodando (como um loop... tipo um while loop...hahahaha)
while($dados = mysqli_fetch_array($query)){

 # Para cada produto encontrado, ele imprime uma <div class='produto'> com um link (<a>) apontando para mostra_roupa.php?id=..., contendo foto nome e preço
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

#fecha conexao com mysql e embaixo rodape
$mysql->fechar();

?>
        </div>
        <div class="footer">
            
        </div>
    </body>
</html>
