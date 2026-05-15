
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Reporte de Inventario</title>
		<link rel="stylesheet" type="text/css" href="../estilos/estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_rep.php"); ?>
	<form method="post">
		<h1>REPORTE GLOBAL</h1>
		<input type="submit" name="register" value="Mostrar">
		<input type="submit" name="print" value="Generar PDF">
	</form>
<?php
		include("select_inven_global.php");
?>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>
