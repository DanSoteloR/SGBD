
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Reportes Estadísticos</title>
		<link rel="stylesheet" type="text/css" href="estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_rep.php"); ?>
	<form method="post">
		<h1>REPORTES ESTADÍSTICOS POR BIBLIOTECA</h1>
		<h2 class="subtitulo">REPORTE DE LIBROS</h2>
		<input type="submit" name="show1" value="Mostrar">
		<input type="submit" name="print1" value="Generar PDF">
		<h2 class="subtitulo">REPORTE DE PRÉSTAMOS</h2>
		<div>
			<label><b>Periodo de fechas a buscar:</b></label>
			<p class="subtitulo">Fecha inicial: <input type="date" name="s_fecha_inicial"></p>
			<p class="subtitulo">Fecha final: <input type="date" name="s_fecha_final"></p>
		</div>
		<input type="submit" name="show2" value="Mostrar">
		<input type="submit" name="print2" value="Generar PDF">
	</form>

<?php
		include("select_stats.php");
?>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>
