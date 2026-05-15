
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Catálogo Usuario</title>
		<link rel="stylesheet" href="../estilos/estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_cat.php"); ?>
	<form method="post">
		<h1>USUARIO</h1>
		<input type="text" name="s_id_usuario" placeholder="ID">
		<input type="text" name="s_nom_usuario" placeholder="Nombre(s)">
		<input type="text" name="s_ape_usuario" placeholder="Apellido(s)">
		<input type="submit" name="register" value="Agregar">
		<input type="submit" name="show" value="Mostrar">
		<input type="submit" name="modify" value="Modificar">
		<input type="submit" name="delete" value="Eliminar">
		<p class="subtitulo">*Para agregar no requiere poner ID </p>
	</form>
<?php
		include("cat_usuario.php");
?>	
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>
