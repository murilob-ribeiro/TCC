<?php
require_once __DIR__ . '/includes/auth_dona.php';
require_once __DIR__ . '/conexao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $mysql = new BancodeDados();
    $mysql->conecta();

    // busca o nome do arquivo de foto pra apagar do disco também
    $stmt = $mysql->con->prepare("SELECT foto FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $produto = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($produto && !empty($produto['foto'])) {
        $caminhoFoto = __DIR__ . '/../uploads/' . $produto['foto'];
        if (is_file($caminhoFoto)) {
            @unlink($caminhoFoto);
        }
    }

    $stmt = $mysql->con->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $mysql->fechar();
}

header('Location: produto_cadastrado.php');
exit;
