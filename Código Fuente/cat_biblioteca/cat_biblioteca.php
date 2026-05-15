<?php

include("../connect_bd.php");
	
	
if (isset($_POST['register'])) {
	if (strlen($_POST['s_nom_biblioteca']) >= 1) {
		$nom_biblioteca = trim($_POST['s_nom_biblioteca']);
		$str_qry = "INSERT INTO biblioteca VALUES (0,'$nom_biblioteca');";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Biblioteca registrada!</h3>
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
			if(strlen($_POST['s_id_biblioteca']) >= 1){
				$id_biblioteca = trim($_POST['s_id_biblioteca']);
				$str_query = "SELECT * FROM biblioteca b WHERE b.id_biblioteca ='$id_biblioteca';";
			}else{
				$str_query = "SELECT * FROM biblioteca;";
			}
			$cursor = mysqli_query($conexion_bd, $str_query);

			while($regbiblioteca = mysqli_fetch_array($cursor)) {
				echo "<tr>\n";
				echo "<td>".$regbiblioteca['id_biblioteca']."</td>";
				echo "<td>".$regbiblioteca['nom_biblioteca']."</td>";
				echo "</tr\n>";
			}
			?>
	</table>
	</body>
<?php
}

if (isset($_POST['modify'])) {
	if (strlen($_POST['s_nom_biblioteca']) >= 1 && strlen($_POST['s_id_biblioteca']) >= 1) {
		$nom_biblioteca = trim($_POST['s_nom_biblioteca']);
		$id_biblioteca = trim($_POST['s_id_biblioteca']);
		$str_qry = "UPDATE biblioteca b SET b.nom_biblioteca='$nom_biblioteca'
					WHERE b.id_biblioteca ='$id_biblioteca';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Biblioteca actualizada!</h3>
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
	if (strlen($_POST['s_id_biblioteca']) >= 1) {
		$id_biblioteca = trim($_POST['s_id_biblioteca']);
		$str_qry = "DELETE FROM biblioteca a WHERE a.id_biblioteca ='$id_biblioteca';";
		$resultado_qry = mysqli_query($conexion_bd,$str_qry);
		if ($resultado_qry) {
			?>
			<h3 class="ok">¡Biblioteca eliminada!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Ingrese el ID de la biblioteca!</h3>
		<?php
	}
}

?>

