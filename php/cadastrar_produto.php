<?php
#conexao logica com banco de dados, garantindo que o arquivo seja incluido apenas uma vez
require_once "conexao.php";

# 1. Verifica se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recebe os campos do formulário
    $nome      = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $tamanho   = $_POST['tamanho'];
    $preco     = $_POST['preco'];
    $status    = $_POST['status'];

    # 2. Processamento da Foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

        $arquivoTmp   = $_FILES['foto']['tmp_name'];
        $nomeOriginal = $_FILES['foto']['name'];

        # Extrai a extensão do arquivo (ex: jpg, png)
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));

        # Cria um nome único para a foto (evita sobrescrever arquivos iguais)
        $novoNomeFoto = uniqid('prod_') . '.' . $extensao;

        # Caminho onde a imagem será salva
        $pastaDestino = '../uploads/' . $novoNomeFoto;

        # 3. Move o arquivo temporário para a pasta uploads/
        if (move_uploaded_file($arquivoTmp, $pastaDestino)) {

            # Conecta ao Banco de Dados
            $mysql = new BancodeDados;
            $mysql->conecta();

            # Insere o produto E o nome da foto no banco
            $stmt = $mysql->con->prepare("INSERT INTO produtos (nome, descricao, tamanho, preco, status, foto) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssdss", $nome, $descricao, $tamanho, $preco, $status, $novoNomeFoto);

            if ($stmt->execute()) {
                echo "<script>
                        alert('Produto e foto cadastrados com sucesso!');
                        window.location.href = '../html/tela_dona.html';
                      </script>";
            } else {
                echo "Erro ao salvar no banco: " . $mysql->con->error;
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
?>
