
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Menú Procesos</title>
		<link rel="stylesheet" type="text/css" href="../estilos/estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_proc.php"); ?>
	<form method="post">
		<h1>MENÚ DE PROCESOS</h1>
		<h2 class="subtitulo">Registros</h2>
		<div>
		<img src="../imagenes/libro_icon.png"
			 alt="icono_libro"
			 width="75" height="75">
		<img src="../imagenes/inventario_icon.png"
			 alt="icono_inventario"
			 width="75" height="75">
			 </div>
		<input type="submit" name="mov_libro" value="Libros">
		<input type="submit" name="mov_inven" value="Inventario">
		<h2 class="subtitulo">Préstamos y Devoluciones</h2>
		<div>
		<img src="../imagenes/procesos_icon.png"
			 alt="icono_procesos"
			 width="75" height="75">
		</div>
		<input type="submit" name="mov_login" value="Ir">
	</form>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>

<?php
	if (isset($_POST['mov_libro'])) {
		header('location: ../reg_libro/');
	}
	if (isset($_POST['mov_inven'])) {
		header('location: ../reg_inventario/');
	}
	if (isset($_POST['mov_login'])) {
		header('location: ../login/');
	}

		/*
		<a><img class="logo" src="../imagenes/Logo_de_la_UAEMex.png" 
			 alt="icono_autor"
			 width="75" height="75"></a>
		*/
?>