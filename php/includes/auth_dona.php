<?php
/**
 * Protege as páginas do painel administrativo.
 * Qualquer página que dê include neste arquivo só continua
 * se houver uma "dona" logada na sessão. Caso contrário,
 * manda a pessoa pra tela de login.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
} //verifica se tem alguma session iniciada, caso nao, entao ele inicia uma

$logadoComoDona = isset($_SESSION['log']) && $_SESSION['log'] === 'ativo'
    && isset($_SESSION['nivel']) && $_SESSION['nivel'] === 'dona';

if (!$logadoComoDona) {
    header('Location: ../html/login.html');
    exit;
}
