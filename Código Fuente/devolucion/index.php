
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
		<title>Devoluciones</title>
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
			<h1>DEVOLUCIONES</h1>
			<div>Emplead@:
			<input type="text" name="s_nom_empleado" disabled
				value="<?php echo $_SESSION['nomEmpleado']." ".$_SESSION['apeEmpleado']; ?>">
				</div>
			<p>Fecha: <input type="date" name="s_fecha_devolucion"></p>
				</div>
			<p>
				<input type="button" onclick="addEjemplar();" value="Agregar libro" name="agregar">
			</p>
			<table id="my_tab" class="content-table">
				<thead>
				<tr>
					<th>#</th>
					<th>ID prestamo</th>
				</tr>
				</thead>
				<tbody id="tbody"></tbody>
			</table>
			
			<input type="submit" value="Guardar" name="register">
			<input type="submit" value="Cerrar Sesión" name="exit">
		</form>
		<?php
			include("registrar_devolucion.php");
		?>
	</body>
	<?php require("../pie_pagina.php"); ?>
	<script>
		var libs = 0;
		
		function addEjemplar(){
			libs++;
			var html = "<tr>";
				html += "<td>" + libs + "</td>";
				html += "<td><input name='s_id_lib[]' id='s_id_lib'></td>";
			html += "</tr>";
			
			document.getElementById("tbody").insertRow().innerHTML = html;
		}
	</script>
</htlm>
