<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Sessão Implementando os formulários</title>
	<?php
		if ($_POST) {
			session_start();
			$_SESSION["name"] = $_POST["nome"];
			$_SESSION["senha"] = $_POST["senha"];
			
			header("location:sessao_formularios.php");
		}
	?>
</head>
<body>
	<form name="logar" method="post" action="sessao_implementando_formularios.php">
	Nome: <br>
	<input type="text" name="nome"><br>
	Senha: <br>
	<input type="password" name="senha"><br>
	<br>
	<input type="submit" name="enviar" value="Enviar">

</form>


</body>
</html>