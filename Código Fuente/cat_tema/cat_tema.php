<?php
	
include("../connect_bd.php");
	
	
if (isset($_POST['register'])) {
	if (strlen($_POST['s_nom_tema']) >= 1) {
		$nom_tema = trim($_POST['s_nom_tema']);
		$str_qry = "INSERT INTO tema VALUES (0,'$nom_tema');";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Tema registrado!</h3>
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
			</tr>
		</thead>
		<tbody>
			<?php
			if(strlen($_POST['s_id_tema']) >= 1){
				$id_tema = trim($_POST['s_id_tema']);
				$str_query = "SELECT * FROM tema t WHERE t.id_tema ='$id_tema';";
			}else{
				$str_query = "SELECT * FROM tema;";
			}
			$cursor = mysqli_query($conexion_bd, $str_query);

			while($regtema = mysqli_fetch_array($cursor)) {
				echo "<tr>\n";
				echo "<td>".$regtema['id_tema']."</td>";
				echo "<td>".$regtema['nom_tema']."</td>";
				echo "</tr\n>";
			}
			?>
	</table>
	</body>
<?php
}

if (isset($_POST['modify'])) {
	if (strlen($_POST['s_nom_tema']) >= 1 && strlen($_POST['s_id_tema']) >= 1) {
		$nom_tema = trim($_POST['s_nom_tema']);
		$id_tema = trim($_POST['s_id_tema']);
		$str_qry = "UPDATE tema t SET t.nom_tema='$nom_tema'
					WHERE t.id_tema ='$id_tema';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Tema actualizado!</h3>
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
	if (strlen($_POST['s_id_tema']) >= 1) {
		$id_tema = trim($_POST['s_id_tema']);
		$str_qry = "DELETE FROM tema t WHERE t.id_tema ='$id_tema';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Tema eliminado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Ingrese el ID del tema!</h3>
		<?php
	}
}

?>

