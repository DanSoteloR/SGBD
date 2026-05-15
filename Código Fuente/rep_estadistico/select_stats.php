<?php
ob_start();
require('../connect_bd.php');
require('D:\Program Files\xampp\fpdf\fpdf.php');

class PDF_nueva extends FPDF
{
   //Cabecera de página
   function Header()
   {
		$this->Image('Logo_de_la_UAEMex.png',10,10,32,30);
     	$this->SetFont('Arial','B',18);
		$this->Ln();
		$this->Cell(10, 10,'',0,0,'C');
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
		$this->Cell(0,10,'Generado el: '.date("d/m/Y").' - Pagina '.$this->PageNo(),0,0,'L');
	}
}

function fechaMasReciente($f1, $f2){
	if($f1 > $f2){
		return true;
	}else{
		return false;
	}
}

if (isset($_POST['print1'])) {
	$pdf = new PDF_nueva();
	$pdf->AddPage('L');
	$pdf->SetFont('Arial','B',16);
	
	$str_encabezado = "Reporte Estadistico de Libros por Biblioteca";
	$pdf->Cell(230, 7, $str_encabezado, 0, 0, 'L');
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFillColor(0,152,121);
	$pdf->SetTextColor(255,255,255);
	$pdf->SetFont('Arial','B',12);
	$pdf->Cell(60, 7, "Biblioteca", 1, 0, 'C',true);
	$pdf->Cell(35, 7, "Total Titulos", 1, 0, 'C',true);
	$pdf->Cell(35, 7, "Total Ejemplares", 1, 0, 'C',true);
	$pdf->Ln();

	$str_consulta = "SELECT b.nom_biblioteca, COUNT(DISTINCT lb.id_libro), COUNT(lb.id_libro_biblioteca) 
					FROM biblioteca b INNER JOIN libro_biblioteca lb ON b.id_biblioteca = lb.id_biblioteca
					GROUP BY 1 ORDER BY 1;";
					
	$crsr = mysqli_query($conexion_bd, $str_consulta);
	$pdf->SetFillColor(255,255,255);
	$pdf->SetTextColor(0,0,0);
	$pdf->SetFont('Arial','',12);
	while($reg_qry = mysqli_fetch_array($crsr)) {
		$pdf->Cell(60, 7, $reg_qry[0], 1, 0, 'L');
		$pdf->Cell(35, 7, $reg_qry[1], 1, 0, 'R');
		$pdf->Cell(35, 7, $reg_qry[2], 1, 0, 'R');
		$pdf->Ln();
	}

	$pdf->Output('D','Rprt_Estadistico_Libros.pdf');
}

if (isset($_POST['print2'])) {
	$fecha_inicial = trim($_POST['s_fecha_inicial']);
	$fecha_final = trim($_POST['s_fecha_final']);
	if(strlen($fecha_inicial) >= 1 && strlen($fecha_inicial) >= 1
		&& fechaMasReciente($fecha_final,$fecha_inicial)){
		$pdf = new PDF_nueva();
		$pdf->AddPage('L');
		$pdf->SetFont('Arial','B',16);
		
		$str_encabezado = "Reporte Estadistico de Prestamos por Biblioteca de ";
		$str_encabezado .= date("d/m/Y",strtotime($fecha_inicial))." a ".date("d/m/Y",strtotime($fecha_final)).":";
		$pdf->Cell(230, 7, $str_encabezado, 0, 0, 'L');
		$pdf->Ln();
		$pdf->Ln();
		$pdf->SetFillColor(0,152,121);
		$pdf->SetTextColor(255,255,255);	
		$pdf->SetFont('Arial','B',12);
		$pdf->Cell(60, 7, "Biblioteca", 1, 0, 'C',true);
		$pdf->Cell(35, 7, "Total Prestamos", 1, 0, 'C',true);
		$pdf->Ln();

		$str_consulta = "SELECT b.nom_biblioteca, COUNT(dp.id_det_prestamo) 
						FROM biblioteca b, det_prestamo dp, libro_biblioteca lb, enc_prestamo ep
						WHERE dp.id_libro_biblioteca = lb.id_libro_biblioteca
						AND lb.id_biblioteca = b.id_biblioteca
						AND dp.id_enc_prestamo = ep.id_enc_prestamo
						AND ep.fecha_prestamo BETWEEN '$fecha_inicial' AND '$fecha_final'
						GROUP BY 1 ORDER BY 2;";
						
		$crsr = mysqli_query($conexion_bd, $str_consulta);
		$pdf->SetFillColor(255,255,255);
		$pdf->SetTextColor(0,0,0);
		$pdf->SetFont('Arial','',12);
		while($reg_qry = mysqli_fetch_array($crsr)) {
			$pdf->Cell(60, 7, $reg_qry[0], 1, 0, 'L');
			$pdf->Cell(35, 7, $reg_qry[1], 1, 0, 'R');
			$pdf->Ln();
		}

		$pdf->Output('D','Rprt_Estad_Prestamos.pdf');
	} else {
		?>
		<h3 class="bad">¡Por favor seleccione las fechas adecuadas!</h3>
		<?php
	}
}
ob_end_flush(); 

if (isset($_POST['show1'])) {
	$str_encabezado = "Reporte Estadistico de Libros por Biblioteca";
	
?>
	<body>
	<h3 class="rep"> <?php echo $str_encabezado; ?> </h3>
	<table id="my_tab" class="content-table">
	<thead>
	<tr>
		<th> Biblioteca </th> <th> Total Libros </th> <th> Total Ejemplares </th>
	</tr>
	</thead>
	<tbody>
	
<?php

	$str_consulta = "SELECT b.nom_biblioteca, COUNT(DISTINCT lb.id_libro), COUNT(lb.id_libro_biblioteca) 
					FROM biblioteca b INNER JOIN libro_biblioteca lb ON b.id_biblioteca = lb.id_biblioteca
					GROUP BY 1 ORDER BY 1;";
					
	$crsr = mysqli_query($conexion_bd, $str_consulta);

	while($reg_qry = mysqli_fetch_array($crsr)) {
		echo "<tr>\n";
		echo "<td>".$reg_qry[0]."</td>";
		echo "<td>".$reg_qry[1]."</td>";
		echo "<td>".$reg_qry[2]."</td>";
		echo "</tr\n>";
	}
}

?>
  </table>
  </body>


<?php
if (isset($_POST['show2'])) {
	$fecha_inicial = trim($_POST['s_fecha_inicial']);
	$fecha_final = trim($_POST['s_fecha_final']);
	if(strlen($fecha_inicial) >= 1 && strlen($fecha_inicial) >= 1
		&& fechaMasReciente($fecha_final,$fecha_inicial)){
		$str_encabezado = "Reporte Estadistico de Prestamos por Biblioteca de ";
		$str_encabezado .= date("d/m/Y",strtotime($fecha_inicial))." a ".date("d/m/Y",strtotime($fecha_final)).":";

?>
	<body>
	<h3 class="rep"> <?php echo $str_encabezado; ?> </h3>
	<table id="my_tab2" class="content-table">
	<thead>
	<tr>
		<th> Biblioteca </th> <th> Total Prestamos </th>
	</tr>
	</thead>
	<tbody>
	
<?php

		$str_consulta = "SELECT b.nom_biblioteca, COUNT(dp.id_det_prestamo) 
						FROM biblioteca b, det_prestamo dp, libro_biblioteca lb, enc_prestamo ep
						WHERE dp.id_libro_biblioteca = lb.id_libro_biblioteca
						AND lb.id_biblioteca = b.id_biblioteca
						AND dp.id_enc_prestamo = ep.id_enc_prestamo
						AND ep.fecha_prestamo BETWEEN '$fecha_inicial' AND '$fecha_final'
						GROUP BY 1 ORDER BY 1;";
						
		$crsr = mysqli_query($conexion_bd, $str_consulta);

		while($reg_qry = mysqli_fetch_array($crsr)) {
			echo "<tr>\n";
			echo "<td>".$reg_qry[0]."</td>";
			echo "<td>".$reg_qry[1]."</td>";
			echo "</tr\n>";
		}
	} else {
		?>
		<h3 class="bad">¡Por favor seleccione las fechas adecuadas!</h3>
		<?php
	}
}

?>
  </table>
  </body>
