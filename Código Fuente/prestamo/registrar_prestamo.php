<?php
ob_start();	
require('../connect_bd.php');
require('D:\Program Files\xampp\fpdf\fpdf.php');

class PDF_nueva extends FPDF
{
   //Cabecera de página
   function Header()
   {
		$this->Image('Logo_de_la_UAEMex.png',10,5,32,30);
     	$this->SetFont('Arial','B',18);
	
	
		$this->Ln();	

     	$this->Cell(175, 10,'Boleta de Prestamo',0,0,'C');
	
		$this->Ln();
		$this->Ln();
		$this->Ln();
   }
   
	function Footer()
	{
		// Go to 1.5 cm from bottom
		$this->SetY(-15);
		// Select Arial italic 8
		$this->SetFont('Arial','I',10);
		// Print centered page number
		date_default_timezone_set('America/Mexico_City');
		$this->Cell(0,10,'rpt_prestamo  '.date("Y/m/d").'  Pagina '.$this->PageNo(),0,0,'L');
	}
}


if (isset($_POST['register'])) {	
	$pdf = new PDF_nueva();
	$pdf->AddPage('L');
	$band = true;
	if (strlen($_POST['s_usuario']) >= 1 && strlen($_POST['s_fecha_prestamo']) >= 1 &&
		count($_POST["s_id_lib"]) >= 1) {
		//Insertamos el préstamo en enc_prestamo
		//$id_empleado = trim($_POST['s_id_empleado']);
		$id_empleado = trim($_SESSION['idEmpleado']);
		$usuario = trim($_POST['s_usuario']);
		$partes = explode(" ", $usuario);
		$nom_usuario = $partes[0];
		$ape_usuario = $partes[1];
		$aux = "SELECT u.id_usuario FROM usuario u
				WHERE u.nom_usuario = '$nom_usuario'
				AND u.ape_usuario = '$ape_usuario'";
		$cursor_aux = mysqli_query($conexion_bd,$aux);
		$res_aux = mysqli_fetch_array($cursor_aux);
		$id_usuario = (int)$res_aux[0];
		$fecha_prestamo = trim($_POST['s_fecha_prestamo']);
		$dias = trim($_POST['cbx_dias']);
		$str_qry = "INSERT INTO enc_prestamo VALUES (0,'$id_empleado','$id_usuario','$fecha_prestamo',DATE_ADD('$fecha_prestamo',INTERVAL '$dias' DAY));";
		
		if ($resultado = mysqli_query($conexion_bd,$str_qry)) {
			//Insertamos cada libro en det_prestamo
			$aux = "SELECT MAX(ep.id_enc_prestamo) FROM enc_prestamo ep;";
			$qry_aux = mysqli_query($conexion_bd, $aux);
			$renglon = mysqli_fetch_array($qry_aux);
			$id_enc_prestamo = (int)$renglon[0];
			for($i = 0; $i < count($_POST["s_id_lib"]); $i++){
				$id_libro_biblioteca = $_POST["s_id_lib"][$i];
				$str_temp1 = "INSERT INTO det_prestamo VALUES (0,'$id_enc_prestamo','$id_libro_biblioteca');";
				
				if($res = mysqli_query($conexion_bd,$str_temp1)){
					/*$str_temp2 = "UPDATE libro_biblioteca SET id_estatus=2 
									WHERE id_libro_biblioteca='$id_libro_biblioteca';";
					mysqli_query($conexion_bd,$str_temp2);*/
				}else{
					//Si falló la inserción, no haremos PDF.
					$band = false;
				}
			}
			//Crea el reporte en PDF
			if($band){
				$str_rep = "SELECT ep.id_enc_prestamo, e.nom_empleado, e.ape_empleado, u.nom_usuario, u.ape_usuario,
							ep.fecha_prestamo, ep.fec_lim_devolucion
							FROM empleado e, usuario u, enc_prestamo ep
							WHERE e.id_empleado = '$id_empleado'
							AND u.id_usuario = '$id_usuario'
							AND ep.id_enc_prestamo = '$id_enc_prestamo';";
				$qry_aux = mysqli_query($conexion_bd, $str_rep);
				$ren_rep = mysqli_fetch_array($qry_aux);
				
				$pdf->SetFont('Arial','B',12);
				$pdf->Cell(100, 10,"Resumen",0,0,'L');
				$pdf->Ln();
				$pdf->Cell(35, 7, "ID transaccion", 1, 0, 'C');
				$pdf->Cell(50, 7, "Empleado", 1, 0, 'C');
				$pdf->Cell(50, 7, "Usuario", 1, 0, 'C');
				$pdf->Cell(50, 7, "Fecha del prestamo", 1, 0, 'C');
				$pdf->Cell(50, 7, "Fecha lim. de devol.", 1, 0, 'C');
				$pdf->Ln();
				$pdf->SetFont('Arial','',12);
				$pdf->Cell(35, 7, $ren_rep[0], 1, 0, 'C');
				$pdf->Cell(50, 7, $ren_rep[1]." ".$ren_rep[2], 1, 0, 'C');
				$pdf->Cell(50, 7, $ren_rep[3]." ".$ren_rep[4], 1, 0, 'C');
				$pdf->Cell(50, 7, date("d/m/Y",strtotime($ren_rep[5])), 1, 0, 'C');
				$pdf->Cell(50, 7, date("d/m/Y",strtotime($ren_rep[6])), 1, 0, 'C');
				$pdf->Ln();
				$pdf->Ln();
				$pdf->SetFont('Arial','B',12);
				$pdf->Cell(100, 10,"Libros prestados",0,0,'L');
				$pdf->Ln();
				$pdf->Cell(35, 7, "ID prestamo", 1, 0, 'C');
				$pdf->Cell(80, 7, "Titulo", 1, 0, 'C');
				$pdf->Cell(35, 7, "ID Ejemplar", 1, 0, 'C');
				$pdf->Ln();
				$pdf->SetFont('Arial','',12);
				//Tremos los libros que se prestaron
				$str_rep = "SELECT dp.id_det_prestamo, l.titulo, dp.id_libro_biblioteca FROM libro l, det_prestamo dp, libro_biblioteca lb
							WHERE dp.id_enc_prestamo = '$id_enc_prestamo'
							AND dp.id_libro_biblioteca = lb.id_libro_biblioteca
							AND lb.id_libro = l.id_libro;";
							
				$qry_aux = mysqli_query($conexion_bd, $str_rep);
				while($ren_rep = mysqli_fetch_array($qry_aux)){
					$pdf->Cell(35, 7, $ren_rep[0], 1, 0, 'C');
					$pdf->Cell(80, 7, $ren_rep[1], 1, 0, 'L');
					$pdf->Cell(35, 7, $ren_rep[2], 1, 0, 'C');
					$pdf->Ln();
				}
				$pdf->Output('D','Boleta_Prestamo.pdf');
			}
			?>
			<h3 class="ok">¡Préstamo registrado!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error al registrar préstamo!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Por favor llene los campos vacios!</h3>
		<?php
	}
}
ob_end_flush(); 

if (isset($_POST['exit'])) {
	$_SESSION = array();
	if (ini_get("session.use_cookies")) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000,
			$params["path"], $params["domain"],
			$params["secure"], $params["httponly"]
		);
	}
	session_destroy();
	
	header('location: ../login/');
}

?>

