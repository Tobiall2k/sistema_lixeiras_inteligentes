<?php

require_once "../class/usuario/UsuarioDAO.php";

$id = $_POST['id'];

$UsuarioDAO = new UsuarioDAO();
$UsuarioDAO->excluir($id);

header("Location: ../cadastro_usuario/cadastro_usuario.php");
exit();
?>