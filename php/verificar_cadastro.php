<?php
require "conexao.php";
$mysql = new BancodeDados;
$mysql->conecta();
$nome = $_POST["cnomes"];
$email = $_POST["cemail"];
$senha = $_POST["csenha"];

$stmt = $mysql->con->prepare("SELECT id FROM usuarios WHERE email = ?"); //procura o email

$stmt->bind_param("s", $email); //s = strint, procura a string $email

$stmt->execute(); //manda o mysql consultar

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

         echo"<script language='javascript' type='text/javascript'>
                    alert('Esse email já esta cadastrado');window.location.href='../html/cadastro.html';
                    </script>";

} else {

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT); //criptografa a senha

    $stmt = $mysql->con->prepare("INSERT INTO usuarios (email, senha, nome) VALUES (?, ?, ?)");

    $stmt->bind_param("sss", $email, $senhaHash, $nome);

    $stmt->execute();
    session_start();
$_SESSION['id'] = $mysql->con->insert_id;
$_SESSION['log'] = 'ativo';
$_SESSION['nivel'] = 'cliente';
     echo"<script language='javascript' type='text/javascript'>
                    window.location.href='index.php';
                    </script>";
}
?>
