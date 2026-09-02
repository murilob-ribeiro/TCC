
<?php
#inicia sessao, se estiver logado apaga a sessao e desloga a conta do usuario
session_start();
	if ($_SESSION['log'] == "ativo"){
        session_destroy();
		session_unset();
		session_start();
		$_SESSION['log']="desativo";

echo"<script language='javascript' type='text/javascript'>
alert('Muito Obrigado pela visita');window.location.href='index.php';</script>";
}
#se nao estava logado e estava tentando fazer logout, pede pra realizar o login antes
else {
echo"<script language='javascript' type='text/javascript'>
alert('Você não estava logado, faça o login primeiro');
window.location.href='index.php';</script>";
}

?>
