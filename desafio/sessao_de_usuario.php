<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Página WEB Sessão de ID</title> -
</head>
<body>
<?php
session_start();
//session_unset();
//session_destroy();
?>
<h3>Sessão de Usuário</h3>
SID desta sessão é: <?php echo session_id(); ?>
</body>
</html>