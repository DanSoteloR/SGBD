<?php
		
require('connect_bd.php');

if (isset($_POST['register'])) {	
	$id_libro = $_POST['cbx_libro'];
	$id_tema = $_POST['cbx_tema'];
	if ($id_libro != 0 && $id_tema != 0) {
		$str_qry = "INSERT INTO libro_tema VALUES (0,'$id_libro','$id_tema');";
		if ($resultado = mysqli_query($conexion_bd,$str_qry)) {
			?>
			<h3 class="ok">¡Tema agregado!</h3>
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
