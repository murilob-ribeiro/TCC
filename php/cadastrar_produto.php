<?php
require "../php/conexao.php";
$mysql = new BancodeDados;
$mysql->conecta();
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$tamanho = $_POST['tamanho'];
$preco = $_POST['preco'];
$status = $_POST['status'];

$stmt = $mysql->con->prepare("INSERT INTO produtos (nome,descricao,tamanho,preco,status) values (?,?,?,?,?)");
$stmt->bind_param("sssds", $nome, $descricao, $tamanho, $preco, $status);
$stmt->execute();
echo"<script language='javascript' type='text/javascript'>alert('roupa cadastrada');window.location.href='../html/tela_dona.html'</script>";
?>
