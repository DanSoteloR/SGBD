

<?php
	require('connect_bd.php');
	
	$str_qry1 = "SELECT b.id_biblioteca, b.nom_biblioteca FROM biblioteca b ORDER BY 2";
	$cursor1 = mysqli_query($conexion_bd, $str_qry1);
	$str_qry2 = "SELECT l.id_libro, l.titulo FROM libro l ORDER BY 2";
	$cursor2 = mysqli_query($conexion_bd, $str_qry2);
	
?>

<!DOCTYPE htlm>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Registro de Inventario</title>
		<link rel="stylesheet" type="text/css" href="estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
	</head>
	<body>
		<?php require("../nav_proc.php"); ?>
		<form id="combo" name="combo" method="POST">
			<h1>REGISTRO DE INVENTARIO</h1>
			<div>Biblioteca: <select id="cbx_biblioteca" name="cbx_biblioteca" class="combo-box">
				<option value="0">Seleccionar biblioteca</option>
				<?php while($row = mysqli_fetch_array($cursor1)){ ?>
					<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
				<?php } ?>
				</select> 
				</div>
				<!--
			<p>
				<input type="button" onclick="addEjemplar();" value="Agregar libro" name="agregar">
			</p>
			<table id="my_tab" class="content-table">
				<thead>
				<tr>
					<th>#</th>
					<th>Libro</th>
					<th>Cantidad</th>
				</tr>
				</thead>
				<tbody id="tbody"></tbody>
			</table>
			-->
			<div>Libro: <select id="cbx_libro" name="cbx_libro" class="combo-box"
			onchange="document.getElementById('selected_text').value=this.options[this.selectedIndex].text">
				<option value="0">Seleccionar libro</option>
				<?php while($row = mysqli_fetch_array($cursor2)){ ?>
					<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
				<?php } ?>
				</select>
				</div>
			<input type="hidden" name="selected_text" id="selected_text" value="" />
			<div>No. de ejemplares: <input type="text" name="s_num_ejemplares">
			</div>
			<input type="submit" value="Registrar" name="register">
		</form>
		
		<?php
			include("agregar_ejemplar.php");
		?>
	</body>
	<?php require("../pie_pagina.php"); ?>
	<script>
		var libs = 0;
		
		function addEjemplar(){
			libs++;
			var html = "<tr>";
				html += "<td>" + libs + "</td>";
				html += "<td><input name='s_id_libro[]'></td>";
				html += "<td><input name='s_cant[]'></td>";
			html += "</tr>";
			
			document.getElementById("tbody").insertRow().innerHTML = html;
		}
	</script>
</htlm>
