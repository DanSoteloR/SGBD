<?php
		
require('connect_bd.php');


if (isset($_POST['register'])) {	
	$id_editorial = $_POST['cbx_editorial'];
	if (strlen($_POST['s_isbn']) >= 1 && strlen($_POST['s_titulo']) >= 1 &&
			$id_editorial != 0) {
		$isbn = trim($_POST['s_isbn']);
		$titulo = trim($_POST['s_titulo']);

		$str_qry = "INSERT INTO libro VALUES (0,'$isbn','$titulo','$id_editorial');";
		if ($resultado = mysqli_query($conexion_bd,$str_qry)) {
			?>
			<h3 class="ok">¡Libro registrado!</h3>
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

?>

