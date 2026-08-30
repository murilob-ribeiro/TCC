<?php
require_once('conexao.php');
    $mysql = new BancodeDados;
    $mysql->conecta();
$id = $_GET['id'];
$sqlstring = "select * from produtos where id=$id ";
	$query = @mysqli_query($mysql->con, $sqlstring);
	$dados = @mysqli_fetch_array($query);

	$sqlstring = "delete from produtos  where id=$id";
	 $query = @mysqli_query($mysql->con, $sqlstring);
	if($query){
        echo"<script language='javascript' type='text/javascript'>alert('Deletou  com sucesso!');window.location.href='produto_cadastrado.php'</script>";
        }else{
          echo"<script language='javascript' type='text/javascript'>alert('N�o foi poss�vel deletar');window.location.href='produto_cadastrado.php'</script>";
        }

?>
