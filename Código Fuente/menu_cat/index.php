
<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Menú Catálogos</title>
		<link rel="stylesheet" type="text/css" href="../estilos/estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_cat.php"); ?>
	<form method="post">
		<h1>MENÚ DE CATÁLOGOS</h1>
		<div>
		<img src="../imagenes/autor_icon.png"
			 alt="icono_autor"
			 width="75" height="75">
		<img src="../imagenes/biblioteca_icon.png"
			 alt="icono_biblioteca"
			 width="75" height="75">
			 </div>
		<input type="submit" name="mov_aut" value="Autores">
		<input type="submit" name="mov_biblio" value="Bibliotecas">
		<div>
		<img src="../imagenes/editorial_icon.png"
			 alt="icono_editorial"
			 width="75" height="75">
		<img src="../imagenes/empleado_icon.png"
			 alt="icono_empleado"
			 width="75" height="75">
			 </div>
		<input type="submit" name="mov_edit" value="Editoriales">
		<input type="submit" name="mov_empl" value="Empleados">
		<div>
		<img src="../imagenes/tema_icon.png"
			 alt="icono_tema"
			 width="75" height="75">
		<img src="../imagenes/usuario_icon.png"
			 alt="icono_usuario"
			 width="75" height="75">
			 </div>
		<input type="submit" name="mov_tema" value="Temas">
		<input type="submit" name="mov_usua" value="Usuarios">
	</form>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>

<?php
	if (isset($_POST['mov_aut'])) {
		header('location: ../cat_autor/');
	}
	if (isset($_POST['mov_biblio'])) {
		header('location: ../cat_biblioteca/');
	}
	if (isset($_POST['mov_edit'])) {
		header('location: ../cat_editorial/');
	}
	if (isset($_POST['mov_empl'])) {
		header('location: ../cat_empleado/');
	}
	if (isset($_POST['mov_tema'])) {
		header('location: ../cat_tema/');
	}
	if (isset($_POST['mov_usua'])) {
		header('location: ../cat_usuario/');
	}

		/*
		<a><img class="logo" src="../imagenes/Logo_de_la_UAEMex.png" 
			 alt="icono_autor"
			 width="75" height="75"></a>
		*/
?>