<?php
require "conexao.php";
$mysql = new BancodeDados;
$mysql->conecta();
$nome = $_POST["cnome"];
$email = $_POST["cemail"];
$senha = $_POST["csenha"];

$stmt = $mysql->con->prepare("SELECT id FROM usuarios WHERE email = ?"); //procura o email

$stmt->bind_param("s", $email); //s = strint, procura a string $email

$stmt->execute(); //manda o mysql consultar

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    echo "Esse e-mail já está cadastrado.";

} else {

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT); //criptografa a senha

    $stmt = $mysql->con->prepare("INSERT INTO usuarios (email, senha) VALUES (?, ?)");

    $stmt->bind_param("ss", $email, $senhaHash);

    $stmt->execute();
    
     echo"<script language='javascript' type='text/javascript'>
                    alert('Conta Criada Com Sucesso!');window.location.href='../php/index.php';
                    </script>";
}
?>
