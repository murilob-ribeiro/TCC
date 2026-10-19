<?php
/**
 * Endpoint chamado via AJAX (js/favoritos.js) para favoritar
 * ou desfavoritar um produto. Responde sempre em JSON.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/conexao.php';

$logado = isset($_SESSION['log']) && $_SESSION['log'] === 'ativo' && isset($_SESSION['id']);

if (!$logado) {
    echo json_encode(['redirecionar' => '../html/login.html']);
    exit;
}

$usuarioId = (int) $_SESSION['id'];
$produtoId = isset($_POST['produto_id']) ? (int) $_POST['produto_id'] : 0;

if ($produtoId <= 0) {
    http_response_code(400);
    echo json_encode(['erro' => 'Produto inválido.']);
    exit;
}

$mysql = new BancodeDados();
$mysql->conecta();

// o produto já é favorito desse usuário?
$stmt = $mysql->con->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND produto_id = ?");
$stmt->bind_param("ii", $usuarioId, $produtoId);
$stmt->execute();
$existente = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($existente) {
    // já era favorito -> remove
    $stmt = $mysql->con->prepare("DELETE FROM favoritos WHERE id = ?");
    $stmt->bind_param("i", $existente['id']);
    $stmt->execute();
    $stmt->close();
    $favoritado = false;
} else {
    // não era favorito -> adiciona
    $stmt = $mysql->con->prepare("INSERT INTO favoritos (usuario_id, produto_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $usuarioId, $produtoId);
    $stmt->execute();
    $stmt->close();
    $favoritado = true;
}

$mysql->fechar();

echo json_encode(['favoritado' => $favoritado]);
