<?php
require_once ('conexao/conexao.php');
$mysql = new BancodeDados;
$mysql -> conecta;
$lemail = $_POST['email'];
$lsenha = $_POST['senha'];
$sqlstring = "SELECT * FROM nomedobanco WHERE email = '$lemail' and senha='$lsenha'";
echo $sqlstring;
$result = @mysqli_query($mysql->con, $sqlstring);
$total = $result -> num_rows;
if($total==1){
        $dados=mysqli_fetch_array($result) ;
      	session_start();
      	$_SESSION['id']= $dados['id'];
		$_SESSION['log'] = 'ativo';
		$_SESSION['nivel'] = $dados['nivel'];
          if($_SESSION['nivel']=="adm"){
		  echo"<script language='javascript' type='text/javascript'>
          alert('você esta logado');window.location.href='adm.php';
          </script>";
          }
          else{
          echo"<script language='javascript' type='text/javascript'>
          alert('Bem vindo!');window.location.href='usuario.php';
          </script>";
          }
     }
      else {
      	  echo"<script language='javascript' type='text/javascript'>
            alert('senha ou email invalido');window.location.href
            ='login.php';</script>";
      }
      $mysql->fechar();
 ?>
?>
