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

     	$this->Cell(200, 10,'Reporte de Inventario por Biblioteca',0,0,'C');
	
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

function mostrar(){
	
}

if (isset($_POST['print'])) {
	$pdf = new PDF_nueva();
	$pdf->AddPage();
	
	$id_biblioteca = $_POST['cbx_biblioteca'];
	$nom_biblioteca = $_POST['selected_text'];
	if($id_biblioteca == 0){
		$arr_id = array();
		$arr_nom = array();
		$temp_qry = "SELECT b.id_biblioteca, b.nom_biblioteca FROM biblioteca b ORDER BY 1;";
		$crsr = mysqli_query($conexion_bd, $temp_qry);
		while($reg_temp = mysqli_fetch_array($crsr)) {
			array_push($arr_id,$reg_temp[0]);
			array_push($arr_nom,$reg_temp[1]);
		}
		
		for($i = 0; $i < count($arr_id); $i++){
			$pdf->SetFont('Arial','B',12);
			$pdf->SetFillColor(0,152,121);
			$pdf->SetTextColor(255,255,255);
			$pdf->Cell(100, 7, "Biblioteca: ".$arr_nom[$i], 1, 0, 'C',true);
			$pdf->Ln();
			$pdf->Cell(100, 7, "Titulo", 1, 0, 'C',true);
			$pdf->Cell(40, 7, "No. Ejemplares", 1, 0, 'C',true);
			$pdf->Cell(40, 7, "Hay Disponibles", 1, 0, 'C',true);
			$pdf->Ln();

			$total_e = 0;
			$total_d = 0;
			
			$str_consulta1 = "SELECT l.titulo, COUNT(lb.id_biblioteca) 
							FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
							AND lb.id_biblioteca = '$arr_id[$i]'
							GROUP BY 1;";
			$str_consulta2 = "SELECT l.titulo, COUNT(lb.id_biblioteca) 
							FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
							AND lb.id_biblioteca = '$arr_id[$i]'
							AND lb.id_estatus = 1
							GROUP BY 1;";
			
			$crsr1 = mysqli_query($conexion_bd, $str_consulta1);
			$crsr2 = mysqli_query($conexion_bd, $str_consulta2);
			$pdf->SetFont('Arial','',12);
			$pdf->SetFillColor(255,255,255);
			$pdf->SetTextColor(0,0,0);
			while($reg_qry1 = mysqli_fetch_array($crsr1)) {
				$reg_qry2 = mysqli_fetch_array($crsr2);
				if(!($reg_qry1[1] == 0)){
					$pdf->Cell(100, 7, $reg_qry1[0], 1,0,'L');
					$pdf->Cell(40, 7, $reg_qry1[1], 1,0,'C');
					$pdf->Cell(40, 7, $reg_qry2[1], 1,0,'C');
					$pdf->Ln();
					$total_d += (int) $reg_qry2[1];
					$total_e += (int) $reg_qry1[1];
				}
			}
			$pdf->SetFont('Arial','B',12);
			$pdf->SetFillColor(0,152,121);
			$pdf->SetTextColor(255,255,255);
			$pdf->Cell(100, 7, "Total Biblioteca", 1,0,'C',true);
			$pdf->Cell(40, 7, $total_e, 1,0,'C',true);
			$pdf->Cell(40, 7, $total_d, 1,0,'C',true);
			$pdf->Ln();
			$pdf->Ln();
		}
		$pdf->Output('D','Reporte_Inventario_Biblioteca.pdf');
		
	}else{
		$pdf->SetFont('Arial','B',12);
		$pdf->SetFillColor(0,152,121);
		$pdf->SetTextColor(255,255,255);
		$pdf->Cell(100, 7, "Biblioteca: ".$nom_biblioteca, 1, 0, 'C',true);
		$pdf->Ln();
		$pdf->Cell(100, 7, "Titulo", 1, 0, 'C',true);
		$pdf->Cell(40, 7, "No. Ejemplares", 1, 0, 'C',true);
		$pdf->Cell(40, 7, "Hay Disponibles", 1, 0, 'C',true);
		$pdf->Ln();

		$total_e = 0;
		$total_d = 0;
		
		$str_consulta1 = "SELECT l.titulo, COUNT(lb.id_biblioteca)  
						FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
						AND lb.id_biblioteca = '$id_biblioteca'
						GROUP BY 1;";
		$str_consulta2 = "SELECT l.titulo, COUNT(lb.id_biblioteca) 
						FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
						AND lb.id_biblioteca = '$id_biblioteca'
						AND lb.id_estatus = 1
						GROUP BY 1;";
		
		$crsr1 = mysqli_query($conexion_bd, $str_consulta1);
		$crsr2 = mysqli_query($conexion_bd, $str_consulta2);
		$pdf->SetFont('Arial','',12);
		$pdf->SetFillColor(255,255,255);
		$pdf->SetTextColor(0,0,0);
		while($reg_qry1 = mysqli_fetch_array($crsr1)) {
			$reg_qry2 = mysqli_fetch_array($crsr2);
			if(!($reg_qry1[1] == 0)){
				$pdf->Cell(100, 7, $reg_qry1[0], 1,0,'L');
				$pdf->Cell(40, 7, $reg_qry1[1], 1,0,'C');
				$pdf->Cell(40, 7, $reg_qry2[1], 1,0,'C');
				$pdf->Ln();
				$total_d += (int) $reg_qry2[1];
				$total_e += (int) $reg_qry1[1];
			}
		}
		$pdf->SetFont('Arial','B',12);
		$pdf->SetFillColor(0,152,121);
		$pdf->SetTextColor(255,255,255);
		$pdf->Cell(100, 7, "Total Biblioteca", 1,0,'C',true);
		$pdf->Cell(40, 7, $total_e, 1,0,'C',true);
		$pdf->Cell(40, 7, $total_d, 1,0,'C',true);
		$pdf->Ln();
		$pdf->Output('D','Reporte_Inventario_Biblioteca.pdf');
	}
}
ob_end_flush(); 


if (isset($_POST['register'])){
	$id_biblioteca = $_POST['cbx_biblioteca'];
	$nom_biblioteca = $_POST['selected_text'];
	$str_encabezado = "Reporte de Inventario por Biblioteca";
	?>
	<body>
	<h3 class="rep"> <?php echo $str_encabezado; ?> </h3>
	</body>
<?php
	if($id_biblioteca == 0){
		$arr_id = array();
		$arr_nom = array();
		$temp_qry = "SELECT b.id_biblioteca, b.nom_biblioteca FROM biblioteca b ORDER BY 1;";
		$crsr = mysqli_query($conexion_bd, $temp_qry);
		while($reg_temp = mysqli_fetch_array($crsr)) {
			array_push($arr_id,$reg_temp[0]);
			array_push($arr_nom,$reg_temp[1]);
		}
		
		for($i = 0; $i < count($arr_id); $i++){
?>
			<body>
			<table id="my_tab" class="content-table">
			<thead>
			<tr>
<?php
				echo "<th> Biblioteca: ".$arr_nom[$i]."</th>";
?>
			</tr>
			<tr>
				<th> Título </th> <th> # Ejemplares </th> <th> # Ejemplares Disponibles </th>
			</tr>
			</thead>
			<tbody>
			
<?php
			$total_e = 0;
			$total_d = 0;
			
			$str_consulta1 = "SELECT l.titulo, COUNT(lb.id_biblioteca) 
							FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
							AND lb.id_biblioteca = '$arr_id[$i]'
							GROUP BY 1;";
			$str_consulta2 = "SELECT l.titulo, COUNT(lb.id_biblioteca) 
							FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
							AND lb.id_biblioteca = '$arr_id[$i]'
							AND lb.id_estatus = 1
							GROUP BY 1;";
			
			$crsr1 = mysqli_query($conexion_bd, $str_consulta1);
			$crsr2 = mysqli_query($conexion_bd, $str_consulta2);
			
			while($reg_qry1 = mysqli_fetch_array($crsr1)) {
				$reg_qry2 = mysqli_fetch_array($crsr2);
				if(!($reg_qry1[1] == 0)){
					echo "<tr>\n";
					echo "<td>".$reg_qry1[0]."</td>";
					echo "<td>".$reg_qry1[1]."</td>";
					echo "<td>".$reg_qry2[1]."</td>";
					echo "</tr\n>";
					
					$total_d += (int) $reg_qry2[1];
					$total_e += (int) $reg_qry1[1];
				}
			}
			echo "<tr>\n";
			echo "<td>"."Total Biblioteca"."</td>";
			echo "<td>".$total_e."</td>";
			echo "<td>".$total_d."</td>";
			echo "</tr\n>";
		}
?>
		  </table>
		  </body>
<?php
	}else{
?>
			<body>
			<table id="my_tab" class="content-table">
			<thead>
			<tr>
<?php
			echo "<th> Biblioteca: ".$nom_biblioteca."</th>";
?>
			</tr>
			<tr>
				<th> Título </th> <th> # Ejemplares </th> <th> # Ejemplares Disponibles </th>
			</tr>
			</thead>
			<tbody>
			
<?php
			$total_e = 0;
			$total_d = 0;
			
			$str_consulta1 = "SELECT l.titulo, COUNT(lb.id_biblioteca)  
							FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
							AND lb.id_biblioteca = '$id_biblioteca'
							GROUP BY 1;";
			$str_consulta2 = "SELECT l.titulo, COUNT(lb.id_biblioteca) 
							FROM libro l LEFT JOIN libro_biblioteca lb ON l.id_libro = lb.id_libro 
							AND lb.id_biblioteca = '$id_biblioteca'
							AND lb.id_estatus = 1
							GROUP BY 1;";
			
			$crsr1 = mysqli_query($conexion_bd, $str_consulta1);
			$crsr2 = mysqli_query($conexion_bd, $str_consulta2);

			while($reg_qry1 = mysqli_fetch_array($crsr1)) {
				$reg_qry2 = mysqli_fetch_array($crsr2);
				if(!($reg_qry1[1] == 0)){
					echo "<tr>\n";
					echo "<td>".$reg_qry1[0]."</td>";
					echo "<td>".$reg_qry1[1]."</td>";
					echo "<td>".$reg_qry2[1]."</td>";
					echo "</tr\n>";
					
					$total_d += (int) $reg_qry2[1];
					$total_e += (int) $reg_qry1[1];
				}
			}

			echo "<tr>\n";
			echo "<td>"."Total Biblioteca"."</td>";
			echo "<td>".$total_e."</td>";
			echo "<td>".$total_d."</td>";
			echo "</tr\n>";
	}
}

?>
		  </table>
		  </body>
