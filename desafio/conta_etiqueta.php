<?php 

	$value = 'aluno';

	setcookie("Ocupacao", $value)
	//expira no final da sessão (quando o browser fechar)*/

	setcookie ("Ocupação", $value,time()+60);

	/* expira em 1 min */

	echo "Bem vindo ".$_COOKIE['usuario'] . "! <br>";
 ?>