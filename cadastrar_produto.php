<?php
require_once __DIR__ . '/includes/auth_dona.php';
require_once __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome      = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $tamanho   = trim($_POST['tamanho'] ?? '');
    $preco     = str_replace(',', '.', $_POST['preco'] ?? '0');
    $status    = in_array($_POST['status'] ?? '', ['disponivel', 'indisponivel'], true) ? $_POST['status'] : 'disponivel';

    if ($nome === '' || $tamanho === '' || !is_numeric($preco)) {
        echo "<script>alert('Preencha nome, tamanho e um preço válido.'); window.location.href = '../html/tela_dona.php';</script>";
        exit;
    }

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

        $arquivoTmp   = $_FILES['foto']['tmp_name'];
        $nomeOriginal = $_FILES['foto']['name'];

        // extrai a extensão do arquivo (ex: jpg, png)
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));

        // cria um nome único para a foto (evita sobrescrever arquivos iguais)
        $novoNomeFoto = uniqid('prod_') . '.' . $extensao;

        // caminho onde a imagem será salva
        $pastaDestino = __DIR__ . '/../uploads/' . $novoNomeFoto;

        if (move_uploaded_file($arquivoTmp, $pastaDestino)) {

            $mysql = new BancodeDados();
            $mysql->conecta();

            $stmt = $mysql->con->prepare("INSERT INTO produtos (nome, descricao, tamanho, preco, status, foto) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssdss", $nome, $descricao, $tamanho, $preco, $status, $novoNomeFoto);

            if ($stmt->execute()) {
                echo "<script>alert('Produto e foto cadastrados com sucesso!'); window.location.href = 'produto_cadastrado.php';</script>";
            } else {
                echo "Erro ao salvar no banco: " . htmlspecialchars($mysql->con->error);
            }

            $stmt->close();
            $mysql->fechar();

        } else {
            echo "Erro ao mover o arquivo de imagem para a pasta uploads. Verifique as permissões da pasta.";
        }

    } else {
        echo "Por favor, selecione uma foto válida.";
    }
}
