 <html>
 <head>
    <link rel="stylesheet" href="../css/prodcadastrado.css">
</head>
<body>
        <div class="header">
    <a href='../html/tela_dona.html'>Voltar para tela de cadastro</a>
    </div>
            <hr class="linha">
        <div class="conteudo">
 <?php
               session_start();
        require_once("conexao.php");
        $mysql = new BancodeDados;
        $mysql -> conecta();   
        $sqlstring = 'select * from produtos order by id ASC';
        $query = @mysqli_query($mysql->con, $sqlstring);
	    echo "<table border='1px'>";
	    echo "<tr><th width='30px' align='center'>Id</th><th width='100px' '>Foto</th><th width='100px'>Nome</th><th width='100px'>Descrição</th><th width='100px'>tamanho</th><th width='100px'>preço</th><th width='100px'>status</th><th width='100px'>Modificar</th><th width='100px'>Apagar</th> ";
            while($dados=mysqli_fetch_array($query)){
		echo "<tr>";
		echo "<td align='center'>". $dados['id']."</td>";
        echo "<td align='center'><img class='foto-produto' src='../uploads/".$dados['foto']."' alt='".$dados['nome']."'></td>";
        echo "<td align='center'><b>". $dados['nome']."</b></td>";
		echo  "<td align='center'><b>". $dados['descricao']."</b></td>";
        echo "<td align='center'><b>". $dados['tamanho']."</b></td>";
        echo  "<td align='center'><b>". $dados['preco']."</b></td>";
        echo  "<td align='center'><b>". $dados['status']."</b></td>";
                echo "<td align='center'><a href='modificar_produto.php?id=".$dados['id']."'><img src='../img/modificar.png' width='30px' height='30px'></a>";
        echo "<td align='center'><a href='apagar_produto.php?id=".$dados['id']."&nome=".$dados['nome']."'><img src='../img/apagar.png' width='30px' height='30px'></a>";
        echo "</tr>";
	}
	echo "</table>";

    ?>

    </body>
    </html>
