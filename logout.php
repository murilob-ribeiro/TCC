<?php
session_start();

if (isset($_SESSION['log']) && $_SESSION['log'] === 'ativo') {
    $_SESSION = [];
    session_destroy();
    echo "<script>alert('Muito obrigado pela visita'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('Você não estava logado, faça o login primeiro'); window.location.href='index.php';</script>";
}
