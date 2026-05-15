

<?php
	require('connect_bd.php');
	
	$str_qry1 = "SELECT l.id_libro, l.titulo FROM libro l ORDER BY 1";
	$cursor1 = mysqli_query($conexion_bd, $str_qry1);
	$str_qry2 = "SELECT t.id_tema, t.nom_tema FROM tema t ORDER BY 2";
	$cursor2 = mysqli_query($conexion_bd, $str_qry2);
?>

<!DOCTYPE htlm>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Agregar Temas</title>
		<link rel="stylesheet" type="text/css" href="estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
	</head>
	<body>
		<?php require("../nav_proc.php"); ?>
		<form id="combo" name="combo" method="POST">
			<h1>AGREGAR TEMAS</h1>

			<div>Libro: <select id="cbx_libro" name="cbx_libro" class="combo-box">
				<option value="0">Seleccionar libro</option>
				<?php while($row = mysqli_fetch_array($cursor1)){ ?>
					<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
				<?php } ?>
				</select> 
				</div>
			<div>Tema: <select id="cbx_tema" name="cbx_tema" class="combo-box">
				<option value="0">Seleccionar tema</option>
				<?php while($row = mysqli_fetch_array($cursor2)){ ?>
					<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
				<?php } ?>
				</select>
				</div>
			<input type="submit" value="Agregar" name="register"></div>
			<input type="submit" class="boton" value="Agregar libros" name="addL">
			<input type="submit" class="boton" value="Agregar autores" name="addA">
		</form>

		<?php
			include("agregar_tema.php");
			if(isset($_POST['addL'])){
				header('location: index.php');
			}else if(isset($_POST['addA'])){
				header('location: add_autores.php');
			}
		?>
	</body>
	<?php require("../pie_pagina.php"); ?>
</htlm>
