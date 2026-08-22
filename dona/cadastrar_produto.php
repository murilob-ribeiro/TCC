<?php
require "conexao.php";
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$tamanho = $_POST['tamanho'];
$preco = $_POST['preco'];
$status = $_POST['status'];
$contato = $_POST['contato'];

$stmt = $conexao->prepare("INSERT INTO produtos")
?>
