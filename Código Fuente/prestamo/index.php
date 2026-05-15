
<?php
	//session_destroy();
	session_start();
	if(empty($_SESSION['active'])){
		header('location: ../login/');
	}
?>


<!DOCTYPE htlm>
<html>
	<head>
		<meta charset="UTF-8">
		<title>Préstamos</title>
		<link rel="stylesheet" type="text/css" href="estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
		<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
		<link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
		<link rel="stylesheet" href="/resources/demos/style.css">
		<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
		<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
	</head>
	<body>
		<?php require("../nav_proc.php"); ?>
		<form id="combo" name="combo" method="POST">
			<h1>PRÉSTAMOS</h1>
			<div>Emplead@:
			<input type="text" name="s_nom_empleado" disabled
				value="<?php echo $_SESSION['nomEmpleado']." ".$_SESSION['apeEmpleado']; ?>">
				</div>
			<div>Usuario: <input type="text" name="s_usuario" id="s_usuario">
				</div>
			<div>
			<p>Fecha de préstamo: <input type="date" name="s_fecha_prestamo"></p>
				</div>
			<div>Días para devolver: <select id="cbx_dias" name="cbx_dias" class="combo-box"
		     onchange="document.getElementById('selected_text').value=this.options[this.selectedIndex].text">
				<option value="7">7</option>
				<option value="14">14</option>
				<option value="21">21</option>
				<option value="28">28</option>
			</select> 
			</div>
			<p>
				<input type="button" onclick="addEjemplar();" value="Agregar libro" name="agregar">
			</p>
			<table id="my_tab" class="content-table">
				<thead>
				<tr>
					<th>#</th>
					<th>ID ejemplar</th>
				</tr>
				</thead>
				<tbody id="tbody"></tbody>
			</table>
			
			<input type="submit" value="Guardar" name="register">
			<input type="submit" value="Cerrar Session" name="exit">
		</form>
		<?php
			include("registrar_prestamo.php");
		?>
	</body>
	<?php require("../pie_pagina.php"); ?>
	<script type="text/javascript">
		$(function(){
			$("#s_usuario").autocomplete({
				source : 'buscar.php'
			});
		})
	</script>
	<script>
		var libs = 0;
		
		function addEjemplar(){
			libs++;
			var html = "<tr>";
				html += "<td>" + libs + "</td>";
				html += "<td><input name='s_id_lib[]'></td>";
			html += "</tr>";
			
			document.getElementById("tbody").insertRow().innerHTML = html;
		}
	</script>
</htlm>
