<?php
$host = "localhost"; //o banco roda no meu pc
$usuario = "root"; //usuario do mysql e xampp
$senha = ""; //senha do xampp (nao tem senha)
$banco = "verificar_conta"; //meu BD

$conexao = new mysqli($host, $usuario, $senha, $banco); //cria a conexão com o BD
if ( $conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
} //verifica se ouve erro na conexao

$conexao->set_charset("utf8mb4"); //codificação pra suportar acentos, emojis, etc
?> 
