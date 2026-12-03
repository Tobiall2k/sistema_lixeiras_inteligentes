<?php

require_once "../class/usuario/UsuarioDAO.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$tipo_acesso = $_POST['tipo_acesso'];

if (!$id){
    exit("Usuário inexistente");
}

$UsuarioDAO = new UsuarioDAO();
$UsuarioDAO->atualizar($id, $nome, $email, $senha, $tipo_acesso);

header("Location: ../cadastro_usuario/cadastro_usuario.php");
exit();

?>