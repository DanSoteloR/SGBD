<?php
		
require('connect_bd.php');

if (isset($_POST['register'])) {	
	$id_libro = $_POST['cbx_libro'];
	$id_autor = $_POST['cbx_autor'];
	if ($id_libro != 0 && $id_autor != 0) {
		$str_qry = "INSERT INTO libro_autor VALUES (0,'$id_libro','$id_autor');";
		if ($resultado = mysqli_query($conexion_bd,$str_qry)) {
			?>
			<h3 class="ok">¡Autor agregado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error inesperado!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Por favor seleccione ambos valores!</h3>
		<?php
	}
}

?>
