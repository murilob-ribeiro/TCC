<?php
require "conexao.php"; // importa a classe de conexão com o banco
$mysql = new BancodeDados;
$mysql->conecta(); // conecta ao MySQL

// pega os dados enviados pelo formulário de cadastro (via POST)
$nome = $_POST["cnomes"];
$email = $_POST["cemail"];
$senha = $_POST["csenha"];

// prepara uma consulta parametrizada pra checar se já existe usuário com esse email
// (prepared statement: mais seguro que colocar a variável direto na string SQL,
// porque evita SQL Injection)
$stmt = $mysql->con->prepare("SELECT id FROM usuarios WHERE email = ?"); //procura o email
$stmt->bind_param("s", $email); //s = string, procura a string $email
$stmt->execute(); //manda o mysql consultar
$resultado = $stmt->get_result(); // pega o resultado da consulta

// se encontrou alguma linha, já existe um usuário com esse email cadastrado
if ($resultado->num_rows > 0) {
    // avisa o usuário via alert do JS e manda ele de volta pra tela de cadastro
    echo "<script language='javascript' type='text/javascript'>
                alert('Esse email já esta cadastrado');window.location.href='../html/cadastro.html';
                </script>";
} else {
    // email ainda não cadastrado: segue com a criação da conta

    // gera um hash seguro da senha (nunca se guarda senha em texto puro no banco)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT); //criptografa a senha

    // insere o novo usuário no banco, também usando prepared statement
    $stmt = $mysql->con->prepare("INSERT INTO usuarios (email, senha, nome) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $senhaHash, $nome); // "sss" = os três parâmetros são strings
    $stmt->execute();

    session_start(); // inicia a sessão do novo usuário

    // já loga o usuário automaticamente após o cadastro
    $_SESSION['id'] = $mysql->con->insert_id; // pega o id gerado automaticamente pelo INSERT
    $_SESSION['log'] = 'ativo';
    $_SESSION['nivel'] = 'cliente'; // define o nível de acesso padrão como cliente (não admin)

    // redireciona pra página inicial já logado
    echo "<script language='javascript' type='text/javascript'>
                window.location.href='index.php';
                </script>";
}
?>
