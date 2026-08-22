<?php
require "conexao.php";
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$tamanho = $_POST['tamanho'];
$preco = $_POST['preco'];
$status = $_POST['status'];
$contato = $_POST['contato'];

$stmt = $conexao->prepare("INSERT INTO produtos (nome,descricao,tamanho,preco,status,contato) values (?,?,?,?,?,?)");
$stmt->bind_param("sssdss", $nome, $descricao, $tamanho, $preco, $status, $contato);
$stmt->execute();
echo"<script language='javascript' type='text/javascript'>alert('roupa cadastrada');window.location.href='tela_dona.html'</script>";
?>
