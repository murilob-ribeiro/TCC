<?php
require_once __DIR__ . '/includes/auth_dona.php';
require_once __DIR__ . '/conexao.php';

$id         = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$novoStatus = $_POST['novo_status'] ?? '';

if ($id > 0 && in_array($novoStatus, ['disponivel', 'indisponivel'], true)) {
    $mysql = new BancodeDados();
    $mysql->conecta();

    $stmt = $mysql->con->prepare("UPDATE produtos SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $novoStatus, $id);
    $stmt->execute();
    $stmt->close();

    $mysql->fechar();
}

header('Location: produto_cadastrado.php');
exit;
