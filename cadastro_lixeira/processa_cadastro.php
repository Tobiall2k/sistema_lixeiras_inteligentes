<?php

require_once '../class/lixeira/LixeiraDAO.php';


$enderco = $_POST['endereco'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$modeloSensor = $_POST['modeloSensor'];

if(!$enderco || !$longitude || !$latitude || !$modeloSensor){
    exit("Dados Inválidos.");
}

$lixeiraDao = new LixeiraDAO();
$lixeiraDao->cadastrar($enderco, $longitude, $latitude, $modeloSensor);

header("Location: cadastro_lixeira.php");
exit();
?>