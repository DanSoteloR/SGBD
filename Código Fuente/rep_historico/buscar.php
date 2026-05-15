<?php

require('../connect_bd.php');

$searchTerm= $_GET['term'];

$str_query = "SELECT * FROM usuario u 
			WHERE u.nom_usuario LIKE '%".$searchTerm."%' 
			OR u.ape_usuario LIKE '%".$searchTerm."%' 
			ORDER BY u.nom_usuario ASC";
$query = mysqli_query($conexion_bd,$str_query);

while($renglon = mysqli_fetch_array($query)){
	$datos[] = $renglon['nom_usuario']." ".$renglon['ape_usuario'];
}

echo json_encode($datos);

?>

