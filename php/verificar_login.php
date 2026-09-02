<?php
require_once('conexao.php'); // importa a classe de conexão
$mysql = new BancodeDados;
$mysql->conecta(); // conecta ao banco

// pega email e senha enviados pelo formulário de login
$lemail = $_POST['email'];
$lsenha = $_POST['senha'];

// busca o usuário pelo email digitado
$sqlstring = "SELECT * FROM usuarios WHERE email = '$lemail'";
$result = @mysqli_query($mysql->con, $sqlstring);
$total = $result->num_rows; // quantidade de linhas encontradas (deveria ser 0 ou 1)

// se encontrou exatamente 1 usuário com esse email
if($total==1){
    $dados = mysqli_fetch_array($result);

    // compara a senha digitada com o hash guardado no banco
    // (password_verify checa o hash gerado pelo password_hash lá no cadastro)
    if (password_verify($lsenha, $dados['senha'])){
        session_start(); // inicia a sessão do usuário
        $_SESSION['id'] = $dados['id'];
        $_SESSION['log'] = 'ativo';
        $_SESSION['nivel'] = $dados['nivel']; // nível de acesso do usuário (dona/dev/cliente)

        // redireciona pra uma página diferente dependendo do nível de acesso
        if($_SESSION['nivel']=="dona"){
            echo"<script language='javascript' type='text/javascript'>
            window.location.href='../html/tela_dona.html';
            </script>";
        }
        else if ($_SESSION['nivel']=="dev"){ 
            echo"<script language='javascript' type='text/javascript'>
            window.location.href='dev.php';
            </script>";
        }
        else{
            // qualquer outro nível (ex: cliente) vai pra página inicial
            echo"<script language='javascript' type='text/javascript'>
            window.location.href='index.php';
            </script>";
        }
    } else {
        // senha não bateu com o hash: avisa e volta pra tela de login
        echo"<script language='javascript' type='text/javascript'>
        alert('senha invalida');window.location.href
        ='../html/login.html';</script>";
    }
} 
else {
    // não encontrou nenhum usuário com esse email
    echo"<script language='javascript' type='text/javascript'>
    alert('email invalido');window.location.href
    ='../html/login.html';</script>";
}

$mysql->fechar(); // fecha a conexão com o banco
?>

