<html>
	<head>
	</head>
<body>
    <?php
#inicia a sessao e faz a conexao logica com banco de dados, garantindo que o arquivo seja incluido so uma vez
      session_start();
require_once("conexao.php");
#cria objeto da classe BancodeDados (definido no conexao.php) e chama funcao conecta() garantindo conexao com mySQL
$mysql = new BancodeDados;
$mysql->conecta();
#Pega o valor do parâmetro id que veio na URL (ex: pagina.php?id=5). $_GET é um array superglobal do PHP que armazena dados enviados via query string.
$id = $_GET['id'];
$sqlstring = "SELECT * FROM produtos WHERE id = $id";
#Monta uma query SQL que busca o produto com aquele id, executa (mysqli_query) e pega o resultado como array (mysqli_fetch_array).
$query = mysqli_query($mysql->con, $sqlstring);
$dados = mysqli_fetch_array($query);

#campos dos quais se podem modificar no produto (nome, descricao, tamanho, etc.)
echo "<br>NOME: ".$dados['nome'];

echo "<form name='nome' action='' method='POST'>";
echo "<p>Nome:<input type='text' name='nome'><input type='submit' name='mudarnome' value='alterar'>";
echo "</form>";
echo "<form name='descricao' action='' method='POST'><br>";
echo "<p>Descrição:<input type='text' name='descricao'><input type='submit' name='mudardesc' value='alterar'>";
echo "</form>";
echo "<form name='tamanho' action='' method='POST'><br>";
echo "<p>Tamanho:<input type='text' name='tamanho'><input type='submit' name='mudartamanho' value='alterar'>";
echo "</form>";
echo "<form name='preco' action='' method='POST'><br>";
echo "<p>Preço:<input type='number' step='0.01' min='0' name='preco'><input type='submit' name='mudarpreco' value='alterar'>";
echo "</form>";
echo "<form name='foto' action='' method='POST'><br>";
echo "<p>Foto:<input type='file' name='foto' accept='image/*'><input type='submit' name='mudarfoto' value='alterar'>";
echo "</form>";
echo "<form name='status' action='' method='POST'><br>";
echo "<p>Status:<select name='status'>
                <option value='disponivel'>disponivel</option>
                <option value='indisponivel'>indisponivel</option>
            </select><input type='submit' name='mudarstatus' value='alterar'>";
            
echo "</form>";


#Logica na mudanca de cada campo, se nao for possivel a alteracao, exibe mensagem de erro
  if(isset($_POST['mudarnome'])){
    $nome=$_POST['nome'];
    $sqlstring = "update produtos set nome='$nome' where id=$id ";
$query = @mysqli_query($mysql->con, $sqlstring);
          		if($query){
				echo"<script language='javascript' type='text/javascript'>alert('Alterou com sucesso !');window.location.href='produto_cadastrado.php'</script>";
      			  }else{
         			 echo"<script language='javascript' type='text/javascript'>alert('N�o foi poss�vel alterar o tipo');window.location.href='produto_cadastrado.php'</script>";

		}    
  }
  
  elseif(isset($_POST['mudardesc'])){ 
    $descricao=$_POST['descricao'];
    $sqlstring = "update produtos set descricao='$descricao' where id=$id";
$query = @mysqli_query($mysql->con, $sqlstring);
            		if($query){
				echo"<script language='javascript' type='text/javascript'>alert('Alterou com sucesso !');window.location.href='produto_cadastrado.php'</script>";
      			  }else{
         			 echo"<script language='javascript' type='text/javascript'>alert('N�o foi poss�vel alterar o tipo');window.location.href='produto_cadastrado.php'</script>";

		}    
  }
  
  elseif(isset($_POST['mudartamanho'])){ 
    $tamanho=$_POST['tamanho'];  
    $sqlstring = "update produtos set tamanho='$tamanho' where id=$id";
$query = @mysqli_query($mysql->con, $sqlstring);
           		if($query){
				echo"<script language='javascript' type='text/javascript'>alert('Alterou com sucesso !');window.location.href='produto_cadastrado.php'</script>";
      			  }else{
         			 echo"<script language='javascript' type='text/javascript'>alert('N�o foi poss�vel alterar o tipo');window.location.href='produto_cadastrado.php'</script>";

		}    
  }
  
  elseif(isset($_POST['mudarpreco'])){
    $preco=$_POST['preco'];  
    $sqlstring = "update produtos set preco='$preco' where id=$id";
$query = @mysqli_query($mysql->con, $sqlstring);
          		if($query){
				echo"<script language='javascript' type='text/javascript'>alert('Alterou com sucesso !');window.location.href='produto_cadastrado.php'</script>";
      			  }else{
         			 echo"<script language='javascript' type='text/javascript'>alert('N�o foi poss�vel alterar o tipo');window.location.href='produto_cadastrado.php'</script>";

		}    
  }
  elseif(isset($_POST['mudarstatus'])){ 
    $status1 = $_POST['status'];
    $sqlstring = "update produtos set status='$status1' where id=$id";
$query = @mysqli_query($mysql->con, $sqlstring);
          		if($query){
				echo"<script language='javascript' type='text/javascript'>alert('Alterou com sucesso !');window.location.href='produto_cadastrado.php'</script>";
      			  }else{
         			 echo"<script language='javascript' type='text/javascript'>alert('N�o foi poss�vel alterar o tipo');window.location.href='produto_cadastrado.php'</script>";

		}    
  }

