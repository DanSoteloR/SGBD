<?php

include("../connect_bd.php");
	
	
if (isset($_POST['register'])) {
	if (strlen($_POST['s_nom_empleado']) >= 1 && strlen($_POST['s_ape_empleado']) >= 1
		&& strlen($_POST['s_psw_empleado']) >= 1) {
		$nom_empleado = trim($_POST['s_nom_empleado']);
		$ape_empleado = trim($_POST['s_ape_empleado']);
		$psw_empleado = trim($_POST['s_psw_empleado']);
		$str_qry = "INSERT INTO empleado VALUES (0,'$nom_empleado','$ape_empleado','$psw_empleado');";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Empleado registrado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Por favor llene los campos vacios!</h3>
		<?php
	}
}
	
if (isset($_POST['show'])) {
	
?>
	<body>
	<table id="my_tab" class="content-table">
		<thead>
			<tr>
				<th>ID</th>
				<th>NOMBRE</th>
				<th>APELLIDOS</th>
				<th>CONTRASEÑA</th>
			</tr>
		</thead>
		<tbody>
			<?php
			if(strlen($_POST['s_id_empleado']) >= 1){
				$id_empleado = trim($_POST['s_id_empleado']);
				$str_query = "SELECT * FROM empleado e WHERE e.id_empleado ='$id_empleado';";
			}else{
				$str_query = "SELECT * FROM empleado;";
			}
			$cursor = mysqli_query($conexion_bd, $str_query);

			while($regempleado = mysqli_fetch_array($cursor)) {
				echo "<tr>\n";
				echo "<td>".$regempleado['id_empleado']."</td>";
				echo "<td>".$regempleado['nom_empleado']."</td>";
				echo "<td>".$regempleado['ape_empleado']."</td>";
				echo "<td>".$regempleado['psw_empleado']."</td>";
				echo "</tr\n>";
			}
			?>
	</table>
	</body>
<?php
}

if (isset($_POST['modify'])) {
	if (strlen($_POST['s_id_empleado']) >= 1 && (strlen($_POST['s_nom_empleado']) >= 1 ||
		strlen($_POST['s_ape_empleado']) >= 1 || strlen($_POST['s_psw_empleado']) >= 1)) {
		$id_empleado = trim($_POST['s_id_empleado']);
		$aux = "SELECT * FROM empleado e WHERE e.id_empleado='$id_empleado';";
		$cursor_aux = mysqli_query($conexion_bd,$aux);
		$res_aux = mysqli_fetch_array($cursor_aux);
		if(strlen($_POST['s_nom_empleado']) >= 1){
			$nom_empleado = trim($_POST['s_nom_empleado']);
		}else{
			$nom_empleado = $res_aux['nom_empleado'];
		}
		if(strlen($_POST['s_ape_empleado']) >= 1){
			$ape_empleado = trim($_POST['s_ape_empleado']);
		}else{
			$ape_empleado = $res_aux['ape_empleado'];
		}
		if(strlen($_POST['s_psw_empleado']) >= 1){
			$psw_empleado = trim($_POST['s_psw_empleado']);
		}else{
			$psw_empleado = $res_aux['psw_empleado'];
		}
		$str_qry = "UPDATE empleado e SET e.nom_empleado='$nom_empleado',
					e.ape_empleado='$ape_empleado', e.psw_empleado='$psw_empleado'
					WHERE e.id_empleado ='$id_empleado';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Empleado actualizado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Por favor llene los campos vacios!</h3>
		<?php
	}
}

if (isset($_POST['delete'])) {
	if (strlen($_POST['s_id_empleado']) >= 1) {
		$id_empleado = trim($_POST['s_id_empleado']);
		$str_qry = "DELETE FROM empleado e WHERE e.id_empleado ='$id_empleado';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Empleado eliminado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Ingrese el ID del empleado!</h3>
		<?php
	}
}

?>

