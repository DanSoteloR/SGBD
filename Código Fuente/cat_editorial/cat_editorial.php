<?php

include("../connect_bd.php");
	
	
if (isset($_POST['register'])) {
	if (strlen($_POST['s_nom_editorial']) >= 1) {
		$nom_editorial = trim($_POST['s_nom_editorial']);
		$str_qry = "INSERT INTO editorial VALUES (0,'$nom_editorial');";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Editorial registrada!</h3>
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
			if(strlen($_POST['s_id_editorial']) >= 1){
				$id_editorial = trim($_POST['s_id_editorial']);
				$str_query = "SELECT * FROM editorial e WHERE e.id_editorial ='$id_editorial';";
			}else{
				$str_query = "SELECT * FROM editorial;";
			}
			$cursor = mysqli_query($conexion_bd, $str_query);

			while($regeditorial = mysqli_fetch_array($cursor)) {
				echo "<tr>\n";
				echo "<td>".$regeditorial['id_editorial']."</td>";
				echo "<td>".$regeditorial['nom_editorial']."</td>";
				echo "</tr\n>";
			}
			?>
	</table>
	</body>
<?php
}

if (isset($_POST['modify'])) {
	if (strlen($_POST['s_nom_editorial']) >= 1 && strlen($_POST['s_id_editorial']) >= 1) {
		$nom_editorial = trim($_POST['s_nom_editorial']);
		$id_editorial = trim($_POST['s_id_editorial']);
		$str_qry = "UPDATE editorial e SET e.nom_editorial='$nom_editorial'
					WHERE e.id_editorial ='$id_editorial';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Editorial actualizada!</h3>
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
	if (strlen($_POST['s_id_editorial']) >= 1) {
		$id_editorial = trim($_POST['s_id_editorial']);
		$str_qry = "DELETE FROM editorial e WHERE e.id_editorial ='$id_editorial';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Editorial eliminada!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Ingrese el ID de la editorial!</h3>
		<?php
	}
}

?>



