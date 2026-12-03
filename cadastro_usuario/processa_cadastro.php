<?php

require_once '../class/usuario/UsuarioDAO.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$tipo_acesso = $_POST['tipo_acesso'];

if(!$nome || !$email || !$senha || !$tipo_acesso){
    exit("Dados inválidos");
}

$UsuarioDAO = new UsuarioDAO();
$UsuarioDAO->cadastrar($nome, $email, $senha, $tipo_acesso);

header("Location: cadastro_usuario.php");
exit();
?>