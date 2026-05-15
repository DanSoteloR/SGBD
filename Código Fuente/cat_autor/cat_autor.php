<?php
	
include("../connect_bd.php");
	
	
if (isset($_POST['register'])) {
	if (strlen($_POST['s_nom_autor']) >= 1) {
		$nom_autor = trim($_POST['s_nom_autor']);
		$str_qry = "INSERT INTO autor VALUES (0,'$nom_autor');";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Autor registrado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Por favor ingrese un nombre!</h3>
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
			if(strlen($_POST['s_id_autor']) >= 1){
				$id_autor = trim($_POST['s_id_autor']);
				$str_query = "SELECT * FROM autor a WHERE a.id_autor ='$id_autor';";
			}else{
				$str_query = "SELECT * FROM autor;";
			}
			$cursor = mysqli_query($conexion_bd, $str_query);

			while($regautor = mysqli_fetch_array($cursor)) {
				echo "<tr>\n";
				echo "<td>".$regautor['id_autor']."</td>";
				echo "<td>".$regautor['nom_autor']."</td>";
				echo "</tr\n>";
			}
			?>
	</table>
	</body>
<?php
}

if (isset($_POST['modify'])) {
	if (strlen($_POST['s_nom_autor']) >= 1 && strlen($_POST['s_id_autor']) >= 1) {
		$nom_autor = trim($_POST['s_nom_autor']);
		$id_autor = trim($_POST['s_id_autor']);
		$str_qry = "UPDATE autor a SET a.nom_autor='$nom_autor'
					WHERE a.id_autor ='$id_autor';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Autor actualizado!</h3>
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
	if (strlen($_POST['s_id_autor']) >= 1) {
		$id_autor = trim($_POST['s_id_autor']);
		$str_qry = "DELETE FROM autor a WHERE a.id_autor ='$id_autor';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Autor eliminado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Ingrese el ID del autor!</h3>
		<?php
	}
}

?>

