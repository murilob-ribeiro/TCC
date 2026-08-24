<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="estilo.css">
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
        </div>
        <hr class="linha">
        <div class="conteudo">
           <?php
        require_once("conexao.php");
        $mysql = new BancodeDados;
        $mysql -> conecta();
        $sqlstring = 'select * from produtos order by nome';
        $query = @mysqli_query($mysql->con, $sqlstring);
	    echo "<table border='1px'>";
	    echo "<tr><th width='30px' align='center'>Id</th><th width='100px'>Nome</th><th width='100px'>tamanho</th><th width='100px'>Descrição</th><th width='100px'>preço</th><th width='100px'>status</th> ";
            while($dados=mysqli_fetch_array($query)){
		echo "<tr>";
		echo "<td align='center'>". $dados['id']."</td>";
		echo "<td align='center'><b>". $dados['nome']."</b></td>";
		echo "<td align='center'><b>". $dados['tamanho']."</b></td>";
		echo  "<td align='center'><b>". $dados['descricao']."</b></td>";
        echo  "<td align='center'><b>". $dados['preco']."</b></td>";
        echo  "<td align='center'><b>". $dados['status']."</b></td>";
        echo "</tr>";
	}
	echo "</table>";

	$mysql->fechar();
           ?> 
        </div>
        <div class="footer">
            
        </div>
    </body>
</html>
