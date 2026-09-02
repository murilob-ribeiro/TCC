<?php

#inicia/continua sessao ja existente do php
session_start();


require_once("conexao.php");

$mysql = new BancodeDados;
$mysql->conecta();

$usuario_id = $_SESSION['id'];
$produto_id = $_GET['id'];

$sql = "SELECT * FROM favoritos 
        WHERE usuario_id = $usuario_id 
        AND produto_id = $produto_id";

$query = mysqli_query($mysql->con, $sql);

if (mysqli_num_rows($query) > 0) {

    $sql = "DELETE FROM favoritos 
            WHERE usuario_id = $usuario_id 
            AND produto_id = $produto_id";

    mysqli_query($mysql->con, $sql);

    echo "desfavoritado";

} else {

    $sql = "INSERT INTO favoritos (usuario_id, produto_id)
            VALUES ($usuario_id, $produto_id)";

    mysqli_query($mysql->con, $sql);

    echo "favoritado";
}
?>
