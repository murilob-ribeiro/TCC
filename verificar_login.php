<?php
require_once 'conexao.php';

session_start();

$mysql = new BancodeDados();
$mysql->conecta();

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

$stmt = $mysql->con->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $dados = $resultado->fetch_assoc();

    if (password_verify($senha, $dados['senha'])) {
        $_SESSION['id']    = $dados['id'];
        $_SESSION['log']   = 'ativo';
        $_SESSION['nivel'] = $dados['nivel'];
        $_SESSION['nome']  = $dados['nome']; // usado no "Olá, nome" do menu do coração

        if ($_SESSION['nivel'] === 'dona') {
            echo "<script>alert('Você está logada!'); window.location.href='../html/tela_dona.php';</script>";
        } else {
            echo "<script>alert('Bem vindo!'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Senha inválida'); window.location.href='../html/login.html';</script>";
    }
} else {
    echo "<script>alert('Email inválido'); window.location.href='../html/login.html';</script>";
}

$stmt->close();
$mysql->fechar();
