
<?php
	require('../connect_bd.php');
	
	$str_qry1 = "SELECT b.id_biblioteca, b.nom_biblioteca FROM biblioteca b ORDER BY 2";
	$cursor1 = mysqli_query($conexion_bd, $str_qry1);

?>

<!DOCTYPE html>
<html>
<head>
		<meta charset="utf-8">
		<title>Reporte de Inventario/Biblioteca</title>
		<link rel="stylesheet" type="text/css" href="../estilos/estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_rep.php"); ?>
	<form method="post">
		<h1>REPORTE POR BIBLIOTECA</h1>
		<div>Biblioteca: <select id="cbx_biblioteca" name="cbx_biblioteca" class="combo-box"
		     onchange="document.getElementById('selected_text').value=this.options[this.selectedIndex].text">
			<option value="0">Todas</option>
			<?php while($row = mysqli_fetch_array($cursor1)){ ?>
				<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
			<?php } ?>
			</select> 
			</div>
		<input type="hidden" name="selected_text" id="selected_text" value="" />
		<input type="submit" name="register" value="Buscar">
		<input type="submit" name="print" value="Generar PDF">
	</form>
<?php
		include("select_inven_especifico.php");
?>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>
