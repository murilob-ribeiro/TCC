<?php
require_once ('conexao/conexao.php');
$mysql = new BancodeDados;
$mysql -> conecta;
$lemail = $_POST['email'];
$lsenha = $_POST['senha'];



$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $lemail);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $usuario = $resultado->fetch_assoc();
    if (password_verify($lsenha, $usuario["senha"])) {

    echo "Senha correta!";

    } else {

    echo "Senha incorreta!";

    }   

}else {

    echo "E-mail não encontrado!";

}
?>
