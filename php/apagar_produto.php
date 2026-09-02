<?php
#conexao logica com banco de dados, garantindo que o arquivo seja incluido apenas uma vez
require_once('conexao.php');
	#cria objeto da classe BancodeDados (definido no conexao.php) e chama funcao conecta() garantindo conexao com mySQL
    $mysql = new BancodeDados;
    $mysql->conecta();
$id = $_GET['id'];
#Pega o valor do parâmetro id que veio na URL (ex: pagina.php?id=5). $_GET é um array superglobal do PHP que armazena dados enviados via query string.
$sqlstring = "select * from produtos where id=$id ";
	$query = @mysqli_query($mysql->con, $sqlstring);
	$dados = @mysqli_fetch_array($query);
#Monta uma query SQL que busca o produto com aquele id, executa (mysqli_query) e pega o resultado como array (mysqli_fetch_array).
#O @ na frente suprime mensagens de erro do PHP (não recomendado, porque esconde problemas). Nesse trecho específico, $dados nem chega a ser usado depois — parece um resquício de código (talvez fosse usado pra mostrar o nome do produto deletado, por exemplo).
	$sqlstring = "delete from produtos  where id=$id";
	 $query = @mysqli_query($mysql->con, $sqlstring);
	#Monta e executa a query que efetivamente deleta o produto com aquele id da tabela produtos.
	if($query){
        echo"<script language='javascript' type='text/javascript'>alert('Deletou  com sucesso!');window.location.href='produto_cadastrado.php'</script>";
        }else{
          echo"<script language='javascript' type='text/javascript'>alert('N�o foi poss�vel deletar');window.location.href='produto_cadastrado.php'</script>";
        }
	#Se a query executou sem erro ($query é "truthy"), mostra um alerta JavaScript de sucesso e redireciona pra produto_cadastrado.php. Se falhou, mostra alerta de erro e redireciona do mesmo jeito.

#Intuito geral do arquivo: é uma página de "excluir produto" — recebe um ID via URL, busca o produto (sem usar o resultado, na prática), deleta do banco, e informa o usuário via alert() do navegador.
?>
