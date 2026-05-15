
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Catálogo Editorial</title>
		<link rel="stylesheet" href="../estilos/estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_cat.php"); ?>
	<form method="post">
		<h1>EDITORIAL</h1>
		<input type="text" name="s_id_editorial" placeholder="ID">
		<input type="text" name="s_nom_editorial" placeholder="Nombre">
		<input type="submit" name="register" value="Agregar">
		<input type="submit" name="show" value="Mostrar">
		<input type="submit" name="modify" value="Modificar">
		<input type="submit" name="delete" value="Eliminar">
		<p class="subtitulo">*Para agregar no requiere poner ID </p>
	</form>
<?php
		include("cat_editorial.php");
?>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>
