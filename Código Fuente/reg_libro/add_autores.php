

<?php
	require('connect_bd.php');
	
	$str_qry1 = "SELECT l.id_libro, l.titulo FROM libro l ORDER BY 1";
	$cursor1 = mysqli_query($conexion_bd, $str_qry1);
	$str_qry2 = "SELECT a.id_autor, a.nom_autor FROM autor a ORDER BY 2";
	$cursor2 = mysqli_query($conexion_bd, $str_qry2);
?>

<!DOCTYPE htlm>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Agregar Autores</title>
		<link rel="stylesheet" type="text/css" href="estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
	</head>
	<body>
		<?php require("../nav_proc.php"); ?>
		<form id="combo" name="combo" method="POST">
			<h1>AGREGAR AUTORES</h1>

			<div>Libro: <select id="cbx_libro" name="cbx_libro" class="combo-box">
				<option value="0">Seleccionar libro</option>
				<?php while($row = mysqli_fetch_array($cursor1)){ ?>
					<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
				<?php } ?>
				</select> 
				</div>
			<div>Autor: <select id="cbx_autor" name="cbx_autor" class="combo-box">
				<option value="0">Seleccionar autor</option>
				<?php while($row = mysqli_fetch_array($cursor2)){ ?>
					<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
				<?php } ?>
				</select>
				</div>
			<input type="submit" value="Agregar" name="register"></div>
			<input type="submit" class="boton" value="Agregar libros" name="addL">
			<input type="submit" class="boton" value="Agregar temas" name="addT">
		</form>

		<?php
			include("agregar_autor.php");
			if(isset($_POST['addL'])){
				header('location: index.php');
			}else if(isset($_POST['addT'])){
				header('location: add_temas.php');
			}
		?>
	</body>
	<?php require("../pie_pagina.php"); ?>
</htlm>
