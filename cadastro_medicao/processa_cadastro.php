<?php

require_once "../class/medida_lotacao/MedidaDAO.php";

$nivel_lotacao = $_POST['nivel_lotacao'];
$fk_id_lixeira = $_POST['id'];
$data_hora = date("Y-m-d H:i:s");

if ($nivel_lotacao >= 75){
    $alerta = "⚠️ ALERTA: Lixeira atingiu ou ultrapassou 75% de ocupação";
} else {
    $alerta = "Nenhum";
}

if(!$nivel_lotacao|| !$data_hora || !$fk_id_lixeira){
    exit("Dados inválidos");
}

$MedicaoDAO = new MedicaoDAO();
$MedicaoDAO->cadastrar($nivel_lotacao, $data_hora, $alerta, $fk_id_lixeira);

header("Location: ../dashboard/dashboard_admin.php");
exit;
?>