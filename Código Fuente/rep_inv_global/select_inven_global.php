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

     	$this->Cell(170, 10,'Reporte de Inventario Global',0,0,'C');
	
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
		$this->Cell(0,10,'rpt_inventario  '.date("Y/m/d").'  Pagina '.$this->PageNo(),0,0,'L');
	}
}

if (isset($_POST['print'])) {
	$pdf = new PDF_nueva();
	$pdf->AddPage();

	$pdf->SetFont('Arial','B',12);
	$pdf->SetFillColor(0,152,121);
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(70, 7, "Biblioteca", 1, 0, 'C',true);	
	$pdf->Cell(40, 7, "No. Titulos", 1, 0, 'C',true);
	$pdf->Cell(40, 7, "No. Ejemplares", 1, 0, 'C',true);
	$pdf->Ln();

	$total_t = 0;
	$total_e = 0;
	
	$str_consulta = "SELECT b.nom_biblioteca, COUNT(DISTINCT lb.id_libro), COUNT(lb.id_biblioteca) 
					FROM biblioteca b, libro_biblioteca lb 
					WHERE b.id_biblioteca = lb.id_biblioteca
					GROUP BY 1;";
	
	$cursor = mysqli_query($conexion_bd, $str_consulta);
	$pdf->SetFont('Arial','',12);
	$pdf->SetFillColor(255,255,255);
	$pdf->SetTextColor(0,0,0);
	while($reg_qry = mysqli_fetch_array($cursor)) {
			$pdf->Cell(70, 7, $reg_qry[0], 1,0,'L');
			$pdf->Cell(40, 7, $reg_qry[1], 1,0,'C');
			$pdf->Cell(40, 7, $reg_qry[2], 1,0,'C');
			$pdf->Ln();
			$total_e += (int) $reg_qry[2];
	}
	$temp_qry = "SELECT COUNT(DISTINCT lb.id_libro)
				FROM libro_biblioteca lb, libro l, biblioteca b
				WHERE lb.id_libro = l.id_libro
				AND b.id_biblioteca = lb.id_biblioteca;";
	$crsr_temp = mysqli_query($conexion_bd, $temp_qry);
	if($reg_temp = mysqli_fetch_array($crsr_temp)){
		$total_t = (int) $reg_temp[0];
	}
	$pdf->SetFont('Arial','B',12);
	$pdf->SetFillColor(0,152,121);
	$pdf->SetTextColor(255,255,255);
	$pdf->Cell(70, 7, "Total", 1,0,'C',true);
	$pdf->Cell(40, 7, $total_t, 1,0,'C',true);
	$pdf->Cell(40, 7, $total_e, 1,0,'C',true);
	$pdf->Ln();
	$pdf->Output('D','Reporte_Inventario_Global.pdf');

}
ob_end_flush(); 


if (isset($_POST['register'])) {
	$str_encabezado = "Reporte de Inventario Global";
	
?>
	<body>
	<h3 class="rep"> <?php echo $str_encabezado; ?> </h3>
	<table id="my_tab" class="content-table">
	<thead>
	<tr>
		<th> Biblioteca </th> <th> # Títulos </th> <th> # Ejemplares </th>
	</tr>
	</thead>
	<tbody>
	
<?php
	$total_t = 0;
	$total_e = 0;
	
	$str_consulta = "SELECT b.nom_biblioteca, COUNT(DISTINCT lb.id_libro), COUNT(lb.id_biblioteca) 
					FROM biblioteca b, libro_biblioteca lb 
					WHERE b.id_biblioteca = lb.id_biblioteca
					GROUP BY 1;";
	
	$cursor = mysqli_query($conexion_bd, $str_consulta);


	while($reg_qry = mysqli_fetch_array($cursor)) {
		echo "<tr>\n";
		echo "<td>".$reg_qry[0]."</td>";
		echo "<td>".$reg_qry[1]."</td>";
		echo "<td>".$reg_qry[2]."</td>";
		echo "</tr\n>";
		$total_e += (int) $reg_qry[2];
		
	}
	$temp_qry = "SELECT COUNT(DISTINCT lb.id_libro)
				FROM libro_biblioteca lb, libro l, biblioteca b
				WHERE lb.id_libro = l.id_libro
				AND b.id_biblioteca = lb.id_biblioteca;";
	$crsr_temp = mysqli_query($conexion_bd, $temp_qry);
	if($reg_temp = mysqli_fetch_array($crsr_temp)){
		$total_t = (int) $reg_temp[0];
	}
	echo "<tr>\n";
	echo "<td>"."Total"."</td>";
	echo "<td>".$total_t."</td>";
	echo "<td>".$total_e."</td>";
	echo "</tr\n>";
}

?>
  </table>
  </body>

