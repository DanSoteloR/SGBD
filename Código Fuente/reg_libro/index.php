

<?php
	require('connect_bd.php');
	
	$str_qry1 = "SELECT e.id_editorial, e.nom_editorial FROM editorial e ORDER BY 2";
	$cursor1 = mysqli_query($conexion_bd, $str_qry1);
	$str_qry2 = "SELECT t.id_tema, t.nom_tema FROM tema t ORDER BY 2";
	$cursor2 = mysqli_query($conexion_bd, $str_qry2);
	$str_qry3 = "SELECT a.id_autor, a.nom_autor FROM autor a ORDER BY 2";
	$cursor3 = mysqli_query($conexion_bd, $str_qry3);
?>

<!DOCTYPE htlm>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Registro de Libros</title>
		<link rel="stylesheet" type="text/css" href="estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
	</head>
	<body>
		<?php require("../nav_proc.php"); ?>
		<form id="combo" name="combo" method="POST">
			<h1>REGISTRO DE LIBROS</h1>
			<div>ISBN: <input type="text" name="s_isbn">
				</div>
			<div>Titulo: <input type="text" name="s_titulo">
				</div>
			<div>Editorial: <select id="cbx_editorial" name="cbx_editorial" class="combo-box">
				<option value="0">Seleccionar editorial</option>
				<?php while($row = mysqli_fetch_array($cursor1)){ ?>
					<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
				<?php } ?>
				</select> 
			</div>
			<input type="submit" value="Guardar" name="register">
			<input type="submit" class="boton" value="Agregar temas" name="addT">
			<input type="submit" class="boton" value="Agregar autores" name="addA">
		</form>
		<?php
			include("agregar_libro.php");
			if(isset($_POST['addT'])){
				header('location: add_temas.php');
			}else if(isset($_POST['addA'])){
				header('location: add_autores.php');
			}
		?>
	</body>
	<?php require("../pie_pagina.php"); ?>
</htlm>
