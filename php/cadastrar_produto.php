<?php
require "conexao.php";
$mysql = new BancodeDados;
$mysql->conecta();
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$tamanho = $_POST['tamanho'];
$preco = $_POST['preco'];
$status = $_POST['status'];

// --- processamento da foto ---

if(isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

  $arquivoTmp = $_FILES['foto']['tmp_name'];
  $nomeOriginal = $_FILES['foto']['name'];

// extensao da imagem (ex: .png, .jpg) 
$extensao = strtolower(pathinfo($nomeoriginal. pathINFO_EXTENSION));

// cria nome unico para a foto nao sobrescrever arquivos com o mesmo nome
$novonomeFoto = uniqid('prod_') . '_' . $extensao

// caminho da pasta onde a foto sera salva
$pastaDestino = '../uploads/' .$novoNomeFoto;
  
}

$stmt = $mysql->con->prepare("INSERT INTO produtos (nome,descricao,tamanho,preco,status) values (?,?,?,?,?)");
$stmt->bind_param("sssds", $nome, $descricao, $tamanho, $preco, $status);
$stmt->execute();
echo"<script language='javascript' type='text/javascript'>alert('roupa cadastrada');window.location.href='../html/tela_dona.html'</script>";
?>
