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

     	$this->Cell(175, 10,'Boleta de Devolucion',0,0,'C');
	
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
		$this->Cell(0,10,'rpt_devolucion  '.date("Y/m/d").'  Pagina '.$this->PageNo(),0,0,'L');
	}
}


if (isset($_POST['register'])) {	
	$pdf = new PDF_nueva();
	$pdf->AddPage('L');
	$band = true;
	if (count($_POST["s_id_lib"]) >= 1 && strlen($_POST['s_fecha_devolucion']) >= 1) {
		//Insertamos el préstamo en enc_prestamo
		//$id_empleado = trim($_POST['s_id_empleado']);
		$id_empleado = trim($_SESSION['idEmpleado']);
		$fecha_devolucion = trim($_POST['s_fecha_devolucion']);
		$aux = "SELECT MAX(d.id_devolucion) FROM devolucion d;";
		$qry_aux = mysqli_query($conexion_bd, $aux);
		$renglon = mysqli_fetch_array($qry_aux);
		$id_ini = (int)$renglon[0] + 1;
		for($i = 0; $i < count($_POST["s_id_lib"]); $i++){
			$id_det_prestamo = $_POST["s_id_lib"][$i];
			$str_qry = "INSERT INTO devolucion VALUES (0,'$id_det_prestamo','$id_empleado','$fecha_devolucion');";
			if($res = mysqli_query($conexion_bd,$str_qry)){
				/*$str_update= "UPDATE libro_biblioteca lb SET lb.id_estatus = 1
						WHERE lb.id_libro_biblioteca = (SELECT dp.id_libro_biblioteca 
														FROM det_prestamo dp
														WHERE dp.id_det_prestamo = '$id_det_prestamo');";
				mysqli_query($conexion_bd,$str_update);*/
			}else{
				//Si falló la inserción, no haremos PDF.
				$band = false;
			}
		}
		
		$aux = "SELECT MAX(d.id_devolucion) FROM devolucion d;";
		$qry_aux = mysqli_query($conexion_bd, $aux);
		$renglon = mysqli_fetch_array($qry_aux);
		$id_fin = (int)$renglon[0];
		//Crea el reporte en PDF
		if($band){
			$pdf->SetFont('Arial','B',12);
			$pdf->Cell(200, 7, "Le atendio: ".$_SESSION['nomEmpleado']." ".$_SESSION['apeEmpleado'].".", 0, 0, 'L');
			$pdf->Ln();
			$pdf->Cell(200, 7, "Proceso realizado en la fecha: ".date("d/m/Y",strtotime($fecha_devolucion)), 0, 0, 'L');
			$pdf->Ln();
			$pdf->Ln();
			$pdf->Cell(35, 7, "ID devolucion", 1, 0, 'C');
			$pdf->Cell(35, 7, "ID prestamo", 1, 0, 'C');
			$pdf->Cell(35, 7, "ID ejemplar", 1, 0, 'C');
			$pdf->Cell(80, 7, "Titulo", 1, 0, 'C');
			$pdf->Ln();
			$pdf->SetFont('Arial','',12);
			
			$str_rep = "SELECT d.id_devolucion, d.id_det_prestamo, lb.id_libro_biblioteca, l.titulo
						FROM devolucion d, libro_biblioteca lb, libro l, det_prestamo dp
						WHERE d.id_det_prestamo = dp.id_det_prestamo
						AND dp.id_libro_biblioteca = lb.id_libro_biblioteca
						AND lb.id_libro = l.id_libro
						AND d.id_devolucion BETWEEN '$id_ini' AND '$id_fin';";
			$qry_aux = mysqli_query($conexion_bd, $str_rep);
			while($ren_rep = mysqli_fetch_array($qry_aux)){
				$pdf->Cell(35, 7, $ren_rep[0], 1, 0, 'C');
				$pdf->Cell(35, 7, $ren_rep[1], 1, 0, 'C');
				$pdf->Cell(35, 7, $ren_rep[2], 1, 0, 'C');
				$pdf->Cell(80, 7, $ren_rep[3], 1, 0, 'L');
				$pdf->Ln();
			}
			$pdf->Output('D','Boleta_Devolucion.pdf');
		}
		?>
		<h3 class="ok">¡Devolución registrada!</h3>
		<?php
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

