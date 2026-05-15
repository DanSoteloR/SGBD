
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Menú Reportes</title>
		<link rel="stylesheet" type="text/css" href="../estilos/estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_rep.php"); ?>
	<form method="post">
		<h1>MENÚ DE REPORTES</h1>
		<div>
		<img src="../imagenes/stats_icon.png"
			 alt="icono_stats"
			 width="75" height="75">
		<img src="../imagenes/historico_icon.png"
			 alt="icono_historico"
			 width="75" height="75">
			 </div>
		<input type="submit" name="mov_estad" value="Estadístico">
		<input type="submit" name="mov_histo" value="Histórico">
		<div>
		<img src="../imagenes/prestamo_icon.png"
			 alt="icono_prestamo"
			 width="75" height="75">
			 </div>
		<input type="submit" name="mov_pres" value="Préstamos">
		<h2 class="subtitulo">Reportes de Inventario</h2>
		<div>
		<img src="../imagenes/global_icon.png"
			 alt="icono_global"
			 width="75" height="75">
		<img src="../imagenes/empleado_icon.png"
			 alt="icono_empleado"
			 width="75" height="75">
			 </div>
		<input type="submit" name="mov_inv_gl" value="Global">
		<input type="submit" name="mov_inv_p_bib" value="Por Biblioteca">
	</form>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>

<?php
	if (isset($_POST['mov_estad'])) {
		header('location: ../rep_estadistico/');
	}
	if (isset($_POST['mov_histo'])) {
		header('location: ../rep_historico/');
	}
	if (isset($_POST['mov_inv_gl'])) {
		header('location: ../rep_inv_global/');
	}
	if (isset($_POST['mov_inv_p_bib'])) {
		header('location: ../rep_inv_por_biblioteca/');
	}
	if (isset($_POST['mov_pres'])) {
		header('location: ../rep_prestamo/');
	}

		/*
		<a><img class="logo" src="../imagenes/Logo_de_la_UAEMex.png" 
			 alt="icono_autor"
			 width="75" height="75"></a>
		*/
?>