<?php

#inicia/continua sessao ja existente do php
session_start();

#conexao logica com banco de dados, garantindo que o arquivo seja incluido apenas uma vez
require_once("conexao.php");

##funcao que usa os dados de acesso definidos acima para conectar ao banco; se falhar, exibe mensagem de erro e interrompe a execucao
$mysql = new BancodeDados;
$mysql->conecta();

#Identifica quem é o usuário (precisa estar logado) e qual produto (via $_GET['id'], vindo da URL).
$usuario_id = $_SESSION['id'];
$produto_id = $_GET['id'];

#verifica se ja existe favorito com essa combinacao usuario + produto na tabela favoritos
$sql = "SELECT * FROM favoritos 
        WHERE usuario_id = $usuario_id 
        AND produto_id = $produto_id";

#executa consulta no banco de dados e garante conexao, armazenando resultado da execucao na variavel query
$query = mysqli_query($mysql->con, $sql);

#se a consulta com query resultar em maior que 0, o produto ja esta favoritado e nesse caso vai ser desfavoritado
if (mysqli_num_rows($query) > 0) {

    $sql = "DELETE FROM favoritos 
            WHERE usuario_id = $usuario_id 
            AND produto_id = $produto_id";

    mysqli_query($mysql->con, $sql);

    echo "desfavoritado";

#se nao estava favoritado, agora vai ser favoritado
} else {

    $sql = "INSERT INTO favoritos (usuario_id, produto_id)
            VALUES ($usuario_id, $produto_id)";

    mysqli_query($mysql->con, $sql);

    echo "favoritado";
}
?>
