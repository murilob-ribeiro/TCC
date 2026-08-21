<?php
require_once ('conexao/conexao.php');
$mysql = new BancodeDados;
$mysql -> conecta;
$lemail = $_POST['email'];
$lsenha = $_POST['senha'];
$sqlstring = "SELECT * FROM brecho WHERE email = '$lemail'";
echo $sqlstring;
$result = @mysqli_query($mysql->con, $sqlstring);
$total = $result -> num_rows;
if($total==1){
    $dados=mysqli_fetch_array($result) ;
	    if (password_verify($lsenha, $dados['senha'])){
            session_start();
      	    $_SESSION['id']= $dados['id'];
		    $_SESSION['log'] = 'ativo';
		    $_SESSION['nivel'] = $dados['nivel'];
                if($_SESSION['nivel']=="dona"){
		            echo"<script language='javascript' type='text/javascript'>
                    alert('você esta logado');window.location.href='dona.php';
                    </script>";
                }
		        else if ($_SESSION['nivel']=="dev"){ 
		            echo"<script language='javascript' type='text/javascript'>
                    alert('você esta logado');window.location.href='dev.php';
                    </script>";
			    }
                else{
                    echo"<script language='javascript' type='text/javascript'>
                    alert('Bem vindo!');window.location.href='index.php';
                    </script>";}
        }
      	
} 
      else {
      	  echo"<script language='javascript' type='text/javascript'>
            alert('senha ou email invalido');window.location.href
            ='login.html';</script>";
      }
      $mysql->fechar();
 ?>
?>
