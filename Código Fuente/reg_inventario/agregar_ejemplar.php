<?php

ob_start();	
require('connect_bd.php');
require('D:\Program Files\xampp\fpdf\fpdf.php');

class PDF_nueva extends FPDF
{
   //Cabecera de página
   function Header()
   {
     	/*$this->SetFont('Arial','B',18);
		$this->Ln();	
     	$this->Cell(175, 10,'Etiquetas',0,0,'L');
		$this->Ln();
		$this->Ln();
		$this->Ln();*/
   }
   
	function Footer()
	{
		// Go to 1.5 cm from bottom
		$this->SetY(-15);
	}
}

if (isset($_POST['register'])) {	
	$id_biblioteca = $_POST['cbx_biblioteca'];
	$id_libro = $_POST['cbx_libro'];
	$titulo = $_POST['selected_text'];
	if (strlen($_POST['s_num_ejemplares']) >= 1 && $id_biblioteca != 0 && $id_libro != 0) {
		$pdf = new PDF_nueva();
		$pdf->AddPage();
		$pdf->SetFont('Arial','B',18);
		$pdf->Ln();	
     	$pdf->Cell(175, 10,'Etiquetas',0,0,'L');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Ln();
		$pdf->Write(3,"\n");
		$pdf->SetFont('Arial','',8);
		$band = true;
		$num_ejemplares = trim($_POST['s_num_ejemplares']);
		$temp = "SELECT MAX(lb.id_libro_biblioteca) FROM libro_biblioteca lb;";
		$qry_temp = mysqli_query($conexion_bd, $temp);
		$renglon = mysqli_fetch_array($qry_temp);
		$id_lb = (int)$renglon[0] + 1;
		$cont = 0;
		for($i = 0; $i < $num_ejemplares; $i++){
			$str_qry = "INSERT INTO libro_biblioteca VALUES (0,'$id_libro','$id_biblioteca',1);";
			if($resultado = mysqli_query($conexion_bd,$str_qry)){
				$pdf->Image('cod_barras.jpg',15,20+($cont*48),48,27);
				$pdf->Write(12,"      ".$titulo."-".$id_lb);
				//$pdf->Cell(57, 24, $titulo."-".$id_lb, 0, 0, 'C');
				$pdf->Write(12,"\n\n");
				$pdf->Ln();
				$pdf->Ln();
			}else{
				$band = false;
			}
			$id_lb++;
			$cont++;
			if((($i+1) % 5) == 0){
				$pdf->AddPage();
				
				$pdf->Ln();	
				$pdf->Cell(105, 11,'',0,0,'L');
				$pdf->Ln();
				$pdf->Ln();
				$cont = 0;
			}
		}

		if ($band) {
			$pdf->Output('D','Etiquetas_Ejemplares.pdf');
			?>
			<h3 class="ok">¡Ejemplares registrados!</h3>
			<?php
		} else {
			?>
			<h3 class="bad">¡Error al insertar ejemplares!</h3>
			<?php
		}
	} else {
		?>
		<h3 class="bad">¡Por favor llene los campos vacios!</h3>
		<?php
	}
}
ob_end_flush();


?>

