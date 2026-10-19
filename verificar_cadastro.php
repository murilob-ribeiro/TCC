<?php
require_once 'conexao.php';

session_start();

$mysql = new BancodeDados();
$mysql->conecta();

$nome  = trim($_POST['cnomes'] ?? '');
$email = trim($_POST['cemail'] ?? '');
$senha = $_POST['csenha'] ?? '';

$stmt = $mysql->con->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    echo "<script>alert('Esse email já está cadastrado'); window.location.href='../html/cadastro.html';</script>";
    $stmt->close();
    $mysql->fechar();
    exit;
}

$stmt->close();

$senhaHash  = password_hash($senha, PASSWORD_DEFAULT);
$fotoPadrao = ''; // o cadastro de cliente não pede foto de perfil

$stmt = $mysql->con->prepare("INSERT INTO usuarios (nome, email, senha, foto, nivel) VALUES (?, ?, ?, ?, 'cliente')");
$stmt->bind_param("ssss", $nome, $email, $senhaHash, $fotoPadrao);
$stmt->execute();

// já loga o cliente automaticamente após criar a conta
$_SESSION['id']    = $mysql->con->insert_id;
$_SESSION['log']   = 'ativo';
$_SESSION['nivel'] = 'cliente';

$stmt->close();
$mysql->fechar();

echo "<script>alert('Conta criada com sucesso!'); window.location.href='index.php';</script>";
