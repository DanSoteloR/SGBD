
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Reporte Histórico de Préstamo por Usuario</title>
		<link rel="stylesheet" type="text/css" href="estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
		<link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
		<link rel="stylesheet" href="/resources/demos/style.css">
		<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
		<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
</head>
<body>
	<?php require("../nav_rep.php"); ?>
	<form method="post">
		<h1>REPORTE HISTÓRICO DE PRÉSTAMO POR USUARIO</h1>
		<label>Usuario:</label>
		<input type="text" name="s_usuario" id="s_usuario">
		<div>
			<label><b>Periodo de fechas a buscar:</b></label>
			<p class="subtitulo">Fecha inicial: <input type="date" name="s_fecha_inicial"></p>
			<p class="subtitulo">Fecha final: <input type="date" name="s_fecha_final"></p>
		</div>
		<input type="submit" name="show" value="Mostrar">
		<input type="submit" name="print" value="Generar PDF">
	</form>
	<script type="text/javascript">
		$(function(){
			$("#s_usuario").autocomplete({
				source : 'buscar.php'
			});
		})
	</script>
<?php
		include("select_prestamo_historico.php");
?>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>
