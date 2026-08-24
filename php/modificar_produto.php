
<html>
	<head>
		 
	</head>
<body>
    <?php
      session_start();
require_once("conexao.php");
$mysql = new BancodeDados;
$mysql->conecta();
$id = $_GET['id'];
$nome = $_GET['nome'];
$sqlstring = "SELECT * FROM produtos WHERE id = $id";
$query = mysqli_query($mysql->con, $sqlstring);
$dados = mysqli_fetch_array($query);
echo "Modificar Peça ID:".$dados['id'];
echo "<br>NOME: ".$dados['nome'];

echo "<form name='nome' action='' method='POST'>";
echo "<p>Nome:<input type='text' name='nome'><input type='submit' name='mudar' value='alterar'>";
echo "</form>";
echo "<form name='descricao' action='' method='POST'><br>";
echo "<p>Descrição:<input type='text' name='descricao'><input type='submit' name='mudar' value='alterar'>";
echo "</form>";
echo "<form name='tamanho' action='' method='POST'><br>";
echo "<p>Tamanho:<input type='' name=''><input type='submit' name='mudar' value='alterar'>";
echo "</form>";
echo "<form name='preco' action='' method='POST'><br>";
echo "<p>Preço:<input type='' name=''><input type='submit' name='mudar' value='alterar'>";
echo "</form>";
echo "<form name='status' action='' method='POST'><br>";
echo "<p>Status:";
echo "</form>";



