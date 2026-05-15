<?php

include("../connect_bd.php");
	
	
if (isset($_POST['register'])) {
	if (strlen($_POST['s_nom_usuario']) >= 1 && strlen($_POST['s_ape_usuario']) >= 1) {
		$nom_usuario = trim($_POST['s_nom_usuario']);
		$ape_usuario = trim($_POST['s_ape_usuario']);
		$str_qry = "INSERT INTO usuario VALUES (0,'$nom_usuario','$ape_usuario');";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Usuario registrado!</h3>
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
			</tr>
		</thead>
		<tbody>
			<?php
			if(strlen($_POST['s_id_usuario']) >= 1){
				$id_usuario = trim($_POST['s_id_usuario']);
				$str_query = "SELECT * FROM usuario u WHERE u.id_usuario ='$id_usuario';";
			}else{
				$str_query = "SELECT * FROM usuario;";
			}
			$cursor = mysqli_query($conexion_bd, $str_query);

			while($regusuario = mysqli_fetch_array($cursor)) {
				echo "<tr>\n";
				echo "<td>".$regusuario['id_usuario']."</td>";
				echo "<td>".$regusuario['nom_usuario']."</td>";
				echo "<td>".$regusuario['ape_usuario']."</td>";
				echo "</tr\n>";
			}
			?>
	</table>
	</body>
<?php
}

if (isset($_POST['modify'])) {
	if (strlen($_POST['s_id_usuario']) >= 1 && (strlen($_POST['s_nom_usuario']) >= 1 ||
		strlen($_POST['s_ape_usuario']) >= 1)) {
		$id_usuario = trim($_POST['s_id_usuario']);
		$aux = "SELECT * FROM usuario u WHERE u.id_usuario='$id_usuario';";
		$cursor_aux = mysqli_query($conexion_bd,$aux);
		$res_aux = mysqli_fetch_array($cursor_aux);
		if(strlen($_POST['s_nom_usuario']) >= 1){
			$nom_usuario = trim($_POST['s_nom_usuario']);
		}else{
			$nom_usuario = $res_aux['nom_usuario'];
		}
		if(strlen($_POST['s_ape_usuario']) >= 1){
			$ape_usuario = trim($_POST['s_ape_usuario']);
		}else{
			$ape_usuario = $res_aux['ape_usuario'];
		}
		$str_qry = "UPDATE usuario u SET u.nom_usuario='$nom_usuario',
					u.ape_usuario='$ape_usuario'
					WHERE u.id_usuario ='$id_usuario';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Usuario actualizado!</h3>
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
	if (strlen($_POST['s_id_usuario']) >= 1) {
		$id_usuario = trim($_POST['s_id_usuario']);
		$str_qry = "DELETE FROM usuario u WHERE u.id_usuario ='$id_usuario';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Usuario eliminado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Ingrese el ID del usuario!</h3>
		<?php
	}
}

?>



