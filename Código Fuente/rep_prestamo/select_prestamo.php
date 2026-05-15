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
		$this->Cell(0,10,'Generado el: '.date("Y/m/d").' - Pagina '.$this->PageNo(),0,0,'L');
	}
}

function fechaMasReciente($f1, $f2){
	if($f1 > $f2){
		return true;
	}else{
		return false;
	}
}

if (isset($_POST['print'])) {
	$fecha_inicial = trim($_POST['s_fecha_inicial']);
	$fecha_final = trim($_POST['s_fecha_final']);
	if(strlen($fecha_inicial) >= 1 && strlen($fecha_inicial) >= 1
		&& fechaMasReciente($fecha_final,$fecha_inicial)){
		$pdf = new PDF_nueva();
		$pdf->AddPage('L');
		$pdf->SetFont('Arial','B',16);
		
		$id_biblioteca = $_POST['cbx_biblioteca'];
		$nom_biblioteca = $_POST['selected_text'];

		$pdf->Cell(230, 7, "Reporte de prestamos de ".date("d/m/Y",strtotime($fecha_inicial))." a ".date("d/m/Y",strtotime($fecha_final)).":", 0, 0, 'C');
		$pdf->Ln();
		$pdf->Ln();
		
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
				$pdf->Cell(230, 7, "Biblioteca: ".$arr_nom[$i], 1, 0, 'C',true);
				$pdf->Ln();
				$pdf->Cell(80, 7, "Titulo", 1, 0, 'C',true);
				$pdf->Cell(50, 7, "Usuario", 1, 0, 'C',true);
				$pdf->Cell(50, 7, "Fecha de prestamo", 1, 0, 'C',true);
				$pdf->Cell(50, 7, "Fecha de devolucion", 1, 0, 'C',true);
				$pdf->Ln();

				$str_consulta = "SELECT l.titulo, u.nom_usuario, u.ape_usuario, ep.fecha_prestamo, d.fecha_devolucion
								FROM det_prestamo dp
								LEFT JOIN devolucion d ON dp.id_det_prestamo = d.id_det_prestamo
								INNER JOIN libro_biblioteca lb ON dp.id_libro_biblioteca = lb.id_libro_biblioteca
								INNER JOIN enc_prestamo ep ON dp.id_enc_prestamo = ep.id_enc_prestamo
								INNER JOIN libro l ON lb.id_libro = l.id_libro
								INNER JOIN usuario u ON ep.id_usuario = u.id_usuario
								WHERE lb.id_biblioteca = '$arr_id[$i]'
								AND ep.fecha_prestamo BETWEEN '$fecha_inicial' AND '$fecha_final'
								ORDER BY 3 DESC;";
								
				$crsr = mysqli_query($conexion_bd, $str_consulta);
				
				$pdf->SetFont('Arial','',12);
				$pdf->SetFillColor(255,255,255);
				$pdf->SetTextColor(0,0,0);
				while($reg_qry = mysqli_fetch_array($crsr)) {
					$pdf->Cell(80, 7, $reg_qry[0], 1, 0, 'L');
					$pdf->Cell(50, 7, $reg_qry[1]." ".$reg_qry[2], 1, 0, 'C');
					$pdf->Cell(50, 7, date("d/m/Y",strtotime($reg_qry[3])), 1, 0, 'C');
					if(strlen($reg_qry[4] > 0)){
						$pdf->Cell(50, 7, date("d/m/Y",strtotime($reg_qry[4])), 1, 0, 'C');
					}else{
						$pdf->Cell(50, 7, "-", 1, 0, 'C');
					}
					$pdf->Ln();
				}
				$pdf->Ln();
				
			}
			
		}else{
			$pdf->SetFont('Arial','B',12);
			$pdf->SetFillColor(0,152,121);
			$pdf->SetTextColor(255,255,255);
			$pdf->Cell(230, 7, "Biblioteca: ".$nom_biblioteca, 1, 0, 'C',true);
			$pdf->Ln();
			$pdf->Cell(80, 7, "Titulo", 1, 0, 'C',true);
			$pdf->Cell(50, 7, "Usuario", 1, 0, 'C',true);
			$pdf->Cell(50, 7, "Fecha de prestamo", 1, 0, 'C',true);
			$pdf->Cell(50, 7, "Fecha de devolucion", 1, 0, 'C',true);
			$pdf->Ln();

			$str_consulta = "SELECT l.titulo, u.nom_usuario, u.ape_usuario, ep.fecha_prestamo, d.fecha_devolucion
							FROM det_prestamo dp
							LEFT JOIN devolucion d ON dp.id_det_prestamo = d.id_det_prestamo
							INNER JOIN libro_biblioteca lb ON dp.id_libro_biblioteca = lb.id_libro_biblioteca
							INNER JOIN enc_prestamo ep ON dp.id_enc_prestamo = ep.id_enc_prestamo
							INNER JOIN libro l ON lb.id_libro = l.id_libro
							INNER JOIN usuario u ON ep.id_usuario = u.id_usuario
							WHERE lb.id_biblioteca = '$id_biblioteca'
							AND ep.fecha_prestamo BETWEEN '$fecha_inicial' AND '$fecha_final'
							ORDER BY 3 DESC;";
							
			$crsr = mysqli_query($conexion_bd, $str_consulta);
			
			$pdf->SetFont('Arial','',12);
			$pdf->SetFillColor(255,255,255);
			$pdf->SetTextColor(0,0,0);
			while($reg_qry = mysqli_fetch_array($crsr)) {
				$pdf->Cell(80, 7, $reg_qry[0], 1, 0, 'C');
				$pdf->Cell(50, 7, $reg_qry[1]." ".$reg_qry[2], 1, 0, 'C');
				$pdf->Cell(50, 7, date("d/m/Y",strtotime($reg_qry[3])), 1, 0, 'C');
				if(strlen($reg_qry[4] > 0)){
						$pdf->Cell(50, 7, date("d/m/Y",strtotime($reg_qry[4])), 1, 0, 'C');
					}else{
						$pdf->Cell(50, 7, "-", 1, 0, 'C');
					}
				$pdf->Ln();
			}
				
		}

		$pdf->Output('D','Reporte_Prestamos.pdf');
	} else {
		?>
		<h3 class="bad">¡Por favor seleccione las fechas adecuadas!</h3>
		<?php
	}
}
ob_end_flush(); 

/*

SELECT dp.id_libro_biblioteca, l.titulo, u.nom_usuario, u.ape_usuario, ep.fecha_prestamo, d.fecha_devolucion
FROM det_prestamo dp
LEFT JOIN devolucion d ON dp.id_det_prestamo = d.id_det_prestamo
INNER JOIN libro_biblioteca lb ON dp.id_libro_biblioteca = lb.id_libro_biblioteca
INNER JOIN enc_prestamo ep ON dp.id_enc_prestamo = ep.id_enc_prestamo
INNER JOIN libro l ON lb.id_libro = l.id_libro
INNER JOIN usuario u ON ep.id_usuario = u.id_usuario
WHERE lb.id_biblioteca = 1
AND ep.fecha_prestamo BETWEEN '2021-01-01' AND '2021-12-01'
ORDER BY 4 DESC;
*/
if (isset($_POST['show'])) {
	$fecha_inicial = trim($_POST['s_fecha_inicial']);
	$fecha_final = trim($_POST['s_fecha_final']);
	if(strlen($fecha_inicial) >= 1 && strlen($fecha_inicial) >= 1
		&& fechaMasReciente($fecha_final,$fecha_inicial)){
		$id_biblioteca = $_POST['cbx_biblioteca'];
		$nom_biblioteca = $_POST['selected_text'];
		$str_encabezado = "Reporte de prestamos de ".$fecha_inicial." a ".$fecha_final.":";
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
				<tr> <?php echo "<th> Biblioteca: ".$arr_nom[$i]."</th>"; ?> </tr>
				<tr>
					<th> Título </th> <th> Usuario </th>
					<th> Fecha de préstamo </th><th> Fecha de devolución </th>
				</tr>
				</thead>
				<tbody>
							
				<?php
				
				$str_consulta = "SELECT l.titulo, u.nom_usuario, u.ape_usuario, ep.fecha_prestamo, d.fecha_devolucion
								FROM det_prestamo dp
								LEFT JOIN devolucion d ON dp.id_det_prestamo = d.id_det_prestamo
								INNER JOIN libro_biblioteca lb ON dp.id_libro_biblioteca = lb.id_libro_biblioteca
								INNER JOIN enc_prestamo ep ON dp.id_enc_prestamo = ep.id_enc_prestamo
								INNER JOIN libro l ON lb.id_libro = l.id_libro
								INNER JOIN usuario u ON ep.id_usuario = u.id_usuario
								WHERE lb.id_biblioteca = '$arr_id[$i]'
								AND ep.fecha_prestamo BETWEEN '$fecha_inicial' AND '$fecha_final'
								ORDER BY 3 DESC;";
								
				$crsr = mysqli_query($conexion_bd, $str_consulta);
				
				while($reg_qry = mysqli_fetch_array($crsr)) {
					echo "<tr>\n";
					echo "<td>".$reg_qry[0]."</td>";
					echo "<td>".$reg_qry[1]." ".$reg_qry[2]."</td>";
					echo "<td>".date("d/m/Y",strtotime($reg_qry[3]))."</td>";
					if(strlen($reg_qry[4] > 0)){
						echo "<td>".date("d/m/Y",strtotime($reg_qry[4]))."</td>";
					}else{
						echo "<td> - </td>";
					}
					echo "</tr\n>";
				}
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
			<tr> <?php echo "<th> Biblioteca: ".$nom_biblioteca."</th>"; ?> </tr>
			<tr>
				<th> Título </th> <th> Usuario </th>
				<th> Fecha de préstamo </th><th> Fecha de devolución </th>
			</tr>
			</thead>
			<tbody>
							
			<?php
				
			$str_consulta = "SELECT l.titulo, u.nom_usuario, u.ape_usuario, ep.fecha_prestamo, d.fecha_devolucion
							FROM det_prestamo dp
							LEFT JOIN devolucion d ON dp.id_det_prestamo = d.id_det_prestamo
							INNER JOIN libro_biblioteca lb ON dp.id_libro_biblioteca = lb.id_libro_biblioteca
							INNER JOIN enc_prestamo ep ON dp.id_enc_prestamo = ep.id_enc_prestamo
							INNER JOIN libro l ON lb.id_libro = l.id_libro
							INNER JOIN usuario u ON ep.id_usuario = u.id_usuario
							WHERE lb.id_biblioteca = '$id_biblioteca'
							AND ep.fecha_prestamo BETWEEN '$fecha_inicial' AND '$fecha_final'
							ORDER BY 3 DESC;";
							
			$crsr = mysqli_query($conexion_bd, $str_consulta);
			
			while($reg_qry = mysqli_fetch_array($crsr)) {
				echo "<tr>\n";
				echo "<td>".$reg_qry[0]."</td>";
				echo "<td>".$reg_qry[1]." ".$reg_qry[2]."</td>";
				echo "<td>".date("d/m/Y",strtotime($reg_qry[3]))."</td>";
				if(strlen($reg_qry[4] > 0)){
					echo "<td>".date("d/m/Y",strtotime($reg_qry[4]))."</td>";
				}else{
					echo "<td> - </td>";
				}
				echo "</tr\n>";
			}
		}
		?>
		  </table>
		  </body>
		  <?php
	}else{
		?>
		<h3 class="bad">¡Por favor seleccione las fechas adecuadas!</h3>
		<?php
	}
}