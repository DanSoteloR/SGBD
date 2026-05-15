
<!DOCTYPE htlm>
<html>
<head>
	<meta charset="UTF-8">
	<title>Login | Sistema Bibliotecario</title>
	<link rel="stylesheet" type="text/css" href="estilo.css">
	<link rel="stylesheet" type="text/css" href="../estilos/nav-estilo.css">
	<link rel="stylesheet" type="text/css" href="../estilos/pie-estilo.css">
</head>
<body>
	<?php require("../nav_proc.php"); ?>
	<section id="container">
		<form action="" id="combo" name="combo" method="POST">
			<h1>INICIAR SESIÓN</h1>
			
			<input type="text" name="s_usuario" placeholder="Nombre y apellido">
			<input type="password" name="s_password" placeholder="Contraseña">
		<!--	<div class="alert"><?php echo isset($alert) ? $alert : ''; ?></div> -->
			<input type="submit" value="Ingresar a préstamos" name="go_prestamo">
			<input type="submit" value="Ingresar a devoluciones" name="go_devolucion">
		</form>
	</section>
</body>
<?php require("../pie_pagina.php"); ?>
</htlm>

<?php
	$alert = '';
	
	session_start();
	/*Desde aquí
	$_SESSION = array();
	if (ini_get("session.use_cookies")) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000,
			$params["path"], $params["domain"],
			$params["secure"], $params["httponly"]
		);
	}
	session_destroy();
	//Hasta aquí*/
	if(!empty($_SESSION['active'])){
		if($_SESSION['proceso'] == 1){
			header('location: ../prestamo/');
		}else if($_SESSION['proceso'] == 2){
			header('location: ../devolucion/');
		}
	}else{
		if(!empty($_POST)){
			if(empty($_POST['s_usuario']) || empty($_POST['s_password'])){
				?>
				<h3 class="bad">¡Ingrese su nombre y contraseña!</h3>
				<?php
				//$alert = 'Ingrese su nombre y contraseña';
			}else{
				require_once('connect_bd.php');
				
				$usuario = trim($_POST['s_usuario']);
				$password = trim($_POST['s_password']);
				$partes = explode(" ", $usuario);
				$nom_empleado = $partes[0];
				$ape_empleado = $partes[1];
				$str_qry = "SELECT * FROM empleado e 
							WHERE e.nom_empleado = '$nom_empleado'
							AND e.ape_empleado = '$ape_empleado'
							AND e.psw_empleado = '$password';";
				$query = mysqli_query($conexion_bd,$str_qry);
				mysqli_close($conexion_bd);
				$datos = mysqli_fetch_array($query);
				if($datos > 0){
					$_SESSION['active'] = true;
					$_SESSION['idEmpleado'] = $datos[0];
					$_SESSION['nomEmpleado'] = $datos[1];
					$_SESSION['apeEmpleado'] = $datos[2];
					$_SESSION['pswEmpleado'] = $datos[3];
					if(isset($_POST['go_prestamo'])){
						header('location: ../prestamo/');
						$_SESSION['proceso'] = 1;
					}else if(isset($_POST['go_devolucion'])){
						header('location: ../devolucion/');
						$_SESSION['proceso'] = 2;
					}
				}else{
					//$alert = '*El nombre o la contraseña son incorrectos.';
					?>
					<h3 class="bad">¡El nombre o la contraseña son incorrectos!</h3>
					<?php
					session_destroy(); //Importante
				}
			}
		}
	}
?>